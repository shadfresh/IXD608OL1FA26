<?php

// GEMWHIZ - JSON API

require_once dirname(__DIR__, 4) . '/private_config/database.php';

header("Content-Type: application/json");

$sql = "SELECT * FROM products ORDER BY id ASC";

$result = $conn->query($sql);

$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

echo json_encode($products);

$conn->close();
