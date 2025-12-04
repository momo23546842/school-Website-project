<?php
session_start();


$PRODUCTS = [
  1 => ['name' => 'Sourdough White',  'price' => 7.00],
  2 => ['name' => 'Sourdough Rye',    'price' => 8.00],
  3 => ['name' => 'Sourdough Spelt',  'price' => 9.00],
  4 => ['name' => 'Sourdough Seeded', 'price' => 9.50],
];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
  $id  = (int)$_POST['id'];
  $qty = max(1, (int)($_POST['qty'] ?? 1));
  $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;

 
 $_SESSION['flash'] = "Added " . $qty . " × " . $PRODUCTS[$id]['name'] . " to your cart!";
  header('Location: cart.php'); 
  exit;
}


if (isset($_GET['action'])) {
  if ($_GET['action'] === 'remove' && isset($_GET['id'])) {
    unset($_SESSION['cart'][(int)$_GET['id']]);
  } elseif ($_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
  }
  header('Location: cart.php');
  exit;
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0.0;
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>



<!DOCTYPE html>
<link rel="stylesheet" href="home.css">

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
      <a href="#" id="menuToggle"  class="menu-btn" aria-label="Menu">☰</a>
      <a href="cart.php" class="cart-link" aria-label="Cart">
        🛒<span id="cart-badge" class="cart-badge">0</span>
      </a>
    </div>
  </div>
</header>
<div id="backdrop" class="backdrop" hidden></div>

<!-- Drawer -->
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
      <li><a href="careers.html">Careers</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li class="divider"></li>
      <li><a href="cart.php">View Cart</a></li>
    </ul>
  </nav>
</aside>

<main class="order">
  <?php if ($flash): ?>
    <div class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <h2>Your Cart</h2>

  <?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
    <p><a class="btn-outline" href="order.html">← Continue shopping</a></p>
  <?php else: ?>
    <table class="cart-table">
      <thead>
        <tr>
          <th>Item</th><th>Qty</th><th>Price</th><th>Line total</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $id => $qty):
          $name  = $PRODUCTS[$id]['name'];
          $price = $PRODUCTS[$id]['price'];
          $line  = $price * $qty;
          $total += $line;
        ?>
          <tr>
            <td><?= htmlspecialchars($name) ?></td>
            <td><?= (int)$qty ?></td>
            <td>$<?= number_format($price, 2) ?></td>
            <td>$<?= number_format($line, 2) ?></td>
            <td><a href="cart.php?action=remove&id=<?= $id ?>">Remove</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" style="text-align:right;">Total</th>
          <th>$<?= number_format($total, 2) ?></th>
          <th></th>
        </tr>
      </tfoot>
    </table>

    <p>
      <a class="btn-outline" href="order.html">← Continue shopping</a>
      &nbsp;|&nbsp;
      <a class="btn-outline" href="cart.php?action=clear">Clear cart</a>
      &nbsp;|&nbsp;
      <a class="btn-primary" href="checkout.php">Proceed to checkout</a>
    </p>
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
  <div class="footer-bottom">
    <small>© 2025 Luca’s Loaves</small>
  </div>
</footer>
<script>
  const btn   = document.getElementById('menuToggle');
  const draw  = document.getElementById('drawer');
  const close = document.getElementById('drawerClose');
  const bg    = document.getElementById('backdrop');
  let lastFocus = null;

  function openDrawer(){
    lastFocus = document.activeElement;
    draw.classList.add('open');
    bg.hidden = false; bg.classList.add('show');
    document.body.classList.add('drawer-open');
    draw.setAttribute('aria-hidden','false');
    btn?.setAttribute('aria-expanded','true');
    draw.querySelector('a,button,[tabindex]:not([tabindex="-1"])')?.focus();
  }
  function closeDrawer(){
    draw.classList.remove('open');
    bg.classList.remove('show');
    document.body.classList.remove('drawer-open');
    draw.setAttribute('aria-hidden','true');
    btn?.setAttribute('aria-expanded','false');
    setTimeout(()=>{ bg.hidden = true; }, 280);
    lastFocus?.focus();
  }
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