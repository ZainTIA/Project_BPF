<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - Saints Lastsons</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f3ed;
            color: #242424;
        }

        .navbar {
            background: #1e211b;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 30px;
        }

        .page-title h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #777;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #777b54;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .shipping-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .shipping-option input {
            accent-color: #626747;
        }

        .shipping-option span {
            display: block;
            font-size: 14px;
        }

        .shipping-option strong {
            display: block;
            margin-bottom: 5px;
        }

        .product-item {
            display: flex;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .product-item img {
            width: 75px;
            height: 85px;
            object-fit: cover;
            border-radius: 5px;
            background: #eee;
        }

        .product-info {
            flex: 1;
        }

        .product-info h3 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .product-info p {
            color: #777;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .product-price {
            font-size: 14px;
            font-weight: bold;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            font-size: 14px;
        }

        .summary-total {
            border-top: 1px solid #ddd;
            padding-top: 18px;
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            border: none;
            background: #626747;
            color: white;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background: #4e5338;
        }

        .error-message {
            color: #b42318;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee4e2;
            color: #b42318;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #888;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 18px 5%;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">SAINTS LASTSONS</div>
        <a href="{{ route('shop.cart') }}" class="back-link">
            ← Kembali ke Keranjang
        </a>
    </nav>

    <div class="container">

        <div class="page-title">
            <h1>CHECKOUT</h1>
            <p>Lengkapi informasi pengiriman untuk menyelesaikan pesananmu.</p>
        </div>

        @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('shop.checkout.store') }}" method="POST">
            @csrf

            <div class="checkout-layout">

                <div>

                    <div class="card">
                        <h2>Informasi Penerima</h2>

                        <div class="form-group">
                            <label>Nama Penerima</label>
                            <input
                                type="text"
                                name="recipient_name"
                                value="{{ old('recipient_name', auth()->user()->name) }}"
                                placeholder="Masukkan nama penerima"
                                required>
                            @error('recipient_name')
                            <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="Contoh: 081234567890"
                                required>
                            @error('phone')
                            <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Alamat Pengiriman / Lokasi Pickup</label>
                            <textarea
                                name="shipping_address"
                                placeholder="Masukkan alamat atau lokasi pickup"
                                required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                            <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Catatan Pesanan (Opsional)</label>
                            <textarea
                                name="notes"
                                placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="card">
                        <h2>Metode Pengiriman</h2>

                        <label class="shipping-option">
                            <input
                                type="radio"
                                name="shipping_method"
                                value="regular"
                                {{ old('shipping_method', 'regular') === 'regular' ? 'checked' : '' }}
                                onchange="updateTotal()">

                            <span>
                                <strong>Regular</strong>
                                Rp10.000
                            </span>
                        </label>

                        <label class="shipping-option">
                            <input
                                type="radio"
                                name="shipping_method"
                                value="pickup"
                                {{ old('shipping_method') === 'pickup' ? 'checked' : '' }}
                                onchange="updateTotal()">

                            <span>
                                <strong>Pickup</strong>
                                Gratis
                            </span>
                        </label>
                    </div>

                </div>

                <div>

                    <div class="card">
                        <h2>Ringkasan Pesanan</h2>

                        @foreach ($cartItems as $item)
                        <div class="product-item">

                            @if ($item->product->primaryImage)
                            <img
                                src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}"
                                alt="{{ $item->product->name }}">
                            @else
                            <img
                                src="https://placehold.co/75x85?text=No+Image"
                                alt="Tidak ada gambar">
                            @endif

                            <div class="product-info">
                                <h3>{{ $item->product->name }}</h3>

                                <p>
                                    Ukuran: {{ $item->product->size ?? '-' }}
                                </p>

                                <p>
                                    Jumlah: {{ $item->quantity }}
                                </p>

                                <div class="product-price">
                                    Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>
                        @endforeach

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong>
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </strong>
                        </div>

                        <input
                            type="hidden"
                            id="subtotal-value"
                            value="{{ $subtotal }}">

                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <strong id="shipping-cost">Rp10.000</strong>
                        </div>

                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <strong id="grand-total">
                                Rp{{ number_format($subtotal + 10000, 0, ',', '.') }}
                            </strong>
                        </div>

                        <button type="submit" class="submit-btn">
                            BUAT PESANAN
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

    <footer class="footer">
        © {{ date('Y') }} SAINTS LASTSONS. ALL RIGHTS RESERVED.
    </footer>

    <script>
        const subtotal = parseFloat(document.getElementById('subtotal-value').value);

        function formatRupiah(amount) {
            return 'Rp' + Math.round(amount).toLocaleString('id-ID');
        }

        function updateTotal() {
            const selected = document.querySelector(
                'input[name="shipping_method"]:checked'
            );

            const shipping = selected && selected.value === 'pickup' ?
                0 :
                10000;

            document.getElementById('shipping-cost').textContent =
                formatRupiah(shipping);

            document.getElementById('grand-total').textContent =
                formatRupiah(subtotal + shipping);
        }

        updateTotal();
    </script>

</body>

</html>