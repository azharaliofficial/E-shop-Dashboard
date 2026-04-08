<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Place Order</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        :root {
            --blue: #0041c8;
            --blue-dark: #0030a0;
            --blue-light: #e8effe;
            --ink: #0d0d0d;
            --ink-soft: #4a4a4a;
            --ink-mute: #9a9a9a;
            --surface: #f4f6fb;
            --white: #ffffff;
            --border: #e2e8f0;
            --green: #00875a;
            --radius: 14px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
            min-height: 100vh;
        }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            position: relative;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-soft);
            text-decoration: none;
            transition: color .2s;
            z-index: 1;
        }

        .back-btn:hover {
            color: var(--blue)
        }

        .topbar-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1rem;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .wrapper {
            max-width: 820px;
            margin: 1.75rem auto;
            padding: 0 1rem;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 1.25rem;
            align-items: start;
        }

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        }

        .product-img-wrap {
            width: 100%;
            height: 220px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
            transition: transform .4s ease;
        }

        .card:hover .product-img-wrap img {
            transform: scale(1.06)
        }

        .product-details {
            padding: .9rem 1rem
        }

        .product-badge {
            display: inline-block;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--blue);
            background: var(--blue-light);
            padding: 2px 8px;
            border-radius: 20px;
            margin-bottom: 6px;
        }

        .product-name {
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
            line-height: 1.25;
            margin-bottom: 5px;
        }

        .product-desc {
            font-size: 11px;
            color: var(--ink-mute);
            line-height: 1.6;
            margin-bottom: .85rem;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: .7rem;
            border-top: 1px dashed var(--border);
        }

        .price-lbl {
            font-size: 10px;
            color: var(--ink-mute);
            font-weight: 500
        }

        .price-val {
            font-family: 'DM Serif Display', serif;
            font-size: 1.4rem;
            color: var(--blue);
        }

        .card-head {
            padding: .85rem 1.1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-head-icon {
            width: 26px;
            height: 26px;
            background: var(--blue-light);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-head-icon svg {
            width: 12px;
            height: 12px;
            stroke: var(--blue);
            fill: none
        }

        .card-head h2 {
            font-size: 12px;
            font-weight: 700
        }

        .card-body {
            padding: 1.1rem
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .65rem;
        }

        .fg {
            display: flex;
            flex-direction: column;
            gap: 4px
        }

        .fg.full {
            grid-column: 1 / -1
        }

        label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--ink-soft);
        }

        input,
        select,
        textarea {
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            color: var(--ink);
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 7px 10px;
            outline: none;
            transition: border-color .2s, background .2s;
            width: 100%;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--blue);
            background: var(--white);
        }

        textarea {
            resize: vertical;
            min-height: 58px
        }

        .cod-display {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            border: 1.5px solid #86efac;
            border-radius: 8px;
            padding: 8px 11px;
        }

        .cod-display svg {
            stroke: var(--green);
            fill: none;
            flex-shrink: 0;
            width: 16px;
            height: 16px
        }

        .cod-display-text strong {
            display: block;
            font-size: 11.5px;
            color: #14532d;
            margin-bottom: 1px
        }

        .submit-btn {
            width: 100%;
            padding: 10px;
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: .85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            box-shadow: 0 4px 14px rgba(0, 65, 200, .22);
            transition: all .2s;
        }

        .submit-btn:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
        }

        .submit-btn svg {
            width: 14px;
            height: 14px;
            stroke: white;
            fill: none
        }

        @media (max-width: 768px) {
            .wrapper {
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px !important;
                margin: 0 auto !important;
                grid-template-columns: 1fr !important;
            }

            .card {
                width: 100% !important;
                margin-bottom: 15px;
                position: static !important;
                border-radius: 10px;
            }

            .topbar-title {
                position: static;
                transform: none;
                margin: 0 auto;
            }

            .product-img-wrap {
                height: 200px;
            }
        }

        @media (max-width: 480px) {
            .wrapper {
                padding: 0 8px !important;
            }

            .card-body {
                padding: 1rem !important;
            }

            .form-grid {
                grid-template-columns: 1fr !important;
                gap: 0.85rem;
            }

            input,
            select,
            textarea {
                font-size: 16px !important;
                padding: 10px 12px;
            }

            .submit-btn {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <a href="/product" class="back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                <path d="M19 12H5M12 5l-7 7 7 7" />
            </svg>
            Back
        </a>
        <span class="topbar-title">Complete Your Order</span>
    </div>

    <div class="wrapper">

        <div class="card">
            <div class="product-img-wrap">
                <img src="{{ asset('storage/' . $product->product_photo) }}" alt="{{ $product->product_name }}">
            </div>
            <div class="product-details">
                <span class="product-badge">{{ $product->category ?? 'Product' }}</span>
                <div class="product-name">{{ $product->product_name }}</div>
                <div class="product-desc">{{ $product->description }}</div>
                <div class="price-row">
                    <span class="price-lbl">Sale Price</span>
                    <span class="price-val" id="display_price">{{ $product->saleprice }}</span>
                </div>
            </div>
        </div>

        <div class="card" style="position:sticky;top:1rem">
            <div class="card-head">
                <div class="card-head-icon">
                    <svg viewBox="0 0 24 24" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>
                <h2>Customer Details</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="total_amount" id="hidden_total" value="{{ $product->saleprice }}">
                    <input type="hidden" name="payment_method" value="cod">

                    <div class="form-grid">
                        <div class="fg">
                            <label>Full Name</label>
                            <input type="text" name="customer_name" placeholder="abc" required value="{{ old('customer_name') }}">
                        </div>
                        <div class="fg">
                            <label>Phone</label>
                            <input type="tel" name="phone" placeholder="03xx-xxxxxxx" required value="{{ old('phone') }}">
                        </div>

                        <div class="fg">
                            <label>Quantity
                                <span style="font-size: 10px; font-weight: 700; background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; border: 1px solid #fcd34d; margin-left: 5px;">
                                    {{ $product->stock_qty }} In Stock
                                </span>
                            </label>
                            <input type="number" name="product_qty" id="product_qty" min="1" max="{{ $product->stock_qty }}" value="1" required
                                oninput="updateTotal(this.value, '{{ $product->saleprice }}')">
                        </div>

                        <div class="fg full">
                            <label>Address</label>
                            <input type="text" name="address" placeholder="House No, Street, Area" required value="{{ old('address') }}">
                        </div>
                        <div class="fg">
                            <label>City</label>
                            <input type="text" name="city" placeholder="Gilgit Baltistan" required value="{{ old('city') }}">
                        </div>
                        <div class="fg">
                            <label>Province</label>
                            <select name="province" required>
                                <option value="" disabled selected>Select</option>
                                <option {{ old('province')=='Sindh'?'selected':'' }}>Sindh</option>
                                <option {{ old('province')=='Punjab'?'selected':'' }}>Punjab</option>
                                <option {{ old('province')=='KPK'?'selected':'' }}>KPK</option>
                                <option {{ old('province')=='Balochistan'?'selected':'' }}>Balochistan</option>
                                <option {{ old('province')=='Gilgit-Baltistan'?'selected':'' }}>Gilgit-Baltistan</option>
                                <option {{ old('province')=='AJK'?'selected':'' }}>AJK</option>
                            </select>
                        </div>
                        <div class="fg full">
                            <label>Note <span style="font-weight:400;text-transform:none;font-size:10px">(optional)</span></label>
                            <textarea name="note" placeholder="Write about our product and service">{{ old('note') }}</textarea>
                        </div>
                        <div class="fg full">
                            <label>Payment</label>
                            <div class="cod-display">
                                <svg viewBox="0 0 24 24" stroke-width="2">
                                    <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                </svg>
                                <div class="cod-display-text">
                                    <strong>Cash on Delivery (COD)</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">
                        <svg viewBox="0 0 24 24" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>

    <x-footer />

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Order Placed!',
            html: `
            <div style="font-size:14px; color:#374151;">
                <b>{{session('order_name')}}</b>, your order has been received.<br>
                <span style="font-size:12px; color:#6b7280">
                    Our team will contact you soon. Payment: <b>COD</b>
                </span>
            </div>
        `,
            timer: 4000,
            showConfirmButton: false,
            toast: true,
            position: 'center',
            timerProgressBar: true,
            background: '#ffffff',
            iconColor: '#00875a',
            width: '350px'
        });
    </script>
    @endif

    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Please fill all fields!',
            html: `
            <ul style="text-align:left; font-size:12px; color:#991b1b; list-style:none; padding:0;">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        `,
            timer: 4000,
            showConfirmButton: false,
            toast: true,
            position: 'center',
            timerProgressBar: true,
            background: '#ffffff',
            iconColor: '#d33',
            width: '350px'
        });
    </script>
    @endif
    <script>
        function updateTotal(qty, price) {
            let maxStock = parseInt(document.getElementById('product_qty').getAttribute('max'));

            if (qty < 1) qty = 1;
            if (qty > maxStock) {
                qty = maxStock;
                document.getElementById('product_qty').value = maxStock;
            }

            let total = qty * price;
            document.getElementById('display_price').innerText = total;
            document.getElementById('hidden_total').value = total;
        }
    </script>
</body>

</html>