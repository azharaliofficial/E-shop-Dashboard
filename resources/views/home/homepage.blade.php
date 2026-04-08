<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Ethereal Merchant | Curated Digital Gallery</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;400;600;800&family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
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
      --primary-dark: #002f9a;
      --primary-light: #dce1ff;
      --surface: #f8f9fa;
      --surface-low: #f3f4f5;
      --surface-container: #edeeef;
      --on-surface: #191c1d;
      --on-surface-variant: #434656;
      --outline: #737688;
      --outline-variant: #c3c5d9;
      --white: #ffffff;
      --dark: #1a1c1e;
      --radius: 0.5rem;
      --radius-lg: 0.75rem;
      --shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
      --shadow-lg: 0 8px 48px rgba(0, 65, 200, 0.15);
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--surface);
      color: var(--on-surface);
      line-height: 1.6;
      overflow-x: hidden;
    }



    .hero {
      min-height: 60vh;
      margin-top: 0;
      margin-bottom: 0;
      padding-bottom: 0;
      padding: 0px 5% 100px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
      overflow: hidden;
      position: relative;
    }


    .hero-badge {
      font-family: 'Manrope', sans-serif;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--primary);
      margin-bottom: 1.25rem;
      display: block;
    }

    .hero h1 {
      font-family: 'Manrope', sans-serif;
      font-size: clamp(3rem, 7vw, 6rem);
      font-weight: 800;
      line-height: 1;
      letter-spacing: -0.04em;
      color: var(--on-surface);
      margin-bottom: 1.5rem;
    }

    .hero h1 em {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-weight: 400;
      color: var(--primary);
    }

    .hero p {
      font-size: 1rem;
      color: var(--on-surface-variant);
      max-width: 420px;
      margin-bottom: 2.5rem;
      line-height: 1.75;
    }

    .hero-actions {
      display: flex;
      align-items: center;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: var(--white);
      border: none;
      padding: 1rem 2.5rem;
      border-radius: var(--radius);
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.85rem;
      letter-spacing: 0.04em;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(0, 65, 200, 0.3);
      transition: transform 0.2s, box-shadow 0.2s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 32px rgba(0, 65, 200, 0.4);
    }

    .btn-film {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      background: none;
      border: none;
      cursor: pointer;
      font-family: 'Manrope', sans-serif;
      font-weight: 600;
      font-size: 0.9rem;
      color: var(--on-surface);
      transition: color 0.2s;
    }

    .btn-film:hover {
      color: var(--primary);
    }

    .hero-image-wrap {
      position: relative;
    }

    .hero-img {
      width: 63%;
      aspect-ratio: 4/5;
      object-fit: cover;
      object-position: center top;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg);
      display: block;
      margin: 0 auto;
    }

    .buy-btn {
      position: absolute;
      bottom: 25px;
      left: 50%;
      transform: translateX(-50%);
      background: #111;
      color: #fff;
      width: auto;
      min-width: 160px;
      padding: 14px 30px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border: none;
      cursor: pointer;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      white-space: nowrap;
      z-index: 10;
    }

    @media (min-width: 1024px) {
      .buy-btn:hover {
        background: #0047cc;
        transform: translateX(-50%) translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 71, 204, 0.4);
      }
    }

    @media (max-width: 480px) {
      .buy-btn {
        bottom: 20px;
        padding: 12px 25px;
        font-size: 11px;
        min-width: 140px;
      }
    }


    .products-section {
      padding: 3rem 5%;
      background: var(--surface);
    }

    .products-section .section-head {
      text-align: center;
      margin-bottom: 2rem;
    }

    .products-section h2 {
      font-family: 'Manrope', sans-serif;
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 800;
      letter-spacing: -0.03em;
      margin-bottom: 0.75rem;
      color: var(--primary);
    }

    .products-section .section-head p {
      font-size: 0.9rem;
      color: var(--on-surface-variant);
      max-width: fit-content;
      margin: 0 auto;
    }

    .products-section {
      padding: 3rem 5%;
      background: var(--surface);
    }

    .products-section .section-head {
      text-align: center;
      margin-bottom: 2rem;
    }

    .products-section h2 {
      font-family: 'Manrope', sans-serif;
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 800;
      letter-spacing: -0.03em;
      margin-bottom: 0.75rem;
      color: var(--primary);
    }

    .products-section .section-head p {
      font-size: 0.9rem;
      color: var(--on-surface-variant);
      max-width: fit-content;
      margin: 0 auto;
    }

    .products-grid {
      width: 100%;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2.5rem;
    }

    .product-card {
      display: flex;
      flex-direction: column;
      background: var(--surface-container, #f5f5f5);
      border-radius: var(--radius-lg);
      padding: 1.25rem;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
    }

    .product-img-wrap {
      border-radius: var(--radius);
      background: var(--surface-container);
      overflow: hidden;
      position: relative;
      margin-bottom: 1.25rem;
      aspect-ratio: 6/3;
    }

    .product-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
      display: block;
    }

    .product-card:hover .product-img-wrap img {
      transform: scale(1.06);
    }

    .quick-view {
      position: absolute;
      bottom: 1.25rem;
      left: 50%;
      transform: translateX(-50%) translateY(10px);
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: none;
      padding: 0.65rem 2rem;
      border-radius: var(--radius);
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.8rem;
      cursor: pointer;
      opacity: 0;
      transition: opacity 0.3s, transform 0.3s;
      white-space: nowrap;
    }

    .product-card:hover .quick-view {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    .product-info {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
      margin-bottom: 1rem;
      flex: 1;
    }

    .product-info h4 {
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 1rem;
      margin: 0;
    }

    .product-info p {
      font-size: 0.78rem;
      color: var(--on-surface-variant);
      margin: 0;
    }

    .product-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: auto;
    }

    .product-price {
      font-family: 'Manrope', sans-serif;
      font-weight: 800;
      color: var(--primary);
      font-size: 1.1rem;
      white-space: nowrap;
    }

    .cta-section {
      padding: 1rem 5%;
    }

    .cta-box {
      padding: 1rem 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .cta-box h2 {
      font-family: 'Manrope', sans-serif;
      font-size: clamp(1.75rem, 3vw, 2.25rem);
      font-weight: 800;
      color: var(--primary);
      letter-spacing: -0.04em;
      margin-bottom: 0.5rem;
    }

    .cta-box p {
      color: rgba(4, 4, 4, 0.6);
      font-size: 0.95rem;
      max-width: 520px;
      margin: 0 auto 2.5rem;
      line-height: 1.75;
    }

    .cta-form {
      display: flex;
      gap: 0.75rem;
      max-width: 440px;
      margin: 0 auto;
      flex-wrap: wrap;
      justify-content: center;
    }

    .cta-form input {
      flex: 1;
      min-width: 220px;
      background: rgba(0, 0, 0, 0.06);
      border: 1px solid rgba(0, 0, 0, 0.1);
      color: #020202;
      padding: 0.9rem 1.25rem;
      border-radius: 50px;
      font-family: 'Inter', sans-serif;
      font-size: 0.85rem;
      outline: none;
      transition: border-color 0.2s;
    }

    .cta-form input::placeholder {
      color: rgba(0, 0, 0, 0.35);
    }

    .cta-form input:focus {
      border-color: var(--primary);
    }

    .btn-subscribe {
      background: #0047cc;
      color: white;
      border: none;
      padding: 0.9rem 1.75rem;
      border-radius: 50px;
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.85rem;
      cursor: pointer;
      transition: background 0.2s;
      white-space: nowrap;
    }

    .btn-subscribe:hover {
      background: var(--primary-dark);
    }


    @media (max-width: 1024px) {
      .hero {
        grid-template-columns: 1fr;
        padding: 90px 5% 50px;
        text-align: center;
      }

      .hero p {
        margin: 0 auto 2.5rem;
      }

      .hero-actions {
        justify-content: center;
      }

      .hero-image-wrap {
        max-width: 420px;
        margin: 0 auto;
      }

      .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.75rem;
      }
    }


    @media (max-width: 480px) {
      .hero-image-wrap {
        max-width: 280px;
      }

      .buy-btn {
        bottom: 14px;
        padding: 11px 22px;
        font-size: 11px;
        min-width: 130px;
      }
    }
  </style>
</head>

<body>

  <x-nav-bar />


  <main>



    <section class="hero">
      <div class="hero-content">
        <span class="hero-badge">New Collection 2026</span>
        <h1>Artistry in<br /><em>Every Detail.</em></h1>
        <p>A curated selection of high-end essentials that blur the line between utility and fine art. Designed for the modern minimalist.</p>
        <div class="hero-actions">
          <a href="/product" class="btn-primary">Shop Now</a>
        </div>
      </div>

      @if($shoes)
      <div class="hero-image-wrap">
        <img class="hero-img"
          src="{{asset('storage/'.$shoes->product_photo)}}"
          alt="$shoes->product_name" />
        <a href="/order/{{ $shoes->id }}/page">
          <button class="buy-btn">
            Buy Now
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
          </button>
        </a>
      </div>
      @endif
    </section>

    <section class="products-section">
      <div class="section-head">
        <h2>Seasonal Essentials</h2>
        <p>Limited releases chosen for their timeless appeal and superior functionality.</p>
      </div>
      <div class="products-grid">
        @if($shoes)
        <div class="product-card">
          <div class="product-img-wrap">
            <img src="{{asset('storage/'.$shoes->product_photo)}}" alt="Sneaker 1" />
            <a href="/order/{{ $shoes->id }}/page">
              <button class="quick-view">Quick View</button>
            </a>
          </div>
          <div class="product-info">
            <h4>{{$shoes->product_name}}</h4>
            <p>{{$shoes->description}}</p>
          </div>
          <div class="product-footer">
            <span class="product-price">{{$shoes->saleprice}}</span>
          </div>
        </div>
        @endif

        @if($clothes)
        <div class="product-card">
          <div class="product-img-wrap">
            <img src="{{asset('storage/'.$clothes->product_photo)}}" alt="Sneaker 2" />
            <a href="/order/{{ $clothes->id }}/page">
              <button class="quick-view">Quick View</button>
            </a>
          </div>
          <div class="product-info">
            <h4>{{$clothes->product_name}}</h4>
            <p>{{$clothes->description}}</p>
          </div>
          <div class="product-footer">
            <span class="product-price">{{$clothes->saleprice}}</span>
          </div>
        </div>
        @endif

        @if($jewellery)
        <div class="product-card">
          <div class="product-img-wrap">
            <img src="{{asset('storage/'.$jewellery->product_photo)}}" alt="Sneaker 3" />
            <a href="/order/{{ $jewellery->id }}/page">
              <button class="quick-view">Quick View</button>
            </a>
          </div>
          <div class="product-info">
            <h4>{{$jewellery->product_name}}</h4>
            <p>{{$jewellery->description}}</p>
          </div>
          <div class="product-footer">
            <span class="product-price">{{$jewellery->saleprice}}</span>
          </div>
        </div>
        @endif
      </div>
    </section>

    <section class="cta-section">
      <div class="cta-box">
        <h2>Become a Resident.</h2>
        <p>Join our exclusive newsletter to receive early access to limited drops, artist collaborations, and curated editorial content.</p>
        <div class="cta-form">
          <input type="email" placeholder="Your email address" />
          <button class="btn-subscribe">Subscribe</button>
        </div>
      </div>
    </section>

  </main>


  <x-footer />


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

</body>

</html>