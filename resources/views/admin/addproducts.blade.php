<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Products – Admin</title>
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
            --primary-dark: #070708;
            --surface: #f4f5f7;
            --white: #ffffff;
            --on-surface: #191c1d;
            --on-variant: #434656;
            --outline: #c3c5d9;
            --error: #dc3545;
            --radius: 0.5rem;
            --radius-lg: 0.75rem;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--on-surface);
            min-height: 100vh;
            font-size: 0.82rem;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--outline);
            padding: 0 1.5rem;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow);
        }

        .btn-theme {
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

        .btn-theme:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .topbar-center h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--primary);
        }

        .topbar-center span {
            font-size: 0.7rem;
            color: var(--on-variant);
        }

        .material-symbols-outlined {
            font-size: 16px;
        }

        .wrapper {
            max-width: 780px;
            margin: 0 auto;
            padding: 1.2rem 1rem;
        }

        .form-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--outline);
        }

        .form-card h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 0.95rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.7rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group.half {
            grid-column: span 2;
        }

        label {
            font-family: 'Manrope', sans-serif;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--on-variant);
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            border: 1px solid var(--outline);
            border-radius: var(--radius);
            padding: 0.5rem 0.75rem;
            font-size: 0.82rem;
            background: #fcfcfc;
            outline: none;
            transition: border 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
        }

        textarea {
            resize: none;
            height: 65px;
        }

        .drop-zone {
            display: block;
            max-width: fit-content;
            border: 2px dashed var(--outline);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            background: #fcfcfc;
            cursor: pointer;
            transition: 0.2s;
        }

        .drop-zone:hover {
            border-color: var(--primary);
            background: #f0f4ff;
        }

        .drop-zone .material-symbols-outlined {
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 6px;
            display: block;
        }

        .drop-zone p {
            font-size: 0.75rem;
            color: var(--on-variant);
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: var(--radius);
            font-family: 'Manrope', sans-serif;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.8rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: 0.2s;
        }

        .btn-add:hover {
            opacity: 0.9;
        }

        input.is-invalid {
            border-color: #dc3545;
        }

        .error-msg {
            color: #dc3545;
            font-size: 0.7rem;
            margin-top: 3px;
            font-weight: 500;
        }


        @media (max-width: 992px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 0 0.8rem;
            }

            .topbar-center h1 {
                font-size: 0.9rem;
            }

            .topbar-center span {
                display: none;
            }

            .btn-theme span {
                display: none;
            }

            .btn-theme {
                padding: 8px 10px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.half,
            .form-group.full {
                grid-column: span 1;
            }

            .wrapper {
                padding: 0.8rem;
            }

            .form-card {
                padding: 1rem;
            }
        }

        @media (max-width: 900px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 0 15px;
                height: 56px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .topbar-center {
                order: 2;
                flex: 1;
                text-align: center;
            }

            .topbar-center h1 {
                font-size: 1rem;
                margin: 0;
            }

            .topbar-center span {
                display: none;
            }

            .btn-theme {
                width: 40px;
                height: 40px;
                padding: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 8px;
                flex-shrink: 0;
                background: #01040a;
                color: #ffffff !important;
            }

            .btn-theme span:not(.material-symbols-outlined) {
                display: none;
            }

            .btn-theme .material-symbols-outlined {
                font-size: 20px !important;
                color: #ffffff !important;
                display: block;
            }

            .topbar button:first-of-type {
                order: 1;
            }

            .topbar button:last-of-type {
                order: 3;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .form-group.half,
            .form-group.full {
                grid-column: span 1;
            }

            .wrapper {
                padding: 10px;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }

        }
    </style>
</head>

<body>

    <div class="topbar">
        <button class="btn-theme" onclick="window.location.href = '/admin'">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Back</span>
        </button>
        <div class="topbar-center" style="text-align:center;">
            <h1>Products</h1>
            <span>Manage Your Inventory</span>
        </div>
        <button class="btn-theme" onclick="window.location.href='/inventory'">
            <span class="material-symbols-outlined" onclick="window.location.href='/inventory'">inventory_2</span>
            <span>View Inventory</span>
        </button>
    </div>

    <div class="wrapper">
        <div class="form-card">
            <h2>➕ Add New Product</h2>
            <!-- @if($errors->any())
            @foreach($errors->all() as $error)
            <p>{{$error}}</p>
            @endforeach
            @endif -->
            <!-- {{session('success')}} -->
            <form action="/addproduct" method="POST" enctype="multipart/form-data" class="form-grid">
                @csrf
                <div class="form-group half">
                    <label>Product Name</label>
                    <input type="text" name="product_name" value="{{old('product_name')}}" class="@error('fullname') is-invalid @enderror" placeholder="e.g. Vanguard Trainer" />
                    @error('product_name') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" value="{{old('category')}}" class="@error('category') is-invalid @enderror">
                        <option value="">Select Category</option>
                        <option value="shoes">Shoes</option>
                        <option value="clothes">Clothes</option>
                        <option value="jewellery">Jewellery</option>
                    </select>
                    @error('category') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Cost Price ($)</label>
                    <input type="number" name="costprice" placeholder="0.00" value="{{old('costprice')}}" class="@error('costprice') is-invalid @enderror" />
                    @error('costprice') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Sale Price ($)</label>
                    <input type="number" name="saleprice" placeholder="0.00" value="{{old('saleprice')}}" class="@error('saleprice') is-invalid @enderror" />
                    @error('saleprice') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Stock Qty</label>
                    <input type="number" name="stock_qty" placeholder="0" value="{{old('stock_qty')}}" class="@error('stock_qty') is-invalid @enderror" />
                    @error('stock_qty') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label>Product Photo</label>
                    <label for="product_image" class="drop-zone">
                        <span class="material-symbols-outlined">cloud_upload</span>
                        <p id="file-name"> click here to upload image</p>
                        <input type="file" id="product_image" name="product_photo" style="display: none;" class="@error('product_photo') is-invalid @enderror" onchange="showFileName(this)">
                        @error('product_photo') <div class="error-msg">{{ $message }}</div> @enderror
                    </label>
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" placeholder="Write product description..." class="@error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn-add">
                    <span class="material-symbols-outlined">add_circle</span> Add Product
                </button>
            </form>
        </div>
    </div>
    @if(session('success'))
    <script>
        Swal.fire({
            title: 'SUCCESS',
            width: '260px',
            padding: '4px 8px 8px 8px',
            background: '#ffffff',

            icon: 'success',
            iconColor: '#01040a',

            showConfirmButton: false,
            showCloseButton: true,
            closeButtonHtml: '&times;',

            customClass: {
                title: 'swal-title-final',
                popup: 'swal-popup-final',
                closeButton: 'swal-close-red'
            },

            html: `
            <div style="font-family: 'Inter', sans-serif; text-align: center; margin-top: -10px;">
                
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . session('qr')) }}" 
                         style="width: 90px; height: 90px; border: 1px solid #eee; background: #fafafa;">
                </div>
                
                <p style="font-size: 0.75rem; color: #191c1d; font-weight: 700; margin-bottom: 10px; text-transform: uppercase;">
                    {{ session('success') }}
                </p>

                <a href="{{ asset('storage/' . session('qr')) }}" download 
                   style="text-decoration: none; background: #01040a; color: #fff; padding: 6px 12px; border-radius: 2px; font-size: 0.6rem; font-weight: 600; display: inline-block;">
                   DOWNLOAD QR
                </a>
                <div style="margin-bottom: 10px;"></div>
            </div>
        `
        });
    </script>

    <style>
        .swal-title-final {
            font-family: 'Manrope', sans-serif !important;
            font-weight: 800 !important;
            font-size: 0.9rem !important;
            color: #01040a !important;
            padding-top: 1.5rem !important;
        }

        .swal-popup-final {
            border: none !important;
            border-radius: 0px !important;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2) !important;
        }

        .swal-close-red {
            color: #dc3545 !important;
            font-size: 24px !important;
            outline: none !important;
            box-shadow: none !important;
            transition: 0.2s;
        }

        .swal-close-red:hover {
            color: #a71d2a !important;
            transform: scale(1.1);
        }
    </style>
    @endif
    <script>
        function showFileName(input) {
            var fileName = input.files[0].name;
            var display = document.getElementById('file-name');

            if (fileName) {
                display.textContent = "Selected: " + fileName;
                display.style.color = "#01040a";
                display.style.fontWeight = "600";
            }
        }
    </script>
</body>

</html>