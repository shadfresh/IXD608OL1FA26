<?php
session_start();

if (empty($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../lib/php/pdo.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$error = '';

$product = [
    'name' => '',
    'description' => '',
    'price' => '',
    'category' => '',
    'quantity' => 0,
    'image' => ''
];

if ($id) {
    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id = ?"
    );
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        http_response_code(404);
        exit('Product not found.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        http_response_code(403);
        exit('Invalid request.');
    }

    $product = [
        'name' => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'price' => trim($_POST['price'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'quantity' => trim($_POST['quantity'] ?? ''),
        'image' => trim($_POST['image'] ?? '')
    ];

    if (
        $product['name'] === '' ||
        $product['category'] === '' ||
        !is_numeric($product['price']) ||
        $product['price'] < 0 ||
        filter_var(
            $product['quantity'],
            FILTER_VALIDATE_INT
        ) === false ||
        $product['quantity'] < 0 ||
        ($product['image'] !== '' &&
         !preg_match('/^[a-zA-Z0-9_.-]+$/', $product['image']))
    ) {
        $error = 'Please enter valid product information.';
    } else {

        $values = [
            $product['name'],
            $product['description'],
            $product['price'],
            $product['category'],
            $product['quantity'],
            $product['image']
        ];

        if ($id) {
            $sql = "UPDATE products SET
                name = ?,
                description = ?,
                price = ?,
                category = ?,
                quantity = ?,
                image = ?
                WHERE id = ?";

            $values[] = $id;

        } else {
            $sql = "INSERT INTO products
                (name, description, price,
                 category, quantity, image)
                VALUES (?, ?, ?, ?, ?, ?)";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);

        header('Location: products.php');
        exit;
    }
}

function escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GEMWHIZ | Product Editor</title>

    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

<header class="admin-header">
    <h1>GEMWHIZ</h1>
    <p>Product Administration</p>

    <nav>
        <a href="products.php">Manage Products</a>
        <a href="../products.php">View Store</a>
    </nav>
</header>

<main class="admin-container">

    <h2><?= $id ? 'Edit Product' : 'Add Product' ?></h2>

    <?php if ($error): ?>
        <p class="error-message">
            <?= escape($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" class="admin-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape($_SESSION['csrf_token']) ?>">

        <label for="name">Product Name</label>
        <input type="text" id="name" name="name"
               value="<?= escape($product['name']) ?>"
               required>

        <label for="description">Description</label>
        <textarea id="description"
                  name="description"
                  rows="5"><?= escape($product['description']) ?></textarea>

        <label for="price">Price ($)</label>
        <input type="number" id="price" name="price"
               step="0.01" min="0"
               value="<?= escape($product['price']) ?>"
               required>

        <label for="category">Category</label>
        <input type="text" id="category" name="category"
               value="<?= escape($product['category']) ?>"
               required>

        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity"
               min="0" step="1"
               value="<?= escape($product['quantity']) ?>"
               required>

        <label for="image">Image Filename</label>
        <input type="text" id="image" name="image"
               placeholder="labradorite.jpg"
               value="<?= escape($product['image']) ?>">

        <button type="submit">
            <?= $id ? 'Update Product' : 'Create Product' ?>
        </button>

        <a href="products.php">Cancel</a>

    </form>

</main>

<footer class="admin-footer">
    <p>GEMWHIZ | Inventory Management</p>
</footer>

</body>
</html>