<?php

session_start();
$PASSWORD = "admin123"; 


if (!isset($_SESSION['admin'])) {
  if (isset($_POST['pass']) && $_POST['pass'] === $PASSWORD) {
    $_SESSION['admin'] = true;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
  }
  echo '<form method="post" style="margin:40px;font-family:sans-serif">
          <h2>Admin Login</h2>
          <input type="password" name="pass" placeholder="Enter password">
          <button type="submit">Login</button>
        </form>';
  exit;
}

$mysqli = new mysqli("localhost", "root", "", "project");
if ($mysqli->connect_errno) {
  die("Failed to connect to MySQL: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");


$sql = "
  SELECT
    o.id,
    o.customer_name,
    o.email,
    o.total,
    o.order_date,  -- ← created_at ではなくこれ！
    GROUP_CONCAT(CONCAT(p.name, ' x', oi.quantity) SEPARATOR ', ') AS items
  FROM orders o
  LEFT JOIN order_items oi ON oi.order_id = o.id
  LEFT JOIN products p ON p.id = oi.product_id
  GROUP BY o.id
  ORDER BY o.order_date DESC
";


$result = $mysqli->query($sql);
if (!$result) {
  die('Query Error: ' . $mysqli->error);
}
?>
<!doctype html>
<html lang="ja">
<head>
  <base href="http://localhost/project/">
  <meta charset="utf-8">
  <title>Admin - Order List</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:system-ui,Arial,sans-serif;margin:24px;background:#f5f6fa;}
    h1{margin-bottom:16px;}
    table{width:100%;border-collapse:collapse;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;}
    th{background:#fafafa;}
    .total{text-align:right;font-variant-numeric:tabular-nums;}
    .items{color:#555;font-size:14px;}
    .logout{float:right;background:#d33;color:#fff;padding:6px 12px;text-decoration:none;border-radius:4px;}
    .logout:hover{background:#b22;}
    .small{color:#666;font-size:13px;}
    .container{max-width:1000px;margin:auto;}
  </style>
</head>
<body>
<div class="container">
  <a class="logout" href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?logout=1">Logout</a>
  <h1>Order List (Admin)</h1>
  <p class="small">This page shows all recent orders with item details.</p>

  <table>
    <tr>
      <th>Order ID</th>
      <th>Customer</th>
      <th>Email</th>
      <th>Items</th>
      <th class="total">Total</th>
      <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td>#<?= (int)$row['id'] ?></td>
        <td><?= htmlspecialchars($row['customer_name'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
        <td class="items"><?= htmlspecialchars($row['items'] ?? '') ?></td>
        <td class="total">$<?= number_format((float)$row['total'], 2) ?></td>
        <td><?= htmlspecialchars($row['order_date']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
<?php
$result->free();
$mysqli->close();


if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}
?>
