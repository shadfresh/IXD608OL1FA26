<?php
session_start();

$error = '';

if (!empty($_SESSION['is_admin'])) {
    header('Location: products.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $config = dirname(__DIR__, 4)
        . '/private_config/admin_config.php';

    if (!is_file($config)) {
        http_response_code(503);
        exit('Administrator configuration unavailable.');
    }

    require $config;

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (
        hash_equals($_SESSION['csrf_token'], $token)
        && $username === $admin_username
        && password_verify($password, $admin_password_hash)
    ) {
        session_regenerate_id(true);
        $_SESSION['is_admin'] = true;
        header('Location: products.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>GEMWHIZ | Admin Login</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body class="login-page">

    <main class="login-container">

        <h1>GEMWHIZ</h1>
        <h2>Administrator Login</h2>
        <p>Sign in to manage your inventory.</p>

        <?php if ($error): ?>
            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label for="username">Username</label>
            <input type="text"
                   id="username"
                   name="username"
                   autocomplete="username"
                   required>

            <label for="password">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   autocomplete="current-password"
                   required>

            <button type="submit">Sign In</button>

        </form>

        <a href="../products.php">Return to Store</a>

    </main>

</body>
</html>