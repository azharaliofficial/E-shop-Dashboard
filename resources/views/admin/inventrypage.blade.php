<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Inventory Management – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #01040a;
            --surface: #f4f5f7;
            --white: #ffffff;
            --outline: #e2e4ee;
            --error: #dc3545;
            --warning: #f59e0b;
            --success: #198754;
            --radius: 0.5rem;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: #191c1d;
            font-size: 0.82rem;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--outline);
            padding: 0 1.5rem;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow);
        }

        .topbar-center h1 {
            font-family: 'Manrope';
            font-size: 1rem;
            font-weight: 800;
        }

        .btn-theme {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 7px 14px;
            border-radius: var(--radius);
            font-family: 'Manrope';
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            border: none;
            background: var(--primary);
            color: #fff;
        }

        .btn-theme:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .btn-theme .material-symbols-outlined {
            font-size: 16px;
        }

        .btn-outline {
            background: #f1f1f1;
            color: var(--primary);
            border: 1px solid var(--outline);
        }

        .wrapper {
            max-width: 1080px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: white;
            padding: 1rem 1.2rem;
            border-radius: var(--radius);
            border: 1px solid var(--outline);
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon .material-symbols-outlined {
            font-size: 20px;
        }

        .stat-icon.orange {
            background: #fff3cd;
            color: var(--warning);
        }

        .stat-icon.blue {
            background: #e8f0fe;
            color: #1a73e8;
        }

        .stat-icon.green {
            background: #d4edda;
            color: var(--success);
        }

        .stat-icon.dark {
            background: #e8e8e8;
            color: var(--primary);
        }

        .stat-label {
            font-size: 0.6rem;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-value {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--primary);
            margin-top: 2px;
        }

        .inventory-card {
            background: var(--white);
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--outline);
            overflow: hidden;
        }

        .filter-bar {
            padding: 1rem 1.2rem;
            display: flex;
            gap: 0.8rem;
            align-items: center;
            background: #fcfcfc;
            border-bottom: 1px solid var(--outline);
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .search-box input {
            width: 100%;
            padding: 0.6rem 0.8rem 0.6rem 2.4rem;
            border: 1px solid var(--outline);
            border-radius: var(--radius);
            outline: none;
            font-size: 0.82rem;
            transition: 0.2s;
            font-family: 'Inter';
        }

        .search-box input:focus {
            border-color: var(--primary);
        }

        .search-box .search-icon {
            position: absolute;
            left: 0.7rem;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 16px;
        }

        .filter-select {
            padding: 0.6rem 0.8rem;
            border-radius: var(--radius);
            border: 1px solid var(--outline);
            font-family: 'Manrope';
            font-weight: 700;
            font-size: 0.75rem;
            outline: none;
            background: white;
            cursor: pointer;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead tr {
            background: #f8f9fa;
        }

        th {
            padding: 11px 14px;
            text-align: left;
            font-family: 'Manrope';
            font-size: 0.62rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #666;
            border-bottom: 2px solid var(--outline);
            white-space: nowrap;
        }

        th:last-child {
            text-align: right;
        }

        tbody tr {
            transition: background 0.15s;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        td {
            padding: 11px 14px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        td:last-child {
            text-align: right;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .product-img {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--outline);
            background: #eee;
            flex-shrink: 0;
        }

        .product-name {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.82rem;
        }

        .product-id {
            font-size: 0.62rem;
            color: #999;
            margin-top: 2px;
            font-family: monospace;
        }

        .price-cost {
            color: #aaa;
            text-decoration: line-through;
            font-size: 0.72rem;
            display: block;
        }

        .price-sale {
            font-weight: 800;
            color: var(--primary);
            font-size: 0.88rem;
            display: block;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.65rem;
            white-space: nowrap;
        }

        .stock-badge .material-symbols-outlined {
            font-size: 12px;
        }

        .low-stock {
            background: #fff3cd;
            color: #856404;
        }

        .good-stock {
            background: #d4edda;
            color: #155724;
        }

        .out-stock {
            background: #f8d7da;
            color: #721c24;
        }

        .cat-badge {
            padding: 3px 10px;
            border-radius: 20px;
            background: #e8f0fe;
            color: #1a73e8;
            font-weight: 700;
            font-size: 0.65rem;
        }

        .qr-thumb {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            border: 1px solid var(--outline);
            object-fit: contain;
            background: white;
            cursor: pointer;
            transition: 0.2s;
        }

        .qr-thumb:hover {
            transform: scale(1.1);
            box-shadow: var(--shadow);
        }

        .qr-placeholder {
            width: 38px;
            height: 38px;
            background: #eee;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--outline);
        }

        .qr-placeholder .material-symbols-outlined {
            font-size: 20px;
            color: #aaa;
        }

        .action-btns {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .btn-icon {
            background: #f5f5f5;
            border: 1px solid var(--outline);
            cursor: pointer;
            color: #555;
            transition: 0.2s;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-icon .material-symbols-outlined {
            font-size: 15px;
        }

        .btn-icon:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .btn-icon.btn-delete:hover {
            background: var(--error);
            border-color: var(--error);
        }

        .pagination {
            padding: 1rem 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fcfcfc;
            border-top: 1px solid var(--outline);
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .pagination-info {
            font-size: 0.72rem;
            font-weight: 600;
            color: #888;
        }

        .page-btns {
            display: flex;
            gap: 5px;
        }

        .page-link {
            padding: 5px 11px;
            border: 1px solid var(--outline);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.75rem;
            background: white;
            transition: 0.2s;
            font-family: 'Manrope';
            text-decoration: none;
            color: black;
        }

        .page-link:hover {
            background: #f0f0f0;
        }

        .page-link.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            max-width: 280px;
            width: 90%;
        }

        .modal-box h3 {
            font-family: 'Manrope';
            font-size: 1rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .modal-box img {
            width: 200px;
            height: 200px;
            border-radius: 8px;
            border: 1px solid var(--outline);
        }

        .modal-close {
            margin-top: 1rem;
            padding: 8px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-family: 'Manrope';
            font-weight: 700;
            cursor: pointer;
            font-size: 0.82rem;
        }

        .modal-download {
            margin-top: 0.5rem;
            padding: 7px 20px;
            background: white;
            color: var(--primary);
            border: 1px solid var(--outline);
            border-radius: var(--radius);
            font-family: 'Manrope';
            font-weight: 700;
            cursor: pointer;
            font-size: 0.82rem;
            text-decoration: none;
            display: inline-block;
        }

        .custom-close-btn {
            color: #ff4d4d !important;
            font-size: 30px !important;
            top: 0px;
            right: 5px !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .custom-close-btn:hover {
            color: #ff0000 !important;
        }

        @media (max-width: 768px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .btn-theme span:not(.material-symbols-outlined) {
                display: none;
            }

            .topbar {
                padding: 0 1rem;
            }
        }

        @media (max-width: 480px) {
            .stats-row {
                grid-template-columns: 1fr 1fr;
                gap: 0.6rem;
            }

            .stat-value {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <button class="btn-theme" onclick="window.location.href='/admin'">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Back</span>
        </button>
        <div class="topbar-center">
            <h1>Inventory System</h1>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('inventory.trash') }}" class="btn-theme btn-outline">
                <span class="material-symbols-outlined">delete_sweep</span>
                <span>Trash</span>
            </a>
            <button class="btn-theme" onclick="window.location.href='/addproduct'">
                <span class="material-symbols-outlined">add</span>
                <span>Add Product</span>
            </button>
        </div>
    </div>

    <div class="wrapper">

        <div class="stats-row">
            <div class="stat-card" style="border-left: 3px solid var(--warning);">
                <div class="stat-icon orange">
                    <span class="material-symbols-outlined">notification_important</span>
                </div>
                <div>
                    <p class="stat-label">Low Stock</p>
                    <p class="stat-value">{{ $lowstock }}</p>
                </div>
            </div>
            <div class="stat-card" style="border-left: 3px solid #1a73e8;">
                <div class="stat-icon blue">
                    <span class="material-symbols-outlined">inventory_2</span>
                </div>
                <div>
                    <p class="stat-label">Total Products</p>
                    <p class="stat-value">{{ $totalproducts}}</p>
                </div>
            </div>
            <div class="stat-card" style="border-left: 3px solid var(--success);">
                <div class="stat-icon green">
                    <span class="material-symbols-outlined">trending_up</span>
                </div>
                <div>
                    <p class="stat-label">In Stock</p>
                    <p class="stat-value">{{ $instock }}</p>
                </div>
            </div>
            <div class="stat-card" style="border-left: 3px solid #aaa;">
                <div class="stat-icon dark">
                    <span class="material-symbols-outlined">category</span>
                </div>
                <div>
                    <p class="stat-label">Categories</p>
                    <p class="stat-value">{{ $categories}}</p>
                </div>
            </div>
        </div>

        <div class="inventory-card">

            <form action="/inventory/search" method="GET">
                <div class="filter-bar">
                    <div class="search-box">
                        <span class="material-symbols-outlined search-icon">search</span>
                        <input type="text"
                            id="searchInput"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search by name or category..." />
                    </div>

                    <select name="category" id="categorySelect" class="filter-select">
                        <option value="">All Categories</option>
                        <option value="Men" {{ request('category') == 'Men' ? 'selected' : '' }}>Men</option>
                        <option value="Women" {{ request('category') == 'Women' ? 'selected' : '' }}>Women</option>
                        <option value="Kids" {{ request('category') == 'Kids' ? 'selected' : '' }}>Kids</option>
                        <option value="Shoes" {{ request('category') == 'Shoes' ? 'selected' : '' }}>Shoes</option>
                        <option value="Accessories" {{ request('category') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                        <option value="Sale" {{ request('category') == 'Sale' ? 'selected' : '' }}>Sale</option>
                    </select>

                    <select name="stock" id="stockSelect" class="filter-select">
                        <option value="">All Stock</option>
                        <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Low Stock</option>
                        <option value="in" {{ request('stock') == 'in' ? 'selected' : '' }}>In Stock</option>
                        <option value="out" {{ request('stock') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                </div>
            </form>


            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>QR</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Cost / Sale Price</th>
                            <th>Stock</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product as $item)
                        <tr>
                            <td>
                                @if($item->qr_code)
                                <img
                                    class="qr-thumb"
                                    src="{{ asset('storage/' . $item->qr_code) }}"
                                    alt="QR"
                                    onclick="openQR(this.src, '{{$item->product_name}}')" />
                                @else
                                <div class="qr-placeholder"><span class="material-symbols-outlined">qr_code_2</span></div>
                                @endif
                            </td>

                            <td>
                                <div class="product-cell">
                                    <img class="product-img" src="{{ asset('storage/' . $item->product_photo) }}" alt="{{ $item->product_name }}" />
                                    <div>
                                        <p class="product-name">{{ $item->product_name }}</p>
                                        <p class="product-id">ID #{{ $item->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="cat-badge">{{ $item->category }}</span>
                            </td>

                            <td>
                                <span class="price-cost">${{ number_format($item->costprice, 2) }}</span>
                                <span class="price-sale">${{ number_format($item->saleprice, 2) }}</span>
                            </td>

                            <td>
                                @if($item->stock_qty == 0)
                                <span class="stock-badge out-stock"><span class="material-symbols-outlined">block</span> Out of Stock</span>
                                @elseif($item->stock_qty <= 5)
                                    <span class="stock-badge low-stock">
                                    {{ $item->stock_qty }} low stock
                                    </span>
                                    @else
                                    <span class="stock-badge good-stock"><span class="material-symbols-outlined">check_circle</span> {{ $item->stock_qty }} In Stock</span>
                                    @endif
                            </td>

                            <td>
                                <div class="action-btns">
                                    <a href="/inventory/{{ $item->id }}/edit" class="btn-icon" title="Edit" style="text-decoration: none; display: inline-flex;">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <button
                                        class="btn-icon btn-delete"
                                        title="Delete"
                                        onclick="openDeleteModal('{{$item->id}}', '{{ $item->product_name }}')">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <p class="pagination-info">
                    {{ $product->firstItem() }} – {{ $product->lastItem() }} of {{ $product->total() }} products
                </p>

                <div class="page-btns">
                    @if($product->onFirstPage())
                    <button class="page-link disabled">Previous</button>
                    @else
                    <a href="{{ $product->previousPageUrl() }}" class="page-link">
                        Previous
                    </a>
                    @endif

                    @if($product->lastPage() <= 5)
                        @for($i=1; $i <=$product->lastPage(); $i++)
                        @if($i == $product->currentPage())
                        <button class="page-link active">{{ $i }}</button>
                        @else
                        <a href="{{ $product->url($i) }}" class="page-link">{{ $i }}</a>
                        @endif
                        @endfor
                        @else
                        <a href="{{ $product->url(1) }}" class="page-link {{ $product->currentPage() == 1 ? 'active' : '' }}">1</a>
                        @if($product->currentPage() > 3)
                        <span class="page-link disabled">...</span>
                        @endif

                        @php
                        $start = max(2, $product->currentPage() - 1);
                        $end = min($product->lastPage() - 1, $product->currentPage() + 1);
                        @endphp

                        @for($i = $start; $i <= $end; $i++)
                            <a href="{{ $product->url($i) }}" class="page-link {{ $product->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
                            @endfor

                            @if($product->currentPage() < $product->lastPage() - 2)
                                <span class="page-link disabled">...</span>
                                @endif

                                <a href="{{ $product->url($product->lastPage()) }}"
                                    class="page-link {{ $product->currentPage() == $product->lastPage() ? 'active' : '' }}">
                                    {{ $product->lastPage() }}
                                </a>
                                @endif

                                @if($product->hasMorePages())
                                <a href="{{ $product->nextPageUrl() }}" class="page-link">Next</a>
                                @else
                                <button class="page-link disabled">Next</button>
                                @endif
                </div>
            </div>
        </div>
    </div>

    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <span class="material-symbols-outlined" style="font-size: 48px; color: #c00707; background: #fee2e2; padding: 12px; border-radius: 50%; margin-bottom: 1rem;">delete</span>

            <h3 id="delete-popup-title" style="margin-bottom: 5px;">Trash</h3>
            <p id="delete-popup-text" style="font-size: 0.85rem; color: #666; margin-bottom: 1.5rem; line-height: 1.4;"></p>

            <form id="delete-form" method="POST">
                @csrf
                @method('DELETE')
                <div style="display: flex; gap: 10px; justify-content: center;">
                    <button type="button" onclick="closeDeleteModal()" style="background: #eee; color: #333; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 500;">Cancel</button>
                    <button type="submit" style="background: #cf0404; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600;">Trash</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function openQR(src, name) {
            Swal.fire({
                title: '',
                html: `
        <div style="text-align: center; padding: 0px;">
            <p style="font-weight: 700; margin-bottom: 10px; font-size: 18px; color: #333;">${name}</p>
            <div style="display: flex; justify-content: center;">
                <img src="${src}" style="width: 180px; height: 180px; border: 1px solid #eee; padding: 5px; background: #fff; display: block;">
            </div>
            <br>
            <a href="${src}" download="${name}_QR.png" class="btn-theme" style="display: inline-flex; align-items: center; text-decoration: none; justify-content: center; padding: 8px 20px; background: #000; color: #fff; border-radius: 5px;">
                <span class="material-symbols-outlined" style="font-size:18px; margin-right:8px;">download</span> Download
            </a>
        </div>
    `,
                showConfirmButton: false,
                showCloseButton: true,
                width: '280px',
                padding: '10px',
                customClass: {
                    closeButton: 'custom-close-btn'
                }
            });

        }


        function openDeleteModal(id, name) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('delete-form');
            const text = document.getElementById('delete-popup-text');

            form.action = `/inventory/${id}/soft-delete`;

            text.innerText = `The product "${name}" move in trash there you restore and delete permanent .`;

            modal.style.display = "flex";
            setTimeout(() => modal.classList.add('show'), 10);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('show');
            setTimeout(() => modal.style.display = "none", 300);
        }

        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                closeDeleteModal();
            }
        }
    </script>
    <script>
        function applyFilters() {
            const search = document.getElementById('searchInput').value;
            const category = document.getElementById('categorySelect').value;
            const stock = document.getElementById('stockSelect').value;

            const url = new URL('/inventory/search', window.location.origin);

            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }

            if (category) {
                url.searchParams.set('category', category);
            } else {
                url.searchParams.delete('category');
            }

            if (stock) {
                url.searchParams.set('stock', stock);
            } else {
                url.searchParams.delete('stock');
            }

            window.location.href = url.toString();
        }

        let timer;
        document.getElementById('searchInput').addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(applyFilters, 300);
        });

        document.getElementById('categorySelect').addEventListener('change', applyFilters);
        document.getElementById('stockSelect').addEventListener('change', applyFilters);
    </script>

</body>

</html>