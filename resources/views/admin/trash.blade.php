<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trash – Admin</title>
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
            --primary: #01040a;
            --surface: #f4f5f7;
            --white: #ffffff;
            --outline: #e2e4ee;
            --error: #dc3545;
            --success: #10b981;
            --radius: 0.5rem;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: #191c1d;
            font-size: 0.85rem;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--outline);
            padding: 0 1rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar h1 {
            font-family: 'Manrope';
            font-size: 1.1rem;
            font-weight: 800;
        }

        .wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1rem;
        }

        .stats-bar {
            background: #fff;
            border: 1px solid var(--outline);
            border-radius: var(--radius);
            padding: 12px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            color: #555;
        }

        .btn-theme {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 6px 15px;
            border-radius: var(--radius);
            font-family: 'Manrope';
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            border: none;
            background: #000;
            color: #fff;
        }

        .btn-theme:hover {
            opacity: 0.8;
            transform: translateY(-1px);
        }

        .inventory-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--outline);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 12px 15px;
            text-align: left;
            font-family: 'Manrope';
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #666;
            border-bottom: 2px solid var(--outline);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--outline);
        }

        .product-name {
            font-weight: 700;
            color: var(--primary);
            display: block;
        }

        .product-id {
            font-size: 0.65rem;
            color: #999;
            font-family: monospace;
        }

        .cat-badge {
            padding: 4px 10px;
            border-radius: 20px;
            background: #eff6ff;
            color: #2563eb;
            font-weight: 700;
            font-size: 0.7rem;
        }

        .price-tag {
            font-weight: 800;
            font-family: 'Manrope';
            color: #333;
        }

        .date-text {
            color: #888;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-restore,
        .btn-force {
            height: 36px;
            padding: 0 14px;
            border-radius: 6px;
            font-family: 'Manrope';
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 1px solid;
        }

        .btn-restore {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }

        .btn-restore:hover {
            background: #059669;
            color: white;
        }

        .btn-force {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
            max-width: fit-content;
        }

        .btn-force:hover {
            background: #dc2626;
            color: white;
        }

        @media (max-width: 768px) {
            thead {
                display: none;
            }

            tr {
                display: block;
                border-bottom: 8px solid var(--surface);
                padding: 10px 0;
            }

            td {
                display: block;
                text-align: left !important;
                border: none;
                padding: 8px 15px;
            }

            td::before {
                content: attr(data-label);
                font-weight: 800;
                font-family: 'Manrope';
                font-size: 0.65rem;
                text-transform: uppercase;
                color: #aaa;
                display: block;
                margin-bottom: 4px;
            }

            td:first-child::before {
                display: none;
            }

            .product-img {
                width: 60px;
                height: 60px;
            }

            .action-btns {
                flex-direction: row;
                justify-content: flex-start;
                margin-top: 10px;
                gap: 10px;
            }

            .btn-restore,
            .btn-force {
                flex: 1;
                height: 42px;
                font-size: 0.8rem;
            }

            form {
                flex: 1;
            }
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            max-width: 350px;
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="topbar">
        <a href="/inventory" class="btn-theme">
            <span class="material-symbols-outlined" style="font-size: 18px; color: #fff;">arrow_back</span>
            <span class="label">Back</span>
        </a>
        <div class="topbar-center">
            <h1>Trash</h1>
        </div>
        <div style="font-family:'Manrope';font-weight:700;font-size:0.75rem;color:#888">
            {{ $trashedProducts->count() }} Items
        </div>
    </div>

    <div class="wrapper">
        @if(session('success'))
        <div class="stats-bar" style="background:#d1fae5; color:#065f46; border-color:#a7f3d0">
            <span class="material-symbols-outlined">check_circle</span> {{ session('success') }}
        </div>
        @endif

        <div class="inventory-card">
            <table>
                <thead>
                    <tr>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Deleted Date</th>
                        <th style="text-align:right">Management</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trashedProducts as $item)
                    <tr>
                        <td>
                            <div class="product-cell">
                                <img class="product-img" src="{{ asset('storage/' . $item->product_photo) }}" onerror="this.src='https://via.placeholder.com/60'">
                                <div>
                                    <span class="product-name">{{ $item->product_name }}</span>
                                    <span class="product-id">ID: #{{ $item->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Category"><span class="cat-badge">{{ $item->category }}</span></td>
                        <td data-label="Sale Price"><span class="price-tag">Rs. {{ number_format($item->saleprice, 0) }}</span></td>
                        <td data-label="Deleted On">
                            <div class="date-text">
                                <span class="material-symbols-outlined" style="font-size:14px">calendar_month</span>
                                {{ $item->deleted_at->format('d M, Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="action-btns">
                                <form action="{{ route('inventory.restore', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-restore">
                                        <span class="material-symbols-outlined" style="font-size:18px">settings_backup_restore</span> Restore
                                    </button>
                                </form>
                                <button type="button" class="btn-force" onclick="openForceModal('{{ $item->id }}', '{{ addslashes($item->product_name) }}')">
                                    <span class="material-symbols-outlined" style="font-size:18px">delete_forever</span> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:4rem; color:#999;">Trash Folder is Empty</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="forceModal">
        <div class="modal-box">
            <span class="material-symbols-outlined" style="color:#dc3545; font-size:50px; margin-bottom:10px;">warning</span>
            <h3 style="font-family:'Manrope'; font-weight:800;">Permanently Delete?</h3>
            <p id="force-popup-text" style="color:#666; font-size:0.8rem; margin:10px 0 20px;"></p>
            <form id="force-form" method="POST">
                @csrf
                @method('DELETE')
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeForceModal()" style="flex:1; padding:12px; border:1px solid #ddd; border-radius:8px; background:white; cursor:pointer; font-weight:700;">Cancel</button>
                    <button type="submit" style="flex:1; padding:12px; border:none; border-radius:8px; background:#dc3545; color:white; cursor:pointer; font-weight:700;">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openForceModal(id, name) {
            document.getElementById('force-popup-text').innerText = 'Are you sure you want to delete "' + name + '" forever? You cannot undo this.';
            document.getElementById('force-form').action = '/inventory/' + id + '/force-delete';
            document.getElementById('forceModal').classList.add('show');
        }

        function closeForceModal() {
            document.getElementById('forceModal').classList.remove('show');
        }
        window.onclick = function(e) {
            if (e.target.classList.contains('modal-overlay')) closeForceModal();
        }
    </script>

</body>

</html>