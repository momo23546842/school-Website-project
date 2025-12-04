<!DOCTYPE html>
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

  <main class="careers">
    <section class="intro">
      <h2>Careers at Luca’s Loaves</h2>
      <p>
        We’re growing and always looking for friendly, passionate people to join our team.
        If you love artisan bread and great service, we’d love to hear from you!
      </p>
      <ul>
        <li>Ongoing opportunities (baker, barista, retail assistant)</li>
        <li>Flexible shifts &amp; training provided</li>
        <li>Great team culture and staff bread perks 🍞</li>
      </ul>
    </section>

    <section class="apply">
      <h3>Apply now</h3>
      <form action="apply.php" method="post" enctype="multipart/form-data" novalidate>
        <div class="form-row">
          <label for="name">Full name<span aria-hidden="true"> *</span></label>
          <input id="name" name="name" type="text" required />
        </div>

        <div class="form-row">
          <label for="email">Email<span aria-hidden="true"> *</span></label>
          <input id="email" name="email" type="email" required />
        </div>

        <div class="form-row">
          <label for="role">Preferred role</label>
          <select id="role" name="role">
            <option value="">Select…</option>
            <option value="Baker">Baker</option>
            <option value="Barista">Barista</option>
            <option value="Retail Assistant">Retail Assistant</option>
          </select>
        </div>

        <div class="form-row">
          <label for="cover">Cover letter (PDF/DOC, max 5MB)</label>
          <input id="cover" name="cover" type="file" accept=".pdf,.doc,.docx" />
        </div>

        <div class="form-row">
          <label for="resume">Resume (PDF/DOC, max 5MB)<span aria-hidden="true"> *</span></label>
          <input id="resume" name="resume" type="file" accept=".pdf,.doc,.docx" required />
        </div>

        <div class="form-row">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="4" placeholder="Tell us briefly about yourself…"></textarea>
        </div>

        <button type="submit">Submit application</button>
      </form>
    </section>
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
