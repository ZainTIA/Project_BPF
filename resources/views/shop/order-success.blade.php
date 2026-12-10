<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil | SAINTS LASTSONS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        .container {
            max-width: 750px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.07);
        }

        .success {
            text-align: center;
            margin-bottom: 30px;
        }

        .check {
            width: 65px;
            height: 65px;
            background: #e5f5e9;
            color: #218838;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 15px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .muted {
            color: #777;
            font-size: 14px;
        }

        .section {
            border-top: 1px solid #eee;
            padding: 22px 0;
        }

        .section h3 {
            margin-bottom: 15px;
            font-size: 17px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 10px 0;
            font-size: 14px;
        }

        .row span:first-child {
            color: #777;
        }

        .row span:last-child {
            text-align: right;
            font-weight: 600;
        }

        .product {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            color: #111;
        }

        .button {
            display: block;
            text-align: center;
            background: #111;
            color: white;
            text-decoration: none;
            padding: 15px;
            border-radius: 7px;
            margin-top: 25px;
            font-weight: bold;
        }

        .button:hover {
            background: #333;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">

        <div class="success">
            <div class="check">✓</div>
            <h1>Pesanan Berhasil Dibuat!</h1>
            <p class="muted">
                Terima kasih sudah berbelanja di SAINTS LASTSONS.
            </p>
        </div>

        <div class="section">
            <h3>Informasi Pesanan</h3>

            <div class="row">
                <span>Nomor Pesanan</span>
                <span>{{ $order->order_number }}</span>
            </div>

            <div class="row">
                <span>Status</span>
                <span>{{ ucfirst($order->status) }}</span>
            </div>
        </div>

        <div class="section">
            <h3>Informasi Penerima</h3>

            <div class="row">
                <span>Nama</span>
                <span>{{ $order->recipient_name }}</span>
            </div>

            <div class="row">
                <span>No. Telepon</span>
                <span>{{ $order->phone }}</span>
            </div>

            <div class="row">
                <span>Alamat</span>
                <span>{{ $order->shipping_address }}</span>
            </div>

            <div class="row">
                <span>Pengiriman</span>
                <span>
                    {{ $order->shipping_method === 'regular' ? 'Reguler' : 'Pickup' }}
                </span>
            </div>
        </div>

        <div class="section">
            <h3>Produk yang Dibeli</h3>

            @foreach ($order->items as $item)
                <div class="product">
                    <div class="row">
                        <span>{{ $item->product_name }}</span>
                        <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>

                    <p class="muted">
                        Ukuran: {{ $item->product_size ?? '-' }}
                        | Jumlah: {{ $item->quantity }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="section">
            <h3>Ringkasan Pembayaran</h3>

            <div class="row">
                <span>Subtotal</span>
                <span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="row">
                <span>Ongkos Kirim</span>
                <span>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>

            <div class="row total">
                <span>Total</span>
                <span>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <a href="{{ route('shop.index') }}" class="button">
            KEMBALI KE TOKO
        </a>

    </div>
</div>
</body>
</html>
```

