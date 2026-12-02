<?php
session_start();

if (empty($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )
) {
    http_response_code(403);
    exit('Invalid security token.');
}

require_once __DIR__ . '/../lib/php/pdo.php';

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid product ID.');
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM products WHERE id = ?"
    );

    $stmt->execute([$id]);

    $_SESSION['admin_message'] = $stmt->rowCount()
        ? 'Product deleted successfully.'
        : 'Product not found.';

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['admin_message'] =
        'Unable to delete this product.';
}

header('Location: products.php');
exit;