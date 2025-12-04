<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . '/db.php'; 


$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
  exit('Cart is empty');
}


$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  exit('Invalid name or email');
}


$total = 0.0;
$items = [];


$stmtP = $mysqli->prepare('SELECT id, name, price FROM products WHERE id = ?');
foreach ($cart as $pid => $qty) {
  $pid = (int)$pid; $qty = (int)$qty;
  if ($qty <= 0) continue;

  $stmtP->bind_param('i', $pid);
  $stmtP->execute();
  $res = $stmtP->get_result();
  if ($row = $res->fetch_assoc()) {
    $line = $row['price'] * $qty;
    $total += $line;
    $items[] = ['product_id'=>$pid, 'qty'=>$qty];
  }
}
$stmtP->close();

if (empty($items)) {
  exit('No valid items');
}


$mysqli->begin_transaction();

try {

  $stmt = $mysqli->prepare('INSERT INTO orders (customer_name, email, total) VALUES (?,?,?)');
  $stmt->bind_param('ssd', $name, $email, $total);
  $stmt->execute();
  $orderId = $stmt->insert_id;
  $stmt->close();

 
  $stmtI = $mysqli->prepare('INSERT INTO order_items (order_id, product_id, quantity) VALUES (?,?,?)');
  foreach ($items as $it) {
    $stmtI->bind_param('iii', $orderId, $it['product_id'], $it['qty']);
    $stmtI->execute();
  }
  $stmtI->close();


  $mysqli->commit();

 
  $_SESSION['cart'] = [];


  header('Location: thankyou.php?order=' . $orderId);
  exit;
} catch (Throwable $e) {
  $mysqli->rollback();
  http_response_code(500);
  echo 'Order failed: ' . htmlspecialchars($e->getMessage());
}
