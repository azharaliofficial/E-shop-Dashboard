<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navbar Component</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;400;600;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --primary: #0041c8;
      --primary-light: #dce1ff;
      --surface: #f8f9fa;
      --surface-container: #edeeef;
      --on-surface: #191c1d;
      --on-surface-variant: #434656;
      --outline: #737688;
      --outline-variant: #c3c5d9;
      --radius: 0.5rem;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--surface);
      padding-top: 80px;
    }


    nav {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 100;
      background: rgba(255, 255, 255, 0.82);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
      padding: 0 5%;
      height: 68px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .nav-logo {
      font-family: 'Manrope', sans-serif;
      font-weight: 800;
      font-size: 1.2rem;
      color: var(--on-surface);
      text-decoration: none;
      white-space: nowrap;
      letter-spacing: -0.03em;
      flex-shrink: 0;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 2rem;
      list-style: none;
    }

    .nav-links a {
      font-family: 'Manrope', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      color: var(--on-surface-variant);
      letter-spacing: 0.01em;
      transition: color 0.2s;
    }

    .nav-links a:hover {
      color: var(--primary);
    }

    .nav-links a.active {
      color: var(--primary);
      border-bottom: 2px solid var(--primary);
      padding-bottom: 2px;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .nav-search {
      display: flex;
      align-items: center;
      background: var(--surface-container);
      border-radius: 2rem;
      padding: 0.4rem 1rem;
      gap: 0.5rem;
    }

    .nav-search svg {
      color: var(--outline);
      flex-shrink: 0;
    }

    .nav-search input {
      border: none;
      background: transparent;
      outline: none;
      font-size: 0.78rem;
      font-family: 'Inter', sans-serif;
      color: var(--on-surface);
      width: 150px;
    }

    .nav-search input::placeholder {
      color: var(--outline);
    }

    .btn-logout {
      font-family: 'Manrope', sans-serif;
      font-size: 0.82rem;
      font-weight: 700;
      color: white;
      background: #dc3545;
      padding: 7px 18px;
      border-radius: 60px;
      border: none;
      cursor: pointer;
      white-space: nowrap;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.3s ease;
    }

    .btn-logout:hover {
      background: #bb2d3b;
      box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
      transform: translateY(-1px);
    }

    .btn-logout:active {
      background: #a52834;
      transform: translateY(0);
    }

    .nav-bag {
      display: flex;
      align-items: center;
    }

    .nav-bag svg {
      cursor: pointer;
      display: block;
    }


    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      gap: 5px;
      width: 40px;
      height: 40px;
      background: none;
      border: none;
      cursor: pointer;
      padding: 4px;
      border-radius: var(--radius);
      transition: background 0.2s;
      flex-shrink: 0;
    }

    .hamburger:hover {
      background: var(--surface-container);
    }

    .hamburger span {
      display: block;
      width: 22px;
      height: 2px;
      background: var(--on-surface);
      border-radius: 2px;
      transform-origin: center;
      transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1),
        opacity 0.25s,
        width 0.3s;
    }

    .hamburger.open span:nth-child(1) {
      transform: translateY(7px) rotate(45deg);
    }

    .hamburger.open span:nth-child(2) {
      opacity: 0;
      width: 0;
    }

    .hamburger.open span:nth-child(3) {
      transform: translateY(-7px) rotate(-45deg);
    }


    .mobile-menu {
      display: none;
      position: fixed;
      top: 68px;
      left: 0;
      right: 0;
      z-index: 99;
      background: rgba(255, 255, 255, 0.97);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(0, 0, 0, 0.07);
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), padding 0.3s;
    }

    .mobile-menu.open {
      max-height: 420px;
      padding: 1rem 0 1.5rem;
    }

    .mobile-search {
      margin: 0 5% 0.5rem;
      display: flex;
      align-items: center;
      background: var(--surface-container);
      border-radius: 2rem;
      padding: 0.5rem 1rem;
      gap: 0.5rem;
    }

    .mobile-search input {
      border: none;
      background: transparent;
      outline: none;
      font-size: 0.85rem;
      font-family: 'Inter', sans-serif;
      color: var(--on-surface);
      width: 100%;
    }

    .mobile-search input::placeholder {
      color: var(--outline);
    }

    .mobile-menu ul {
      list-style: none;
      padding: 0 5%;
    }

    .mobile-menu ul li a {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.85rem 0.75rem;
      font-family: 'Manrope', sans-serif;
      font-weight: 600;
      font-size: 1rem;
      color: var(--on-surface-variant);
      text-decoration: none;
      border-radius: var(--radius);
      border-bottom: 1px solid rgba(0, 0, 0, 0.04);
      transition: background 0.15s, color 0.15s;
    }

    .mobile-menu ul li:last-child a {
      border-bottom: none;
    }

    .mobile-menu ul li a:hover,
    .mobile-menu ul li a.active {
      background: var(--primary-light);
      color: var(--primary);
    }

    .menu-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--outline-variant);
      flex-shrink: 0;
      transition: background 0.15s;
    }

    .mobile-menu ul li a.active .menu-dot,
    .mobile-menu ul li a:hover .menu-dot {
      background: var(--primary);
    }


    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }

      .nav-search {
        display: none;
      }

      nav .btn-logout {
        display: none;
      }

      .mobile-menu .btn-logout {
        display: flex;
        width: 90%;
        margin: 1.5rem auto;
        justify-content: center;
        padding: 12px;
      }



      .hamburger {
        display: flex;
      }

      .mobile-menu {
        display: block;
      }

    }
  </style>
</head>

<body>


  <nav>

    <a href="#" class="nav-logo">The Ethereal Merchant</a>

    <ul class="nav-links">
      <li><a href="/home">Home</a></li>
      <li><a href="/product">Products</a></li>
      <li><a href="/about">About Us</a></li>
      <li><a href="/contact">Contact Us</a></li>
    </ul>

    <div class="nav-right">

      <div class="nav-search">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8" />
          <path d="M21 21l-4.35-4.35" />
        </svg>
        <input type="text" placeholder="Curate your space..." />
      </div>

      <button id="logbtn" class="btn-logout">Logout</button>
      <script>
        let logbtn = document.getElementById('logbtn');
        if (logbtn) {
          logbtn.onclick = function() {
            window.location.href = '/logout';
          }
        }
      </script>

      <div class="nav-bag">
        <svg width="22" height="22" fill="#28a745" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" />
          <line x1="3" y1="6" x2="21" y2="6" />
          <path d="M16 10a4 4 0 01-8 0" />
        </svg>
      </div>

      <button class="hamburger" id="hamburgerBtn" aria-label="Open menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>

    </div>
  </nav>


  <div class="mobile-menu" id="mobileMenu">

    <div class="mobile-search">
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="8" />
        <path d="M21 21l-4.35-4.35" />
      </svg>
      <input type="text" placeholder="Curate your space..." />
    </div>

    <ul>
      <li><a href="/home"><span class="menu-dot"></span>Home</a></li>
      <li><a href="/product"><span class="menu-dot"></span>Products</a></li>
      <li><a href="/about"><span class="menu-dot"></span>About Us</a></li>
      <li><a href="/contact"><span class="menu-dot"></span>Contact Us</a></li>
    </ul>
    <button class="btn-logout">Logout</button>


  </div>


  <script>
    const btn = document.getElementById('hamburgerBtn');
    const menu = document.getElementById('mobileMenu');

    btn.addEventListener('click', () => {
      const isOpen = menu.classList.toggle('open');
      btn.classList.toggle('open', isOpen);
      btn.setAttribute('aria-expanded', isOpen);
    });

    menu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        menu.classList.remove('open');
        btn.classList.remove('open');
        btn.setAttribute('aria-expanded', false);
      });
    });

    document.addEventListener('click', (e) => {
      if (!btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('open');
        btn.classList.remove('open');
        btn.setAttribute('aria-expanded', false);
      }
    });
  </script>
  <script>
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-links a, .mobile-menu a').forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === currentPath) {
        link.classList.add('active');
      }
    });
  </script>
</body>

</html>