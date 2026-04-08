<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us – The Ethereal Merchant</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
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
      --surface: #f8f9fa;
      --on-surface: #191c1d;
      --on-variant: #434656;
      --outline: #737688;
      --outline-var: #c3c5d9;
      --radius: 0.5rem;
      --radius-lg: 0.75rem;
    }

    * {
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--surface);
      color: var(--on-surface);
      padding: 0;
      margin: 0;
    }

    main {
      min-height: 75vh;
      display: flex;
      align-items: center;
      padding: 0rem 5%;
      margin: 0;
    }


    .contact-section {
      max-width: 1100px;
      width: 100%;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2.5rem;
      align-items: center;
    }


    .contact-left {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .contact-heading {
      font-family: 'Manrope', sans-serif;
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: -0.04em;
      color: var(--on-surface);
      line-height: 1.1;
    }

    .contact-subtitle {
      font-size: 0.85rem;
      color: var(--on-variant);
      line-height: 1.6;
    }

    /* Info list */
    .contact-info-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .contact-info-item {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
    }

    .contact-icon {
      color: var(--primary);
      background: #eef2ff;
      padding: 7px;
      border-radius: 10px;
      display: flex;
      flex-shrink: 0;
    }

    .contact-icon .material-symbols-outlined {
      font-size: 18px;
      font-variation-settings: 'FILL' 1;
    }

    .contact-info-label {
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.62rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--outline);
      margin-bottom: 0.15rem;
    }

    .contact-info-value {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--on-surface);
      line-height: 1.4;
    }

    .social-icons {
      display: flex;
      gap: 0.5rem;
      margin-top: 0.2rem;
    }

    .social-icons a {
      color: var(--primary);
      display: flex;
      align-items: center;
      transition: opacity 0.2s;
    }

    .social-icons a:hover {
      opacity: 0.7;
    }

    .social-icons .material-symbols-outlined {
      font-size: 18px;
    }

    .map-wrapper {
      border-radius: var(--radius-lg);
      overflow: hidden;
      height: 90px;
      background: #e7e8e9;
      position: relative;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
      margin-top: 0.25rem;
    }

    .map-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top;
      display: block;
    }


    .contact-form-card {
      background: #ffffff;
      padding: 1.75rem 2rem;
      border-radius: 1.25rem;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.07);
      border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .form-group {
      margin-bottom: 1rem;
    }

    .form-label {
      display: block;
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.65rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--outline);
      margin-bottom: 0.4rem;
    }

    .form-input,
    .form-textarea {
      width: 100%;
      background: #fcfcfc;
      border: 1px solid #edeeef;
      border-radius: var(--radius);
      padding: 0.6rem 0.85rem;
      font-size: 0.88rem;
      font-family: 'Inter', sans-serif;
      color: var(--on-surface);
      outline: none;
      transition: border-color 0.25s, box-shadow 0.25s;
    }

    .form-input:focus,
    .form-textarea:focus {
      border-color: var(--primary);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(0, 65, 200, 0.06);
    }

    .form-textarea {
      resize: none;
      height: 90px;
    }

    .submit-btn {
      background: var(--primary);
      width: 100%;
      padding: 0.8rem;
      border-radius: var(--radius);
      border: none;
      color: #ffffff;
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.88rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: background 0.2s, transform 0.2s;
      margin-top: 0.25rem;
    }

    .submit-btn .material-symbols-outlined {
      font-size: 18px;
    }

    .submit-btn:hover {
      background: #0036a7;
      transform: translateY(-1px);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    @media (max-width: 900px) {
      .contact-section {
        grid-template-columns: 1fr;
        gap: 1.75rem;
      }

      main {
        padding: 1.5rem 5%;
        align-items: flex-start;
      }
    }

    @media (max-width: 480px) {
      .contact-heading {
        font-size: 1.6rem;
      }

      .contact-form-card {
        padding: 1.25rem;
      }

      .map-wrapper {
        height: 120px;
      }
    }
  </style>
</head>

<body>

  <x-nav-bar />
  <main>
    <section class="contact-section">

      <div class="contact-left">

        <h2 class="contact-heading">Get in Touch</h2>
        <p class="contact-subtitle">
          Our concierge team is available to assist with any inquiries
          regarding our curated collections or custom sourcing.
        </p>

        <ul class="contact-info-list">

          <li class="contact-info-item">
            <div class="contact-icon">
              <span class="material-symbols-outlined">call</span>
            </div>
            <div>
              <p class="contact-info-label">Phone</p>
              <p class="contact-info-value">+923118902118</p>
            </div>
          </li>

          <!-- Location -->
          <li class="contact-info-item">
            <div class="contact-icon">
              <span class="material-symbols-outlined">location_on</span>
            </div>
            <div>
              <p class="contact-info-label">Location</p>
              <p class="contact-info-value">Regal raod <br />Fasialabad</p>
            </div>
          </li>



        </ul>

        <div class="map-wrapper">
          <img
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNVpGa6d9kxc6yDqKII9TDdfUKUs4RcOIJ-iTboli-1-Y4flh44GMwG5zqaoxqRVsdcwzQ6yjC39S_NJWDnD_n491cKTlv7N_7Pz8TRHqDh8_37FFpTZAkkQ3FLeLxeXKEl-Nk-AJpHGIHLmDyUgpTXbws4HFwywglMFMiAcz3uOCI5TdE-XF5psFqI7jjA9UoSWry1_4kdXjLrdlTyX7nqO7epK0ZwSFHOBu9tPqabaoL1r8UWvJSYnd0x6hEjAYYEs5gs9ufH4kl"
            alt="Map" />
        </div>

      </div>

      <div class="contact-form-card">
        <form>

          <div class="form-group">
            <label class="form-label" for="name">Name</label>
            <input class="form-input" type="text" id="name" placeholder="Your full name" />
          </div>

          <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input class="form-input" type="email" id="email" placeholder="email@example.com" />
          </div>

          <div class="form-group">
            <label class="form-label" for="message">Message</label>
            <textarea class="form-textarea" id="message" placeholder="How can we help you?"></textarea>
          </div>

          <button class="submit-btn" type="submit">
            <span>Send Message</span>
            <span class="material-symbols-outlined">send</span>
          </button>

        </form>
      </div>

    </section>
  </main>

  <x-footer />

</body>

</html>