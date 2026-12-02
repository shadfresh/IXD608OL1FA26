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

$stmt = $pdo->query("SELECT * FROM products ORDER BY id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = $_SESSION['admin_message'] ?? '';
unset($_SESSION['admin_message']);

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

    <title>GEMWHIZ | Product Administration</title>

    <link rel="stylesheet" href="../lib/css/styleguide.css">
    <link rel="stylesheet" href="../lib/css/gridsystem.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

<header class="admin-header">

    <h1>GEMWHIZ</h1>
    <p>Product Administration</p>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="../products.php">View Store</a>

        <form method="POST" action="logout.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape($_SESSION['csrf_token']) ?>">

            <button type="submit">Log Out</button>

        </form>
    </nav>

</header>

<main class="admin-container">

    <section class="admin-toolbar">

        <h2>Manage Products</h2>

        <a href="product-edit.php" class="button">
            + Add Product
        </a>

    </section>

    <p>Total Products: <?= count($products) ?></p>

    <?php if ($message): ?>

        <p class="admin-message">
            <?= escape($message) ?>
        </p>

    <?php endif; ?>

    <div class="table-container">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($products as $product): ?>

                <tr>

                    <td><?= (int)$product['id'] ?></td>

                    <td>

                        <?php if (!empty($product['image'])): ?>

                            <img
                                src="../img/<?= rawurlencode(basename($product['image'])) ?>"
                                alt="<?= escape($product['name']) ?>"
                                width="80">

                        <?php else: ?>

                            No Image

                        <?php endif; ?>

                    </td>

                    <td><?= escape($product['name']) ?></td>

                    <td><?= escape($product['category']) ?></td>

                    <td>
                        $<?= number_format((float)$product['price'], 2) ?>
                    </td>

                    <td><?= (int)$product['quantity'] ?></td>

                    <td class="admin-actions">

                        <a class="edit-button"
                           href="product-edit.php?id=<?= (int)$product['id'] ?>">
                            Edit
                        </a>

                        <form method="POST"
                              action="product-delete.php"
                              onsubmit="return confirm('Are you sure you want to delete this product?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$product['id'] ?>">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= escape($_SESSION['csrf_token']) ?>">

                            <button type="submit"
                                    class="delete-button">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (empty($products)): ?>

                <tr>
                    <td colspan="7">No products found.</td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<footer class="admin-footer">
    <p>GEMWHIZ | Inventory Management</p>
</footer>

</body>
</html>