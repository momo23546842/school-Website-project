<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . '/db.php'; 


$orderId = (int)($_GET['order'] ?? ($_SESSION['last_order_id'] ?? 0));
if ($orderId <= 0) {
  http_response_code(404);
  $err = 'No recent order found.';
} else {

  $q1 = $mysqli->prepare('SELECT * FROM orders WHERE id = ?');
  $q1->bind_param('i', $orderId);
  $q1->execute();
  $order = $q1->get_result()->fetch_assoc();
  $q1->close();

  if (!$order) {
    http_response_code(404);
    $err = 'Order not found.';
  } else {
    
    $q2 = $mysqli->prepare('
      SELECT p.name, p.price, oi.quantity
      FROM order_items oi
      JOIN products p ON p.id = oi.product_id
      WHERE oi.order_id = ?
    ');
    $q2->bind_param('i', $orderId);
    $q2->execute();
    $items = $q2->get_result()->fetch_all(MYSQLI_ASSOC);
    $q2->close();

   
    $calcTotal = 0.0;
    foreach ($items as $it) {
      $calcTotal += (float)$it['price'] * (int)$it['quantity'];
    }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  
  <title>About Us – Luca’s Loaves</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="home.css">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
</head>

<body>
<header class="site-header">
  <div class="nav-container">
    <div class="left-wrap">
      <h1 class="logo"><a href="index.html">Luca’s Loaves</a></h1>
      <nav class="main-nav" aria-label="Primary">
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About Us</a></li>
          <li><a href="order.html">Order Online</a></li>
          <li><a href="careers.php">Careers</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
    </div>
    <div class="header-icons">
      <a href="#" id="menuToggle" class="menu-btn" aria-label="Menu">☰</a>
      <a href="cart.php" class="cart-link" aria-label="Cart">
        🛒<span id="cart-badge" class="cart-badge">0</span>
      </a>
    </div>
  </div>
</header>
<div id="backdrop" class="backdrop" hidden></div>

<aside id="drawer" class="drawer" aria-hidden="true" aria-labelledby="drawerTitle">
  <div class="drawer-header">
    <h2 id="drawerTitle">Menu</h2>
    <button type="button" id="drawerClose" class="drawer-close" aria-label="Close menu">×</button>
  </div>
  <nav class="drawer-nav" aria-label="Mobile">
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About Us</a></li>
      <li><a href="order.html">Order Online</a></li>
      <li><a href="careers.php">Careers</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li class="divider"></li>
      <li><a href="cart.php">View Cart</a></li>
    </ul>
  </nav>
</aside>

<main class="order">
  <h2>Thank you!</h2>

  <?php if (!empty($err)): ?>
    <p><?= htmlspecialchars($err) ?></p>
    <p><a class="btn-primary" href="order.html">Back to Order</a></p>

  <?php else: ?>
    <p>Your order has been received.</p>
    <p><strong>Order No:</strong> <?= (int)$order['id'] ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
    <p><strong>Payment:</strong> <?= $order['pay_method']==='pickup' ? 'Pay on pickup' : 'Card' ?></p>
    <?php if (!empty($order['pickup_date'])): ?>
      <p><strong>Pickup:</strong> <?= htmlspecialchars($order['pickup_date']) ?></p>
    <?php endif; ?>
    <?php if (!empty($order['notes'])): ?>
      <p><strong>Notes:</strong> <?= nl2br(htmlspecialchars($order['notes'])) ?></p>
    <?php endif; ?>

    <h3>Order Summary</h3>
    <table class="cart-table">
      <thead>
        <tr><th>Item</th><th>Qty</th><th>Price</th><th>Line</th></tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): 
              $line = (float)$it['price'] * (int)$it['quantity']; ?>
          <tr>
            <td><?= htmlspecialchars($it['name']) ?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td>$<?= number_format((float)$it['price'], 2) ?></td>
            <td>$<?= number_format($line, 2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" style="text-align:right;">Total</th>
          <th>
            $<?= number_format(isset($calcTotal) ? $calcTotal : (float)$order['total'], 2) ?>
          </th>
        </tr>
      </tfoot>
    </table>

    <p><a class="btn-primary" href="order.html">Back to Order</a></p>
  <?php endif; ?>
</main>

<footer>
  <h3>Menu</h3>
  <nav class="footer-nav" aria-label="Footer navigation">
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About Us</a></li>
      <li><a href="order.html">Order Online</a></li>
      <li><a href="careers.php">Careers</a></li>
      <li><a href="contact.html">Contact</a></li>
    </ul>
  </nav>
  <div class="hours">
    <h4>Opening Hours</h4>
    <li>Mon–Sun: 7:00 – 16:00</li>
    <li>Open 7 days a week</li>
  </div>
  <div class="footer-bottom"><small>© 2025 Luca’s Loaves</small></div>
</footer>

<script>
  const btn   = document.getElementById('menuToggle');
  const draw  = document.getElementById('drawer');
  const close = document.getElementById('drawerClose');
  const bg    = document.getElementById('backdrop');
  let lastFocus = null;
  function openDrawer(){ lastFocus = document.activeElement; draw.classList.add('open'); bg.hidden=false; bg.classList.add('show'); document.body.classList.add('drawer-open'); draw.setAttribute('aria-hidden','false'); btn?.setAttribute('aria-expanded','true'); draw.querySelector('a,button,[tabindex]:not([tabindex="-1"])')?.focus(); }
  function closeDrawer(){ draw.classList.remove('open'); bg.classList.remove('show'); document.body.classList.remove('drawer-open'); draw.setAttribute('aria-hidden','true'); btn?.setAttribute('aria-expanded','false'); setTimeout(()=>{ bg.hidden=true; },280); lastFocus?.focus(); }
  btn?.addEventListener('click',e=>{ e.preventDefault(); openDrawer(); });
  close?.addEventListener('click', closeDrawer);
  bg?.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeDrawer(); });

  fetch('cart_count.php',{credentials:'same-origin'})
    .then(r=>r.json()).then(({count})=>{
      const el=document.getElementById('cart-badge'); if(el) el.textContent=count;
    }).catch(()=>{});
</script>
</body>
</html>
