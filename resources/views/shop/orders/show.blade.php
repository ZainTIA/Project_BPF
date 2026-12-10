<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - SAINTS LASTSONS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #222;
            padding: 30px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 8px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h2 {
            letter-spacing: 2px;
        }

        a {
            text-decoration: none;
            color: #222;
        }

        .back {
            padding: 10px 16px;
            border: 1px solid #222;
            font-size: 13px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .section {
            border-top: 1px solid #eee;
            padding: 22px 0;
        }

        .section h3 {
            margin-bottom: 18px;
            font-size: 17px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .info-row span:first-child {
            color: #777;
        }

        .info-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .product {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .product small {
            display: block;
            color: #777;
            margin-top: 8px;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            padding-top: 15px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            background: #fff3cd;
            color: #856404;
            border-radius: 20px;
            font-size: 12px;
        }

        .payment-form label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .payment-form select,
        .payment-form input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 18px;
            background: white;
        }

        .payment-form button {
            background: #171717;
            color: white;
            border: none;
            padding: 14px 20px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }

        .payment-form button:hover {
            background: #444;
        }

        .payment-info {
            background: #f5f5f5;
            padding: 15px;
            margin-bottom: 18px;
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }

        .success-box {
            background: #e8f5e9;
            color: #256029;
            padding: 15px;
            border-radius: 5px;
            font-size: 14px;
            line-height: 1.6;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .proof-image {
            display: block;
            max-width: 100%;
            max-height: 350px;
            margin-top: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        @media (max-width: 500px) {
            .container {
                padding: 22px 18px;
            }

            .info-row {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>SAINTS LASTSONS</h2>
            <a href="{{ route('shop.orders.index') }}" class="back">
                KEMBALI
            </a>
        </div>

        <h1>Detail Pesanan</h1>
        <p class="subtitle">Informasi lengkap pesanan kamu.</p>

        @if(session('success'))
        <div class="success-box" style="margin-bottom: 20px;">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="error-box">
            {{ session('error') }}
        </div>
        @endif

        <div class="section">
            <h3>Informasi Pesanan</h3>

            <div class="info-row">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number }}</strong>
            </div>

            <div class="info-row">
                <span>Tanggal Pesanan</span>
                <strong>{{ $order->created_at->format('d M Y, H:i') }}</strong>
            </div>

            <div class="info-row">
                <span>Status</span>
                <strong>
                    <span class="status">
                        {{ ucfirst($order->status) }}
                    </span>
                </strong>
            </div>
        </div>

        <div class="section">
            <h3>Informasi Penerima</h3>

            <div class="info-row">
                <span>Nama</span>
                <strong>{{ $order->recipient_name }}</strong>
            </div>

            <div class="info-row">
                <span>No. Telepon</span>
                <strong>{{ $order->phone }}</strong>
            </div>

            <div class="info-row">
                <span>Alamat</span>
                <strong>{{ $order->shipping_address }}</strong>
            </div>

            <div class="info-row">
                <span>Pengiriman</span>
                <strong>
                    {{ $order->shipping_method === 'pickup' ? 'Pickup' : 'Regular' }}
                </strong>
            </div>

            @if($order->notes)
            <div class="info-row">
                <span>Catatan</span>
                <strong>{{ $order->notes }}</strong>
            </div>
            @endif
        </div>


        {{-- INFORMASI PENGIRIMAN --}}
        @if($order->courier && $order->tracking_number)
        <div class="section">
            <h3>Informasi Pengiriman</h3>

            <div class="success-box">
                Pesanan kamu sudah memiliki informasi pengiriman.
            </div>

            <div class="info-row" style="margin-top: 18px;">
                <span>Ekspedisi</span>
                <strong>{{ $order->courier }}</strong>
            </div>

            <div class="info-row">
                <span>Nomor Resi</span>
                <strong>{{ $order->tracking_number }}</strong>
            </div>

            <button
                type="button"
                onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}').then(() => alert('Nomor resi berhasil disalin!'))"
                style="background: #171717; color: white; border: none;
                padding: 12px 18px; cursor: pointer; margin-top: 10px;">

                SALIN NOMOR RESI
            </button>
        </div>
        @elseif($order->status === 'shipped')
        <div class="section">
            <h3>Informasi Pengiriman</h3>
            <p style="color: #777; font-size: 14px;">
                Pesanan sedang dikirim. Nomor resi belum tersedia.
            </p>
        </div>
        @endif


        <div class="section">
            <h3>Produk yang Dibeli</h3>

            @foreach($order->items as $item)
            <div class="product">
                <div>
                    <strong>{{ $item->product_name }}</strong>

                    <small>
                        Ukuran: {{ $item->product_size ?? '-' }}
                        | Jumlah: {{ $item->quantity }}
                    </small>
                </div>

                <strong>
                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                </strong>
            </div>
            @endforeach
        </div>

        <div class="section">
            <h3>Rincian Pembayaran</h3>

            <div class="info-row">
                <span>Subtotal</span>
                <strong>
                    Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                </strong>
            </div>

            <div class="info-row">
                <span>Ongkos Kirim</span>
                <strong>
                    Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                </strong>
            </div>

            <div class="info-row total">
                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        {{-- PEMBAYARAN --}}
        <div class="section">
            <h3>Pembayaran</h3>

            @if($order->payment_proof)

            <div class="success-box">
                Bukti pembayaran sudah berhasil dikirim.

                <br><br>

                Metode:
                <strong>
                    {{ $order->payment_method === 'transfer_bank' ? 'Transfer Bank' : 'E-Wallet' }}
                </strong>

                <br>

                Waktu pengiriman:
                <strong>
                    {{ $order->payment_submitted_at?->format('d M Y, H:i') ?? '-' }}
                </strong>

                <br><br>

                Silakan tunggu admin memeriksa pembayaran kamu.
            </div>

            <p style="margin-top: 18px; font-size: 14px;">
                Bukti pembayaran:
            </p>

            <img
                src="{{ asset('storage/' . $order->payment_proof) }}"
                alt="Bukti pembayaran"
                class="proof-image">

            @elseif($order->status === 'pending')

            <div class="payment-info">
                Silakan lakukan pembayaran sesuai total pesanan,
                kemudian unggah bukti pembayaran kamu.

                <br>
                Format file: JPG, JPEG, atau PNG.
                <br>
                Ukuran maksimal: 2 MB.
            </div>

            @if($errors->any())
            <div class="error-box">
                <strong>Terjadi kesalahan:</strong>

                <ul style="padding-left: 20px; margin-top: 8px;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form
                action="{{ route('shop.orders.payment-proof', $order->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="payment-form">

                @csrf

                <label for="payment_method">
                    Pilih Metode Pembayaran
                </label>

                <select name="payment_method" id="payment_method" required>
                    <option value="">-- Pilih Pembayaran --</option>

                    <option value="transfer_bank"
                        {{ old('payment_method') === 'transfer_bank' ? 'selected' : '' }}>
                        Transfer Bank
                    </option>

                    <option value="e_wallet"
                        {{ old('payment_method') === 'e_wallet' ? 'selected' : '' }}>
                        E-Wallet
                    </option>
                </select>

                <label for="payment_proof">
                    Upload Bukti Pembayaran
                </label>

                <input
                    type="file"
                    name="payment_proof"
                    id="payment_proof"
                    accept=".jpg,.jpeg,.png"
                    required>

                <button type="submit">
                    KIRIM BUKTI PEMBAYARAN
                </button>

            </form>

            @else

            <p style="color: #777; font-size: 14px;">
                Pesanan ini tidak memerlukan upload bukti pembayaran lagi.
            </p>

            @endif
        </div>

        {{-- PEMBATALAN PESANAN --}}
        @if($order->status === 'pending' && !$order->paid_at)
        <div class="section">
            <h3>Pembatalan Pesanan</h3>

            <p style="color: #777; font-size: 14px; margin-bottom: 15px;">
                Kamu masih bisa membatalkan pesanan ini karena belum diproses.
            </p>

            <form
                action="{{ route('shop.orders.cancel', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">

                @csrf

                <button type="submit"
                    style="background: #b91c1c; color: white; border: none;
                    padding: 13px 20px; cursor: pointer; font-weight: bold;">

                    BATALKAN PESANAN

                </button>
            </form>
        </div>
        @endif

    </div>

</body>

</html>