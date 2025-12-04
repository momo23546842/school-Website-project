<?php
// process_checkout.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . '/db.php';   // $mysqli

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header('Location: cart.php'); exit; }

// --- CSRF ---
if (empty($_POST['csrf']) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  http_response_code(400);
  exit('Bad request (csrf)');
}
unset($_SESSION['csrf']);


$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$date  = trim($_POST['date']  ?? '');
$notes = trim($_POST['notes'] ?? '');
$pay   = ($_POST['pay'] ?? 'pickup') === 'card' ? 'card' : 'pickup';

$errors = [];
if ($name === '')  $errors[] = 'Name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if ($phone === '') $errors[] = 'Phone is required.';
if ($errors) {
  $_SESSION['flash'] = implode(' ', $errors);
  header('Location: checkout.php');
  exit;
}


$total = 0.0;
$items = []; // ['product_id'=> , 'qty'=> ]
$stmtP = $mysqli->prepare('SELECT id, name, price FROM products WHERE id = ?');
if (!$stmtP) { die('Prepare(products) failed: '.$mysqli->error); }

foreach ($cart as $pid => $qty) {
  $pid = (int)$pid; $qty = (int)$qty;
  if ($qty <= 0) continue;

  $stmtP->bind_param('i', $pid);
  if (!$stmtP->execute()) { die('Exec(products) failed: '.$stmtP->error); }
  $res = $stmtP->get_result();
  if ($row = $res->fetch_assoc()) {
    $total += (float)$row['price'] * $qty;
    $items[] = ['product_id' => $pid, 'qty' => $qty];
  }
}
$stmtP->close();

if (empty($items)) {
  http_response_code(400);
  exit('No valid items in cart.');
}


$mysqli->begin_transaction();
try {
  // orders 
  $stmt = $mysqli->prepare('
    INSERT INTO orders (customer_name, email, phone, pickup_date, notes, pay_method, total)
    VALUES (?,?,?,?,?,?,?)
  ');
  if (!$stmt) { throw new Exception('Prepare(orders) failed: '.$mysqli->error); }

  $pickupDate = ($date === '') ? NULL : $date;   
  if (!$stmt->bind_param('ssssssd', $name, $email, $phone, $pickupDate, $notes, $pay, $total)) {
    throw new Exception('bind_param(orders): '.$stmt->error);
  }
  if (!$stmt->execute()) {
    throw new Exception('execute(orders): '.$stmt->error);
  }

 
  $orderId = $mysqli->insert_id;
  $_SESSION['last_order_id'] = $orderId;
  $stmt->close();

  $stmtI = $mysqli->prepare('INSERT INTO order_items (order_id, product_id, quantity) VALUES (?,?,?)');
  if (!$stmtI) { throw new Exception('Prepare(items) failed: '.$mysqli->error); }

  foreach ($items as $it) {
    if (!$stmtI->bind_param('iii', $orderId, $it['product_id'], $it['qty'])) {
      throw new Exception('bind_param(items): '.$stmtI->error);
    }
    if (!$stmtI->execute()) {
      throw new Exception('execute(items): '.$stmtI->error);
    }
  }
  $stmtI->close();

  $mysqli->commit();


  $_SESSION['last_order'] = [
    'no'    => $orderId,
    'name'  => $name,
    'email' => $email,
    'phone' => $phone,
    'date'  => $pickupDate,
    'notes' => $notes,
    'pay'   => $pay,
    'total' => $total,
  ];


  unset($_SESSION['cart']);

  header('Location: thankyou.php?order='.$orderId);
  exit;

} catch (Throwable $e) {
  $mysqli->rollback();
  http_response_code(500);
  echo 'Order failed: '.htmlspecialchars($e->getMessage());
}
