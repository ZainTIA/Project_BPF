<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} - Saints Lastsons</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #222;
        }

        nav {
            background: #111;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        nav h2 {
            letter-spacing: 2px;
            font-size: 22px;
        }

        .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: .3s;
        }

        .cart-link:hover {
            color: #c5b79e;
        }

        .cart-count {
            background: #747b58;
            color: white;
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            border-radius: 50px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 11px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            background: white;
            padding: 35px;
            border-radius: 5px;
        }

        .product-image {
            width: 100%;
            height: 480px;
            background: #eee;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .placeholder {
            color: #888;
            letter-spacing: 3px;
            font-size: 13px;
        }

        .product-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .category {
            color: #747b58;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .product-info h1 {
            font-size: 32px;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .price {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .description {
            color: #666;
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .details {
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
            margin-bottom: 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            font-size: 14px;
        }

        .detail-row span:first-child {
            color: #888;
        }

        .detail-row span:last-child {
            font-weight: bold;
            text-align: right;
        }

        .stock {
            color: #287a42;
        }

        .stock.empty {
            color: #b52c2c;
        }

        .button {
            display: block;
            width: 100%;
            padding: 17px;
            background: #111;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-top: 10px;
            border: none;
            cursor: pointer;
            transition: .3s;
            border-radius: 3px;
        }

        .button:hover {
            background: #747b58;
        }

        .cart-button {
            background: #747b58;
        }

        .cart-button:hover {
            background: #555b40;
        }

        .button:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.5;
        }

        .success {
            background: #d9f0dc;
            color: #205c2a;
        }

        .error {
            background: #f8dddd;
            color: #922b21;
        }

        footer {
            background: #111;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 70px;
        }

        footer p {
            color: #aaa;
            font-size: 12px;
            margin-top: 10px;
            letter-spacing: 1px;
        }

        @media(max-width: 768px) {
            nav {
                padding: 20px;
            }

            nav h2 {
                font-size: 18px;
            }

            .cart-link {
                font-size: 11px;
            }

            .container {
                margin: 30px auto;
            }

            .product-detail {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 20px;
            }

            .product-image {
                height: 350px;
            }

            .product-info h1 {
                font-size: 25px;
            }

            .price {
                font-size: 22px;
            }
        }

        @media(max-width: 380px) {
            nav h2 {
                font-size: 15px;
            }

            .cart-link {
                font-size: 10px;
                gap: 5px;
            }
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav>

        <h2>SAINTS LASTSONS.</h2>

        <a href="{{ route('shop.cart') }}" class="cart-link">
            🛒 KERANJANG

            <span class="cart-count">
                {{ $cartCount ?? 0 }}
            </span>
        </a>

    </nav>

    <div class="container">

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="product-detail">

            <!-- PRODUCT IMAGE -->

            <div class="product-image">

                @if($product->primaryImage && $product->primaryImage->image_path)

                    <img
                        src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                        alt="{{ $product->primaryImage->alt_text ?? $product->name }}"
                    >

                @else

                    <div class="placeholder">
                        SAINTS LASTSONS
                    </div>

                @endif

            </div>

            <!-- PRODUCT INFORMATION -->

            <div class="product-info">

                <div class="category">
                    {{ $product->category->name ?? 'Collection' }}
                </div>

                <h1>
                    {{ $product->name }}
                </h1>

                <div class="price">
                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                </div>

                <div class="description">
                    {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                </div>

                <!-- PRODUCT DETAILS -->

                <div class="details">

                    <div class="detail-row">
                        <span>SKU</span>
                        <span>{{ $product->sku }}</span>
                    </div>

                    <div class="detail-row">
                        <span>Ukuran</span>
                        <span>{{ $product->size ?: 'Tidak dicantumkan' }}</span>
                    </div>

                    <div class="detail-row">
                        <span>Kondisi</span>
                        <span>
                            {{ $product->condition?->value ?? '-' }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span>Stok</span>

                        <span class="{{ $product->stock > 0 ? 'stock' : 'stock empty' }}">
                            {{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Habis' }}
                        </span>
                    </div>

                </div>

                <!-- ADD TO CART -->

                @if($product->isAvailable())

                    <form
                        action="{{ route('shop.cart.store', $product->id) }}"
                        method="POST"
                    >
                        @csrf

                        <button type="submit" class="button cart-button">
                            + TAMBAH KE KERANJANG
                        </button>
                    </form>

                @else

                    <button type="button" class="button" disabled>
                        STOK HABIS
                    </button>

                @endif

                <!-- BACK TO SHOP -->

                <a href="{{ route('shop.index') }}" class="button">
                    ← KEMBALI BELANJA
                </a>

            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <footer>

        <h3>SAINTS LASTSONS.</h3>

        <p>
            Second Hand, First Choice.
        </p>

        <p>
            © {{ date('Y') }} Saints Lastsons. All Rights Reserved.
        </p>

    </footer>

</body>

</html>