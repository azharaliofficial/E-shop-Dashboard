<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1a202c;
            line-height: 1.6
        }

        .page {
            max-width: 960px;
            margin: 0 auto;
            padding: 0rem 1.25rem 2rem 1.25rem
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0041c8;
            margin-bottom: 4px;
            letter-spacing: -1px
        }

        /* Section Header */
        .sec {
            margin-bottom: 3rem
        }

        .sec-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.25rem
        }

        .sec-header h2 {
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
            color: #1a202c
        }

        .sec-line {
            flex: 1;
            height: 1px;
            background: #e2e8f0
        }

        .sec-tag {
            font-size: 11px;
            color: #a0aec0;
            white-space: nowrap;
            text-transform: uppercase
        }

        /* ── FOOTWEAR ── */
        .shoes-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem
        }

        .shoe-card {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s
        }

        .shoe-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e0
        }

        .shoe-img {
            aspect-ratio: 1/1;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 0.75rem;
            overflow: hidden
        }

        .shoe-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.4s ease
        }

        .shoe-card:hover .shoe-img img {
            transform: scale(1.07)
        }

        .shoe-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 2px;
            color: #1a202c
        }

        .shoe-desc {
            font-size: 11px;
            color: #718096;
            margin-bottom: 0.75rem;
            flex: 1;
            line-height: 1.4
        }

        .shoe-footer {
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .shoe-price {
            font-size: 15px;
            font-weight: 800;
            color: #0041c8
        }

        .btn-buy {
            border: 1px solid #0041c8;
            background: transparent;
            color: #0041c8;
            padding: 5px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s
        }

        .btn-buy:hover {
            background: #0041c8;
            color: white
        }

        /* ── APPAREL ── */
        .apparel-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem
        }

        .apparel-hero {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06)
        }

        .hero-img {
            height: 220px;
            background: #f8fafc;
            overflow: hidden
        }

        .hero-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.4s
        }

        .apparel-hero:hover .hero-img img {
            transform: scale(1.05)
        }

        .hero-body {
            padding: 1rem;
            flex: 1;
            display: flex;
            flex-direction: column
        }

        .hero-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px
        }

        .hero-desc {
            font-size: 12px;
            color: #718096;
            flex: 1;
            line-height: 1.5;
            margin-bottom: 1rem
        }

        .hero-foot {
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .hero-price {
            font-size: 20px;
            font-weight: 800;
            color: #0041c8
        }

        .btn-solid {
            background: #0041c8;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s
        }

        .btn-solid:hover {
            background: #0032a0;
            transform: translateY(-1px)
        }

        .apparel-sides {
            display: flex;
            flex-direction: column;
            gap: 0.75rem
        }

        .side-card {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
            padding: 0.75rem;
            display: flex;
            gap: 12px;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s
        }

        .side-card:hover {
            border-color: #cbd5e0;
            transform: translateX(3px)
        }

        .side-img {
            width: 72px;
            height: 72px;
            background: #f8fafc;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0
        }

        .side-img img {
            width: 100%;
            height: 100%;
            object-fit: contain
        }

        .side-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 2px
        }

        .side-desc {
            font-size: 11px;
            color: #718096;
            margin-bottom: 6px;
            line-height: 1.3
        }

        .side-price {
            font-size: 14px;
            font-weight: 800;
            color: #0041c8
        }

        /* ── JEWELRY ── */
        .jewelry-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem
        }

        .jewelry-card {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s
        }

        .jewelry-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e0
        }

        .j-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #f8fafc;
            overflow: hidden;
            margin-bottom: 0.75rem
        }

        .j-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.4s
        }

        .jewelry-card:hover .j-img img {
            transform: scale(1.08)
        }

        .j-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 2px
        }

        .j-desc {
            font-size: 11px;
            color: #718096;
            margin-bottom: 0.75rem;
            flex: 1;
            line-height: 1.4
        }

        .j-price {
            font-size: 15px;
            font-weight: 800;
            color: #0041c8;
            margin-bottom: 0.5rem
        }

        @media(max-width:768px) {
            .shoes-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .apparel-layout {
                grid-template-columns: 1fr
            }

            .jewelry-grid {
                grid-template-columns: repeat(2, 1fr)
            }
        }
    </style>
</head>

<body>
    <x-nav-bar />
    <div class="page">
        <h1 class="page-title">Collection</h1>
        <section class="sec">
            <div class="sec-header">
                <h2>Footwear</h2>
                <div class="sec-line"></div><span class="sec-tag">Section 01</span>
            </div>
            <div class="shoes-grid">
                @foreach($shoes as $shoe)
                <div class="shoe-card">
                    <div class="shoe-img"><img src="{{asset('storage/'.$shoe->product_photo)}}" alt="{{$shoe->product_name}}"></div>
                    <div class="shoe-name">{{$shoe->product_name}}</div>
                    <div class="shoe-desc">{{$shoe->description}}</div>
                    <div class="shoe-footer">
                        <span class="shoe-price">{{$shoe->saleprice}}</span>
                        <a href="/order/{{ $shoe->id }}/page">
                            <button class="btn-buy">Buy</button>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <section class="sec">
            <div class="sec-header">
                <h2>Apparel</h2>
                <div class="sec-line"></div><span class="sec-tag">Section 02</span>
            </div>
            @foreach($clothes as $cloth)
            <div class="apparel-layout" style="margin-bottom:1rem">
                <div class="apparel-hero">
                    <div class="hero-img"><img src="{{asset('storage/'.$cloth->product_photo)}}" alt="{{$cloth->product_name}}"></div>
                    <div class="hero-body">
                        <div class="hero-name">{{$cloth->product_name}}</div>
                        <div class="hero-desc">{{$cloth->description}}</div>
                        <div class="hero-foot">
                            <span class="hero-price">{{$cloth->saleprice}}</span>
                            <a href="/order/{{ $cloth->id }}/page">
                                <button class="btn-solid">Buy Now</button>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="apparel-sides">
                    <div class="side-card">
                        <div class="side-img"><img src="{{asset('storage/'.$cloth->product_photo)}}" alt=""></div>
                        <div>
                            <div class="side-name">{{$cloth->product_name}}</div>
                            <div class="side-desc">{{$cloth->description}}</div>
                            <div class="side-price">{{$cloth->saleprice}}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </section>

        <section class="sec">
            <div class="sec-header">
                <h2>Jewelry</h2>
                <div class="sec-line"></div><span class="sec-tag">Section 03</span>
            </div>
            <div class="jewelry-grid">
                @foreach($jewellery as $jewe)
                <div class="jewelry-card">
                    <div class="j-img"><img src="{{asset('storage/'.$jewe->product_photo)}}" alt="{{$jewe->product_name}}"></div>
                    <div class="j-name">{{$jewe->product_name}}</div>
                    <div class="j-desc">{{$jewe->description}}</div>
                    <div class="j-price">{{$jewe->saleprice}}</div>
                    <a href="/order/{{ $jewe->id }}/page">
                        <button class="btn-buy">Buy Now</button>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
    </div>
    <x-footer />
</body>

</html>