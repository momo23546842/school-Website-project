<?php
// checkout.php
session_start();

$PRODUCTS = [
  1 => ['name' => 'Sourdough White',  'price' => 7.00],
  2 => ['name' => 'Sourdough Rye',    'price' => 8.00],
  3 => ['name' => 'Sourdough Spelt',  'price' => 9.00],
  4 => ['name' => 'Sourdough Seeded', 'price' => 9.50],
];

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
  header('Location: cart.php'); 
  exit;
}


$total = 0.0;
foreach ($cart as $id => $qty) {
  $total += $PRODUCTS[$id]['price'] * $qty;
}


if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <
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
      <li><a href="careers.php">Careers</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li class="divider"></li>
      <li><a href="cart.php">View Cart</a></li>
    </ul>
  </nav>
</aside>

<main class="order">
  <h2>Checkout</h2>

  <!-- Order Summary -->
  <h3>Order Summary</h3>
  <table class="cart-table">
    <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Line</th></tr></thead>
    <tbody>
      <?php foreach ($cart as $id => $qty): ?>
        <tr>
          <td><?= htmlspecialchars($PRODUCTS[$id]['name']) ?></td>
          <td><?= (int)$qty ?></td>
          <td>$<?= number_format($PRODUCTS[$id]['price'],2) ?></td>
          <td>$<?= number_format($PRODUCTS[$id]['price']*$qty,2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3" style="text-align:right;">Total</th>
        <th>$<?= number_format($total,2) ?></th>
      </tr>
    </tfoot>
  </table>

  <!-- Customer Details -->
<h3>Customer Details</h3>
<form action="process_checkout.php" method="post" class="apply">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

 
  <div class="form-grid form-grid--checkout">
    <label class="form-item">
      <span class="form-label">Full name *</span>
      <input type="text" name="name" required>
    </label>

    <label class="form-item">
      <span class="form-label">Email *</span>
      <input type="email" name="email" required>
    </label>

    <label class="form-item">
      <span class="form-label">Phone *</span>
      <input type="text" name="phone" required>
    </label>

    <label class="form-item">
      <span class="form-label">Pickup date</span>
      <input type="date" name="date">
    </label>

    <label class="form-item full">
      <span class="form-label">Notes (allergies, requests)</span>
      <textarea name="notes" rows="4"></textarea>
    </label>
  </div>

  <h3>Payment</h3>
<p>
  <label>
    <input type="radio" name="pay" value="pickup" checked> Pay on pickup
  </label>
  &nbsp;&nbsp;
  <label>
    <input type="radio" name="pay" value="card"> Card
  </label>
</p>


<div id="card-fields" class="card-fields" style="display: none;">
  <div class="card-box">
    <label>Cardholder Name
      <input type="text" name="card_name" autocomplete="cc-name">
    </label>

    <label>Card Number
      <input type="text" name="card_number" inputmode="numeric" autocomplete="cc-number" placeholder="4242 4242 4242 4242">
    </label>

    <div class="form-row-2">
      <label>Expiry (MM/YY)
        <input type="text" name="card_exp" inputmode="numeric" autocomplete="cc-exp" placeholder="08/27">
      </label>
      <label>CVC
        <input type="text" name="card_cvc" inputmode="numeric" autocomplete="cc-csc" placeholder="123">
      </label>
    </div>

  </div>
</div>

  
  <div class="checkout-actions">
    <a class="btn-outline" href="cart.php">← Back to cart</a>
    <button class="btn-primary" type="submit">Place order</button>
  </div>
</form>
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
  // --- Drawer menu ---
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

  // --- Update cart badge (shared) ---
  fetch('cart_count.php',{credentials:'same-origin'})
    .then(r=>r.json()).then(({count})=>{
      const el=document.getElementById('cart-badge'); if(el) el.textContent=count;
    }).catch(()=>{});

  // --- Payment option toggle ---
  document.addEventListener("DOMContentLoaded", function() {
    const payRadios = document.querySelectorAll('input[name="pay"]');
    const cardFields = document.getElementById("card-fields");
    const cardInputs = cardFields ? cardFields.querySelectorAll("input") : [];

    function toggleCardFields() {
      const selected = document.querySelector('input[name="pay"]:checked');
      const show = selected && selected.value === "card";

      
      cardFields.style.display = show ? "block" : "none";

      
      cardInputs.forEach(input => {
        input.required = show;
        input.disabled = !show;
      });
    }

    payRadios.forEach(radio => {
      radio.addEventListener("change", toggleCardFields);
    });

    toggleCardFields(); 
  });
</script>
</body>
</html>

