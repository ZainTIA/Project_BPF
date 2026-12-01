<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Saints Lastsons</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3ee;
            color: #171717;
        }

        nav {
            background: #111;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .container {
            max-width: 1100px;
            margin: 55px auto;
            padding: 0 20px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 35px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
        }

        .success {
            background: #d9f0dc;
            color: #205c2a;
        }

        .error {
            background: #f8dddd;
            color: #922b21;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 25px;
            align-items: start;
        }

        .cart-list,
        .summary {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .cart-item {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:first-child {
            padding-top: 0;
        }

        .product-image {
            width: 115px;
            height: 135px;
            object-fit: cover;
            background: #eee;
            border-radius: 5px;
        }

        .product-info {
            flex: 1;
        }

        .product-info h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .category {
            color: #888;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .price {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        input[type="number"] {
            width: 65px;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            cursor: pointer;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
        }

        .update-btn {
            background: #222;
            color: white;
        }

        .delete-btn {
            background: #f2e4e2;
            color: #a32d22;
        }

        .summary h2 {
            font-size: 20px;
            margin-bottom: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .total {
            border-top: 1px solid #ddd;
            padding-top: 20px;
            font-weight: bold;
            font-size: 18px;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            text-align: center;
            background: #111;
            color: white;
            text-decoration: none;
            padding: 15px;
            margin-top: 25px;
            border-radius: 4px;
            font-size: 13px;
        }

        .continue-btn {
            display: inline-block;
            margin-top: 25px;
            color: #222;
            text-decoration: none;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 65px 20px;
            background: white;
            border-radius: 8px;
        }

        .empty h2 {
            margin-bottom: 12px;
        }

        .empty p {
            color: #777;
            margin-bottom: 25px;
        }

        .empty a {
            display: inline-block;
            background: #111;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 4px;
        }

        @media(max-width: 750px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .cart-item {
                gap: 12px;
            }

            .product-image {
                width: 90px;
                height: 115px;
            }

            .container {
                margin-top: 35px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="brand">SAINTS LASTSONS.</div>
        <a href="{{ route('shop.index') }}">KEMBALI KE TOKO</a>
    </nav>

    <div class="container">

        <h1>Keranjang Belanja</h1>
        <p class="subtitle">Periksa kembali produk pilihanmu sebelum melanjutkan.</p>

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

        @if($cartItems->isEmpty())

        <div class="empty">
            <h2>Keranjang Masih Kosong</h2>
            <p>Sepertinya kamu belum menambahkan produk apa pun.</p>

            <a href="{{ route('shop.index') }}">
                MULAI BELANJA
            </a>
        </div>

        @else

        <div class="cart-layout">

            <div class="cart-list">

                @foreach($cartItems as $item)

                <div class="cart-item">

                    @if($item->product->primaryImage)
                    <img
                        class="product-image"
                        src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}"
                        alt="{{ $item->product->name }}">
                    @else
                    <div class="product-image"></div>
                    @endif

                    <div class="product-info">

                        <h3>{{ $item->product->name }}</h3>

                        <p class="category">
                            {{ $item->product->category->name ?? 'Tanpa Kategori' }}
                        </p>

                        <p class="price">
                            Rp {{ number_format($item->product->price, 0, ',', '.') }}
                        </p>

                        <form
                            action="{{ route('shop.cart.update', $item->id) }}"
                            method="POST"
                            class="quantity-form">
                            @csrf
                            @method('PATCH')

                            <input
                                type="number"
                                name="quantity"
                                min="1"
                                max="{{ $item->product->stock }}"
                                value="{{ $item->quantity }}"
                                required>

                            <button type="submit" class="update-btn">
                                UPDATE
                            </button>
                        </form>

                        <form
                            action="{{ route('shop.cart.destroy', $item->id) }}"
                            method="POST"
                            style="margin-top: 10px;"
                            onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn">
                                HAPUS
                            </button>
                        </form>

                        <p style="font-size:13px; margin-top:12px;">
                            Subtotal:
                            <strong>
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </strong>
                        </p>

                    </div>
                </div>

                @endforeach

                <a href="{{ route('shop.index') }}" class="continue-btn">
                    ← LANJUTKAN BELANJA
                </a>

            </div>

            <div class="summary">

                <h2>Ringkasan Belanja</h2>

                <div class="summary-row">
                    <span>Total Produk</span>
                    <span>{{ $cartItems->sum('quantity') }} item</span>
                </div>

                <div class="summary-row total">
                    <span>Total Harga</span>
                    <span>
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <a href="{{ route('shop.checkout') }}" class="checkout-btn">
                    LANJUT CHECKOUT
                </a>

            </div>

        </div>

        @endif

    </div>

</body>

</html>