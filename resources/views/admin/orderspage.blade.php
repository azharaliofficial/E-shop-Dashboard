<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Orders – Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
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
            --primary-dark: #002f9a;
            --surface: #f4f5f7;
            --white: #ffffff;
            --on-surface: #1a1c1e;
            --on-variant: #43474e;
            --outline: #c4c6cf;
            --error: #ba1a1a;
            --success: #198754;
            --warning: #d97706;
            --info: #0369a1;
            --radius: 0.5rem;
            --radius-lg: 0.75rem;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--on-surface);
            min-height: 100vh;
        }

        .filter-select {
            background: var(--white);
            border: 1px solid var(--outline);
            border-radius: var(--radius);
            padding: 0.7rem 2.5rem 0.7rem 1rem;
            font-size: 0.85rem;
            color: var(--on-surface);
            outline: none;
            min-width: 150px;
            cursor: pointer;
            box-shadow: var(--shadow);

            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;

            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2343474e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.8rem center;
            background-size: 1rem;
        }

        .material-symbols-outlined {
            font-size: 18px;
            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--outline);
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow);
        }

        .btn-back,
        .btn-export {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 8px 16px;
            border-radius: var(--radius);
            font-family: 'Manrope', sans-serif;
            font-weight: 700;
            font-size: 0.82rem;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-back {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 7px 15px;
            border-radius: var(--radius);
            font-family: 'Manrope', sans-serif;
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            border: none;
            background: #01040a;
            color: #ffffff;
        }

        .btn-back:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .btn-export {
            background: var(--primary);
            color: var(--white);
            border: none;
        }

        .topbar-center {
            text-align: center;
        }

        .topbar-center h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.03em;
        }

        .wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 1.25rem 1.5rem;
            border: 1px solid var(--outline);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-info p {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--on-variant);
            margin-bottom: 2px;
        }

        .stat-info h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
        }

        .search-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .search-input-wrap {
            flex: 1;
            min-width: 200px;
            display: flex;
            align-items: center;
            background: var(--white);
            border: 1px solid var(--outline);
            border-radius: var(--radius);
            padding: 0 1rem;
            gap: 0.5rem;
            box-shadow: var(--shadow);
        }

        .search-input-wrap input {
            border: none;
            outline: none;
            font-size: 0.88rem;
            width: 100%;
            padding: 0.7rem 0;
            background: transparent;
        }

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        .order-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--outline);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1rem 0.5rem;
        }

        .order-id {
            font-family: 'Manrope', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--on-variant);
        }

        .badge {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            text-transform: uppercase;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-delivered {
            background: #dcfce7;
            color: #166534;
        }

        .card-product {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-img {
            width: 56px;
            height: 56px;
            border-radius: var(--radius);
            object-fit: cover;
            border: 1px solid var(--outline);
            flex-shrink: 0;
        }

        .card-customer {
            padding: 0.75rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
        }

        .info-row .material-symbols-outlined {
            font-size: 14px;
            color: var(--primary-blue);
        }

        .card-total {
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f0f0f0;
        }

        .total-amount {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--primary-blue);
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
        }

        .card-actions form {
            flex: 1;
            display: flex;
        }

        .card-actions button {
            flex: 1;
            border: none;
            border-radius: var(--radius);
            padding: 8px;
            font-size: 0.68rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
        }

        .btn-status {
            background: #fef3c7;
            color: #92400e;
            width: 100%;
        }

        .btn-status.delivered-done {
            background: #dcfce7;
            color: #166534;
            cursor: default;
        }

        .btn-del {
            background: #fff0f0;
            color: var(--error);
            flex: none !important;
            width: 36px;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 200;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
            backdrop-filter: blur(2px);
        }

        .modal-overlay.show {
            opacity: 1;
            pointer-events: all;
        }

        .modal-box {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--outline);
            padding: 2rem 1.75rem;
            width: 100%;
            max-width: 380px;
            box-shadow: var(--shadow-lg);
            transform: scale(0.93) translateY(10px);
            transition: transform 0.22s ease;
        }

        .modal-overlay.show .modal-box {
            transform: scale(1) translateY(0);
        }

        @media (max-width: 1024px) {
            .orders-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .topbar {
                padding: 0 1rem;
            }

            .topbar-center h1 {
                font-size: 1.1rem;
            }

            .btn-back span,
            .btn-export span.material-symbols-outlined {
                display: none;
            }

            .wrapper {
                padding: 1rem;
            }

            .stats-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
                margin-bottom: 1rem;
            }

            .stat-info h3 {
                font-size: 1.1rem;
            }

            .orders-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .search-bar {
                gap: 0.75rem;
            }

            .search-input-wrap {
                min-width: unset;
            }

            .filter-select {
                min-width: unset;
                width: 100%;
                flex: 1;
            }
        }
    </style>
</head>

<body>

    @if(session('success'))
    <div class="success-toast" id="toast" style="position:fixed; top:64px; left:50%; transform:translateX(-50%); background:#198754; color:white; padding:10px 18px; border-radius:8px; z-index:300; box-shadow:var(--shadow-lg); font-weight:600;">
        <span class="material-symbols-outlined">check_circle</span> {{ session('success') }}
    </div>
    <script>
        setTimeout(() => document.getElementById('toast').style.display = 'none', 3500);
    </script>
    @endif

    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-icon" style="width:50px; height:50px; border-radius:50%; background:#fff0f0; border:1px solid #ffd5d5; display:flex; align-items:center; justify-content:center; margin-bottom:1rem;">
                <span class="material-symbols-outlined" style="color:var(--error); font-size:22px;">delete_forever</span>
            </div>
            <p style="font-family:'Manrope',sans-serif; font-size:1.1rem; font-weight:800; margin-bottom:0.4rem;">Order delete?</p>
            <p style="font-size:0.82rem; color:var(--on-variant); line-height:1.6; margin-bottom:1rem;">this order parmanently delete</p>
            <div style="display:inline-flex; align-items:center; gap:6px; background:var(--surface); border:1px solid var(--outline); border-radius:var(--radius); padding:6px 12px; font-size:0.78rem; font-weight:700; margin-bottom:1.5rem;">
                <span class="material-symbols-outlined" style="font-size:14px;">receipt_long</span>
                <span id="modal-order-id">#ORD-0000</span>
            </div>
            <div style="display:flex; gap:0.75rem;">
                <button onclick="closeModal()" style="flex:1; padding:10px; border-radius:var(--radius); border:1px solid var(--outline); background:none; cursor:pointer; font-weight:700;">No</button>
                <button onclick="submitDeleteForm()" style="flex:1; padding:10px; border-radius:var(--radius); border:none; background:var(--error); color:white; cursor:pointer; font-weight:700;">Yes Delete Order</button>
            </div>
        </div>
    </div>

    <div class="topbar">
        <a href="/admin" class="btn-back"><span class="material-symbols-outlined">arrow_back</span> Back</a>
        <div class="topbar-center">
            <h1>Orders</h1>
        </div>
        <button class="btn-export" onclick="window.print()"><span class="material-symbols-outlined">file_download</span> Export</button>
    </div>

    <div class="wrapper">
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon" style="background:#eef2ff;"><span class="material-symbols-outlined" style="color:#0041c8;">receipt_long</span></div>
                <div class="stat-info">
                    <p>Total Orders</p>
                    <h3>{{ $totalOrders }}</h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#dcfce7;"><span class="material-symbols-outlined" style="color:#166534;">check_circle</span></div>
                <div class="stat-info">
                    <p>Delivered</p>
                    <h3>{{ $deliveredCount }}</h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#fef3c7;"><span class="material-symbols-outlined" style="color:#92400e;">pending</span></div>
                <div class="stat-info">
                    <p>Pending</p>
                    <h3>{{ $pendingCount }}</h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#dcfce7;"><span class="material-symbols-outlined" style="color:#166534;">payments</span></div>
                <div class="stat-info">
                    <p>Revenue</p>
                    <h3>PKR {{ number_format($revenue) }}</h3>
                </div>
            </div>
        </div>

        <form action="{{ route('orders.index') }}" method="GET" class="search-bar" id="searchForm">
            <div class="search-input-wrap">
                <span class="material-symbols-outlined">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, ID or product..." autocomplete="off">
                @if(request('search'))
                <a href="{{ route('orders.index') }}" style="text-decoration:none; color:gray; padding-right:10px;">
                    <span class="material-symbols-outlined" style="font-size:16px;">close</span>
                </a>
                @endif
            </div>

            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
            </select>

            <button type="submit" style="background: black; color: white; border: none; border-radius: var(--radius); padding: 0 15px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <span class="material-symbols-outlined">search</span>
            </button>
        </form>

        <div class="orders-grid">
            @forelse($allOrders as $order)
            <div class="order-card">
                <div class="card-top">
                    <span class="order-id">#ORD-{{ $order->id }}</span>
                    <span class="badge {{ $order->status == 'delivered' ? 'badge-delivered' : 'badge-pending' }}">{{ $order->status }}</span>
                </div>
                <div class="card-product">
                    <img src="{{ asset('storage/' . ($order->product->product_photo ?? 'default.png')) }}" class="product-img">
                    <div class="product-info">
                        <h4>{{ $order->product->product_name ?? 'Unknown' }}</h4>
                        <p>Method: {{ $order->payment_method }}</p>
                    </div>
                </div>
                <div class="card-customer">
                    <div class="info-row"><span class="material-symbols-outlined">person</span><span>{{ $order->customer_name }}</span></div>
                    <div class="info-row"><span class="material-symbols-outlined">location_on</span><span>{{ $order->city }}, {{ $order->province }}</span></div>
                    <div class="info-row"><span class="material-symbols-outlined">call</span><span>{{ $order->phone }}</span></div>
                </div>
                <div class="card-total">
                    <span>Total</span>
                    <span class="total-amount">PKR {{ number_format($order->total_amount) }}</span>
                </div>
                <div class="card-actions">
                    @if($order->status != 'delivered')
                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-status"><span class="material-symbols-outlined">sync</span> Mark Delivered</button>
                    </form>
                    @else
                    <button class="btn-status delivered-done" disabled><span class="material-symbols-outlined">check_circle</span> Done</button>
                    @endif
                    <form id="delete-form-{{ $order->id }}" action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:none;">
                        @csrf @method('DELETE')
                    </form>
                    <button type="button" class="btn-del" onclick="openModal('{{ $order->id }}')"><span class="material-symbols-outlined">delete</span></button>
                </div>
            </div>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: var(--on-variant);">
                <span class="material-symbols-outlined" style="font-size: 48px; opacity: 0.3; display:block; margin-bottom:1rem;">inbox</span>
                <p>Empty order</p>
            </div>
            @endforelse
        </div>
    </div>

    <script>
        var pendingId = null;

        function openModal(id) {
            pendingId = id;
            document.getElementById('modal-order-id').textContent = '#ORD-' + id;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeModal() {
            pendingId = null;
            document.getElementById('deleteModal').classList.remove('show');
        }

        function submitDeleteForm() {
            if (pendingId) document.getElementById('delete-form-' + pendingId).submit();
        }
    </script>

</body>

</html>