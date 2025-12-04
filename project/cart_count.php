<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$count = 0;
foreach ($cart as $q) { $count += (int)$q; }
header('Content-Type: application/json');
echo json_encode(['count' => $count]);