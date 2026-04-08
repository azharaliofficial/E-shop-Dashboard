<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CURATED | Admin Console</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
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
      --primary: #000613;
      --primary-blue: #0041c8;
      --primary-fixed: #d4e3ff;
      --primary-container: #001f3f;
      --secondary: #50606f;
      --secondary-container: #d1e1f4;
      --surface: #faf9fc;
      --surface-low: #f4f3f6;
      --surface-high: #e9e7eb;
      --surface-container: #efedf0;
      --surface-white: #ffffff;
      --on-surface: #1a1c1e;
      --on-variant: #43474e;
      --outline: #74777f;
      --outline-var: #c4c6cf;
      --error: #ba1a1a;
      --error-container: #ffdad6;
      --radius: 0.5rem;
      --radius-xl: 0.75rem;
      --shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.10);
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--surface);
      color: var(--on-surface);
      display: flex;
      min-height: 100vh;
      overflow: hidden;
    }

    h1,
    h2,
    h3,
    h4 {
      font-family: 'Manrope', sans-serif;
    }

    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      display: inline-block;
      line-height: 1;
    }

    aside {
      width: 256px;
      min-width: 256px;
      height: 100vh;
      background: #f8fafc;
      border-right: 1px solid #e2e8f0;
      display: flex;
      flex-direction: column;
      padding: 1.5rem;
      gap: 0.5rem;
      position: sticky;
      top: 0;
      z-index: 100;
      transition: transform 0.3s ease;
    }

    .sidebar-logo {
      margin-bottom: 2rem;
      padding: 0 1rem;
    }

    .sidebar-logo h1 {
      font-size: 1.1rem;
      font-weight: 800;
      color: #0f172a;
    }

    .sidebar-logo p {
      font-size: 0.72rem;
      color: var(--secondary);
      margin-top: 0px;
    }

    nav {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.625rem 1rem;
      border-radius: var(--radius);
      font-size: 0.875rem;
      font-weight: 500;
      color: #475569;
      text-decoration: none;
      transition: all 0.15s;
      border: none;
      background: none;
      cursor: pointer;
      width: 100%;
      text-align: left;
    }

    .nav-link:hover {
      background: #e2e8f0;
      transform: translateX(4px);
    }

    .nav-link.active {
      background: #0f172a;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    .nav-link .material-symbols-outlined {
      font-size: 20px;
    }

    .nav-link.active .material-symbols-outlined {
      font-variation-settings: 'FILL' 1, 'wght' 400;
    }

    .sidebar-bottom {
      margin-top: auto;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(196, 198, 207, 0.2);
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 1rem;
      background: rgba(255, 255, 255, 0.5);
      border-radius: var(--radius-xl);
      margin-top: 0.5rem;
    }

    .user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      overflow: hidden;
      background: var(--primary-container);
      flex-shrink: 0;
    }

    .user-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .user-info {
      flex: 1;
    }

    .user-info span:first-child {
      display: block;
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--primary);
      line-height: 1.2;
    }

    .user-info span:last-child {
      font-size: 0.625rem;
      color: var(--secondary);
    }

    .btn-logout-icon {
      background: none;
      border: none;
      cursor: pointer;
      color: #94a3b8;
      display: flex;
      align-items: center;
      transition: color 0.2s;
    }

    .btn-logout-icon:hover {
      color: var(--error);
    }

    .btn-logout-icon .material-symbols-outlined {
      font-size: 16px;
    }

    .mobile-topbar {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 56px;
      background: var(--surface-white);
      border-bottom: 1px solid #e2e8f0;
      align-items: center;
      justify-content: space-between;
      padding: 0 1rem;
      z-index: 200;
      box-shadow: var(--shadow);
    }

    .mobile-topbar h1 {
      font-size: 1rem;
      font-weight: 800;
      color: #0f172a;
    }

    .hamburger {
      background: none;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 6px;
      border-radius: var(--radius);
      color: var(--on-surface);
    }

    .hamburger:hover {
      background: var(--surface-low);
    }

    .hamburger .material-symbols-outlined {
      font-size: 24px;
    }

    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: 99;
    }

    .overlay.show {
      display: block;
    }

    main {
      flex: 1;
      height: 100vh;
      overflow-y: auto;
      background: var(--surface);
      padding: 3rem;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-bottom: 3rem;
    }

    .page-header h2 {
      font-size: 2.5rem;
      font-weight: 800;
      letter-spacing: -0.04em;
      color: var(--primary);
      margin-bottom: 0.5rem;
    }

    .page-header p {
      font-size: 0.9rem;
      color: var(--secondary);
      max-width: 400px;
    }

    .header-btns {
      display: flex;
      gap: 0.75rem;
    }

    .btn-outline-sm {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.625rem 1.5rem;
      background: var(--surface-low);
      color: var(--on-surface);
      border: 1px solid rgba(196, 198, 207, 0.25);
      border-radius: var(--radius);
      font-weight: 500;
      font-size: 0.875rem;
      cursor: pointer;
      transition: background 0.2s;
    }

    .btn-outline-sm:hover {
      background: var(--surface-high);
    }

    .btn-outline-sm .material-symbols-outlined {
      font-size: 16px;
    }

    .btn-primary-sm {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.625rem 1.5rem;
      background: var(--primary);
      color: #ffffff;
      border: none;
      border-radius: var(--radius);
      font-weight: 500;
      font-size: 0.875rem;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 6, 19, 0.12);
      transition: opacity 0.2s;
    }

    .btn-primary-sm:hover {
      opacity: 0.88;
    }

    .btn-primary-sm .material-symbols-outlined {
      font-size: 16px;
    }

    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      margin-bottom: 3rem;
    }

    .metric-card {
      background: var(--surface-white);
      border-radius: var(--radius-xl);
      padding: 2rem;
      height: 192px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: box-shadow 0.3s;
    }

    .metric-card:hover {
      box-shadow: 0 20px 40px rgba(0, 6, 19, 0.06);
    }

    .metric-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .metric-icon {
      padding: 0.75rem;
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .metric-icon .material-symbols-outlined {
      font-size: 22px;
    }

    .metric-icon.blue {
      background: var(--primary-container);
      color: var(--primary-fixed);
    }

    .metric-icon.teal {
      background: var(--secondary-container);
      color: var(--on-variant);
    }

    .metric-icon.grey {
      background: var(--surface-high);
      color: var(--primary);
    }

    .badge-green {
      font-size: 0.72rem;
      font-weight: 700;
      color: #166534;
      background: #f0fdf4;
      padding: 3px 8px;
      border-radius: 50px;
    }

    .badge-red {
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--error);
      background: rgba(255, 218, 214, 0.3);
      padding: 3px 8px;
      border-radius: 50px;
    }

    .metric-label {
      font-size: 0.65rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--secondary);
      margin-bottom: 0.25rem;
    }

    .metric-value {
      font-size: 1.875rem;
      font-weight: 900;
      color: var(--primary);
      letter-spacing: -0.02em;
    }

    .bottom-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 2rem;
    }

    .chart-card {
      background: var(--surface-white);
      border-radius: var(--radius-xl);
      padding: 2rem;
      position: relative;
      overflow: hidden;
    }

    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2.5rem;
    }

    .chart-header h3 {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary);
    }

    .chart-tabs {
      display: flex;
      gap: 1rem;
    }

    .chart-tab {
      font-size: 0.75rem;
      font-weight: 700;
      background: none;
      border: none;
      cursor: pointer;
      color: var(--secondary);
      opacity: 0.5;
      padding-bottom: 4px;
      transition: opacity 0.2s;
    }

    .chart-tab.active {
      color: var(--primary);
      opacity: 1;
      border-bottom: 2px solid var(--primary);
    }

    .chart-bars {
      height: 256px;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 1rem;
      padding: 0 0.5rem;
    }

    .bar-wrap {
      flex: 1;
      height: 100%;
      display: flex;
      align-items: flex-end;
      position: relative;
    }

    .bar {
      width: 100%;
      border-radius: 0.375rem 0.375rem 0 0;
      background: var(--surface-low);
      transition: background 0.2s;
      position: relative;
      cursor: pointer;
    }

    .bar:hover {
      background: var(--primary-fixed);
    }

    .bar.highlight {
      background: var(--primary-container);
    }

    .bar.highlight:hover {
      background: var(--primary);
    }

    .bar-tooltip {
      position: absolute;
      top: -2rem;
      left: 50%;
      transform: translateX(-50%);
      background: var(--primary);
      color: #fff;
      font-size: 0.625rem;
      padding: 3px 6px;
      border-radius: 4px;
      white-space: nowrap;
      opacity: 0;
      transition: opacity 0.2s;
      pointer-events: none;
    }

    .bar:hover .bar-tooltip {
      opacity: 1;
    }

    .chart-months {
      display: flex;
      justify-content: space-between;
      margin-top: 1rem;
      padding: 0 0.5rem;
    }

    .chart-months span {
      font-size: 0.625rem;
      font-weight: 700;
      color: var(--secondary);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      flex: 1;
      text-align: center;
    }

    .sellers-card {
      background: var(--surface-white);
      border-radius: var(--radius-xl);
      padding: 2rem;
    }

    .sellers-card h3 {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 1.5rem;
    }

    .sellers-list {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .seller-item {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .seller-img {
      width: 56px;
      height: 56px;
      border-radius: var(--radius);
      overflow: hidden;
      background: var(--surface-low);
      flex-shrink: 0;
    }

    .seller-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .seller-info {
      flex: 1;
    }

    .seller-info h4 {
      font-size: 0.875rem;
      font-weight: 700;
      color: var(--primary);
      transition: color 0.2s;
    }

    .seller-item:hover .seller-info h4 {
      color: var(--primary-container);
    }

    .seller-info p {
      font-size: 0.75rem;
      color: var(--secondary);
    }

    .seller-amount {
      font-size: 0.875rem;
      font-weight: 900;
      color: var(--primary);
    }

    .btn-view-all {
      width: 100%;
      margin-top: 1rem;
      padding: 0.75rem;
      border: 1px solid rgba(196, 198, 207, 0.35);
      border-radius: var(--radius);
      background: none;
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--secondary);
      cursor: pointer;
      transition: all 0.2s;
    }

    .btn-view-all:hover {
      background: var(--primary);
      color: #ffffff;
    }

    .transactions-section {
      margin-top: 3rem;
    }

    .transactions-section h3 {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 2rem;
    }

    .table-wrap {
      background: var(--surface-white);
      border-radius: var(--radius-xl);
      overflow: hidden;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      min-width: 560px;
    }

    thead tr {
      background: var(--surface-low);
    }

    thead th {
      padding: 1rem 2rem;
      font-size: 0.625rem;
      font-weight: 700;
      color: var(--secondary);
      text-transform: uppercase;
      letter-spacing: 0.12em;
    }

    thead th:last-child {
      text-align: right;
    }

    tbody tr {
      border-top: 1px solid rgba(196, 198, 207, 0.12);
      transition: background 0.15s;
    }

    tbody tr:hover {
      background: rgba(244, 243, 246, 0.5);
    }

    tbody td {
      padding: 1.5rem 2rem;
    }

    tbody td:last-child {
      text-align: right;
      font-weight: 900;
      color: var(--primary);
    }

    .td-id {
      font-family: monospace;
      font-size: 0.75rem;
      color: var(--primary);
    }

    .customer-cell {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .avatar-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.625rem;
      font-weight: 700;
      flex-shrink: 0;
    }

    .td-date {
      font-size: 0.75rem;
      color: var(--secondary);
    }

    .td-name {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--primary);
    }

    .badge-status {
      padding: 3px 10px;
      border-radius: 50px;
      font-size: 0.625rem;
      font-weight: 700;
      text-transform: uppercase;
    }

    .status-completed {
      background: #f0fdf4;
      color: #166534;
    }

    .status-processing {
      background: rgba(209, 225, 244, 0.35);
      color: var(--secondary);
    }

    @media (max-width: 1024px) {
      aside {
        width: 220px;
        min-width: 220px;
      }

      main {
        padding: 2rem;
      }

      .metrics-grid {
        grid-template-columns: 1fr 1fr;
      }

      .bottom-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
        overflow: auto;
      }

      aside {
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: 260px;
        transform: translateX(-100%);
        z-index: 150;
        box-shadow: var(--shadow-lg);
      }

      aside.open {
        transform: translateX(0);
      }

      .mobile-topbar {
        display: flex;
      }

      main {
        height: auto;
        padding: 1.25rem;
        padding-top: 72px;
      }

      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }

      .page-header h2 {
        font-size: 1.6rem;
      }

      .header-btns {
        flex-wrap: wrap;
        gap: 0.5rem;
      }

      .btn-outline-sm,
      .btn-primary-sm {
        padding: 0.5rem 1rem;
        font-size: 0.78rem;
      }

      .metrics-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
      }

      .metric-card {
        height: auto;
        padding: 1.25rem;
      }

      .metric-value {
        font-size: 1.5rem;
      }

      .bottom-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .chart-bars {
        height: 180px;
        gap: 0.4rem;
      }

      .transactions-section {
        margin-top: 1.5rem;
      }
    }
  </style>
</head>

<body>

  <body>

    <div class="mobile-topbar">
      <button class="hamburger" id="hamburgerBtn">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <h1>Admin Console</h1>
      <div style="width:40px"></div>
    </div>

    <div class="overlay" id="overlay"></div>

    <aside id="sidebar">
      <div class="sidebar-logo">
        <h1>Admin Console</h1>
      </div>

      <nav>
        <a href="#" class="nav-link active">
          <span class="material-symbols-outlined">analytics</span>
          Analytics
        </a>
        <a href="/addproduct" class="nav-link">
          <span class="material-symbols-outlined">inventory_2</span>
          Products
        </a>
        <a href="/inventory" class="nav-link">
          <span class="material-symbols-outlined">inventory_2</span>
          View Inventory
        </a>
        <a href="/admin/orders" class="nav-link">
          <span class="material-symbols-outlined">receipt_long</span>
          Orders
        </a>
      </nav>

      <div class="sidebar-bottom">
        <a href="{{route('admin.setting')}}" class="nav-link">
          <span class="material-symbols-outlined">settings</span>
          Settings
        </a>
        <div class="user-card">
          <div class="user-avatar">
            <img src="{{asset('storage/profiles/' . $admin->profile_photo)}}" alt="Admin" />
          </div>
          <div class="user-info">
            <span>{{$admin->fullname}}</span>
            <span>{{$admin->email}}</span>
          </div>
          <button class="btn-logout-icon" id="logoutbtn">
            <span class="material-symbols-outlined">logout</span>
          </button>
        </div>
      </div>
    </aside>

    <main>
      <div class="page-header">
        <div>
          <h2>Analytics Overview</h2>
        </div>
        <div class="header-btns">
          <button class="btn-primary-sm">
            <span class="material-symbols-outlined" onclick="window.print()">file_download</span>
            Export Report
          </button>
        </div>
      </div>

      <div class="metrics-grid">
        <div class="metric-card">
          <div class="metric-top">
            <div class="metric-icon blue"><span class="material-symbols-outlined">payments</span></div>
          </div>
          <div>
            <p class="metric-label">Total Revenue</p>
            <h3 class="metric-value">PKR {{ number_format($totalRevenue) }}</h3>
          </div>
        </div>
        <div class="metric-card">
          <div class="metric-top">
            <div class="metric-icon teal"><span class="material-symbols-outlined">trending_up</span></div>
          </div>
          <div>
            <p class="metric-label">Net Profit</p>
            <h3 class="metric-value">PKR {{ number_format($netProfit) }}</h3>
          </div>
        </div>
        <div class="metric-card">
          <div class="metric-top">
            <div class="metric-icon grey"><span class="material-symbols-outlined">shopping_bag</span></div>
          </div>
          <div>
            <p class="metric-label">Total Orders</p>
            <h3 class="metric-value">{{ number_format($totalOrders) }}</h3>
          </div>
        </div>
      </div>

      <div class="bottom-grid">
        <div class="chart-card">
          <div class="chart-header">
            <h3>Sales Trajectory</h3>
            <div class="chart-tabs">
              <button class="chart-tab active">Monthly</button>
            </div>
          </div>
          <div class="chart-bars">
            @php
            $maxVal = !empty($chartFinalData) ? max($chartFinalData) : 0;
            @endphp

            @foreach($chartFinalData as $val)
            @php
            $height = ($maxVal > 0) ? ($val / $maxVal * 100) : 0;
            @endphp

            <div class="bar-wrap">
              <div class="bar" style="height:<?php echo $height; ?>%;">
                <div class="bar-tooltip">{{ number_format($val/1000, 1) }}k</div>
              </div>
            </div>
            @endforeach
          </div>
          <div class="chart-months">
            <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
            <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
          </div>
        </div>

        <div class="sellers-card">
          <h3>Top Sellers</h3>
          <div class="sellers-list">
            @foreach($topSellers as $seller)
            <div class="seller-item">
              <div class="seller-img">
                <img src="{{ asset('storage/' . $seller->product_photo) }}" alt="Product" />
              </div>
              <div class="seller-info">
                <h4>{{ $seller->product_name }}</h4>
                <p>{{ $seller->units_sold }} Units sold</p>
              </div>
              <span class="seller-amount">PKR {{ number_format($seller->total_earned) }}</span>
            </div>
            @endforeach
          </div>
          <a href="/inventory">
            <button class="btn-view-all">View Product Inventory</button>
          </a>
        </div>
      </div>
    </main>

    <script>
      const hamburgerBtn = document.getElementById('hamburgerBtn');
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('overlay');

      hamburgerBtn.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
      });

      overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
      });

      document.getElementById('logoutbtn').addEventListener('click', () => {
        window.location.href = "/logout";
      });

      document.querySelectorAll('.chart-tab').forEach(tab => {
        tab.addEventListener('click', () => {
          document.querySelectorAll('.chart-tab').forEach(t => t.classList.remove('active'));
          tab.classList.add('active');
        });
      });

      document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
          document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
          link.classList.add('active');
        });
      });
    </script>
  </body>

</html>