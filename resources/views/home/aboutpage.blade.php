<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>About Us – The Ethereal Merchant</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f8f9fa;
      color: #191c1d;
      font-family: 'Inter', sans-serif;
    }

    ::selection {
      background: #dce1ff;
      color: #001551;
    }

    .material-symbols-outlined {
      font-family: 'Material Symbols Outlined';
      font-weight: normal;
      font-style: normal;
      font-size: 20px;
      line-height: 1;
      display: inline-block;
      white-space: nowrap;
      direction: ltr;
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }


    .about-hero {
      max-width: 1100px;
      margin: 0 auto;
      padding: 3rem 1.5rem;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
    }

    .about-label {
      display: block;
      color: #0041c8;
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.65rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      margin-bottom: 0.75rem;
    }

    .about-heading {
      font-family: 'Manrope', sans-serif;
      font-size: 2.8rem;
      font-weight: 800;
      letter-spacing: -0.04em;
      color: #191c1d;
      line-height: 1.05;
      margin-bottom: 1.2rem;
    }

    .about-heading .highlight {
      color: #0041c8;
    }

    .about-description {
      color: #434656;
      font-size: 0.9rem;
      line-height: 1.75;
      margin-bottom: 1.5rem;
      max-width: 22rem;
    }

    .about-founded {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .divider-line {
      width: 2.5rem;
      height: 1px;
      background: rgba(195, 197, 217, 0.5);
    }

    .founded-text {
      font-family: 'Manrope', sans-serif;
      font-weight: 600;
      font-size: 0.8rem;
      color: #191c1d;
    }

    .about-images {
      position: relative;
    }

    .main-image-wrapper {
      width: 100%;
      aspect-ratio: 4/3;
      border-radius: 0.375rem;
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(25, 28, 29, 0.10);
    }

    .main-image-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .breakout-image {
      position: absolute;
      bottom: -1.5rem;
      left: -1.5rem;
      width: 8rem;
      height: 10.5rem;
      border-radius: 0.375rem;
      overflow: hidden;
      border: 5px solid #f8f9fa;
      box-shadow: 0 12px 30px rgba(25, 28, 29, 0.12);
    }

    .breakout-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }


    .mission-section {
      background: #f0f1f2;
      padding: 4rem 0;
      margin-top: 2rem;
    }

    .mission-inner {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 1.5rem;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2.5rem;
    }

    .mission-card {
      display: flex;
      flex-direction: column;
      gap: 0.9rem;
    }

    .mission-icon {
      width: 2.5rem;
      height: 2.5rem;
      background: #ffffff;
      border-radius: 9999px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #0041c8;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .mission-title {
      font-family: 'Manrope', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: #191c1d;
    }

    .mission-text {
      color: #434656;
      font-size: 0.85rem;
      line-height: 1.7;
    }

    @media (max-width: 768px) {
      .about-hero {
        grid-template-columns: 1fr;
        padding: 2rem 1.2rem;
        gap: 2rem;
      }

      .about-heading {
        font-size: 2rem;
      }

      .breakout-image {
        display: none;
      }

      .mission-inner {
        grid-template-columns: 1fr;
        gap: 2rem;
      }
    }
  </style>
</head>

<body>
  <x-nav-bar />

  <section class="about-hero">

    <div class="about-hero-text">
      <span class="about-label">Our Philosophy</span>

      <h1 class="about-heading">
        The Digital<br />
        <span class="highlight">Curator.</span>
      </h1>

      <p class="about-description">
        We reject the rigid, boxed-in layouts of the past. Our mission is to treat every
        interaction like a high-end gallery experience, where intentional asymmetry meets
        expansive breathing room.
      </p>

      <div class="about-founded">
        <div class="divider-line"></div>
        <span class="founded-text">Founded 2026</span>
      </div>
    </div>

    <div class="about-images">
      <div class="main-image-wrapper">
        <img
          src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_V-b564yknmsb_HzI7wTLEkDRaMrFN-fGpV47vI4J1FgERm_1X6fsNARk1BMQTxgaQ67QgN2LT0aHd8TQV1C1Bj_AlwcDpKzLnZi2NaLtTi3meUqJepz6Ul_mX1Cdt95hFCI_MiuJIP1lD4kaoweDFC-HwzYt4MHDm1cN_8fmVwMuqxzzwobDM0G4u3CLW-0bQV9q39bEESrPhXNf4IW74p0u0KtaoapHN9iOLFDhN85oDvYZRA3ibHmJ8y13RLJ9pDE9XWPW5Pcr"
          alt="Modern minimalist office space" />
      </div>
      <div class="breakout-image">
        <img
          src="https://lh3.googleusercontent.com/aida-public/AB6AXuAMY0AwBC_fnNTBLffPppPPl070JlebmWLoE2KkBh3076Tt8OmsgqRMmTFXoJRiBJZrs2STMLhbPxX8JxqU9EJzEuiaWbcjCR8d_MNXgoiPldWe2OklGvfNjHUqAfRzpaDqxOylECMfxplCy2zc0w3bEFYMsaHoOtwMkn4j-NiYoj1aHD2mCIiuY7jR2yxf7GQp6nABxl3Kx89-Jq-TvJ0dpsZlvw5ZEDBA-_Gim5N19BSJHVrZWLTjXfAH0HrwanOvLUyyUb2I3th-"
          alt="Designer watch on marble" />
      </div>
    </div>

  </section>

  <section class="mission-section">
    <div class="mission-inner">

      <div class="mission-card">
        <div class="mission-icon">
          <span class="material-symbols-outlined">auto_awesome</span>
        </div>
        <h3 class="mission-title">Pure Intent</h3>
        <p class="mission-text">
          Every pixel is placed with purpose. We believe that clarity is the ultimate
          form of luxury in a noisy digital world.
        </p>
      </div>

      <div class="mission-card">
        <div class="mission-icon">
          <span class="material-symbols-outlined">verified</span>
        </div>
        <h3 class="mission-title">Quality First</h3>
        <p class="mission-text">
          Our curation process is rigorous. We only feature products that stand the
          test of time and aesthetic integrity.
        </p>
      </div>

      <div class="mission-card">
        <div class="mission-icon">
          <span class="material-symbols-outlined">eco</span>
        </div>
        <h3 class="mission-title">Eco Conscious</h3>
        <p class="mission-text">
          Sustainability isn't a trend; it's our foundation. We partner with makers
          who respect the planet as much as the craft.
        </p>
      </div>

    </div>
  </section>
  <x-footer />
</body>

</html>