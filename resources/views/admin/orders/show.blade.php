@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')

<style>
    .detail-container h2 {
        margin-bottom: 20px;
    }

    .detail-section {
        margin-bottom: 25px;
    }

    .detail-section h3 {
        margin-bottom: 15px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }

    .detail-section p {
        margin-bottom: 10px;
        line-height: 1.6;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .detail-table th,
    .detail-table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .detail-table th {
        background: #222;
        color: white;
    }

    .back-button {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 15px;
        background: #222;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }

    .back-button:hover {
        background: #444;
    }

    .payment-image {
        display: block;
        max-width: 400px;
        width: 100%;
        border: 1px solid #ccc;
        padding: 5px;
        margin: 15px 0;
    }

    .confirm-button {
        background: #15803d;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 15px;
    }

    .confirm-button:hover {
        background: #166534;
    }

    .payment-success {
        color: #15803d;
        font-weight: bold;
        margin-top: 15px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
</style>

<div class="detail-container">

    <a href="{{ route('admin.orders.index') }}" class="back-button">
        ← Kembali ke Daftar Pesanan
    </a>

    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
    @endif

    {{-- INFORMASI PESANAN --}}
    <div class="detail-section">
        <h3>Informasi Pesanan</h3>

        <p><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
        <p><strong>Customer:</strong> {{ $order->user->name ?? '-' }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
    </div>

    {{-- INFORMASI PENGIRIMAN --}}
    <div class="detail-section">
        <h3>Informasi Pengiriman</h3>

        <p><strong>Penerima:</strong> {{ $order->recipient_name }}</p>
        <p><strong>Nomor HP:</strong> {{ $order->phone }}</p>
        <p><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
        <p><strong>Metode Pengiriman:</strong> {{ ucfirst($order->shipping_method) }}</p>
    </div>

    {{-- PRODUK --}}
    <div class="detail-section">
        <h3>Produk yang Dipesan</h3>

        <table class="detail-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- TOTAL PEMBAYARAN --}}
    <div class="detail-section">
        <h3>Total Pembayaran</h3>

        <p>Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
        <p>Ongkir: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>

        <h3>
            Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
        </h3>
    </div>

    {{-- BUKTI PEMBAYARAN --}}
    <div class="detail-section">
        <h3>Bukti Pembayaran</h3>

        @if($order->payment_proof)

        <p><strong>Metode:</strong> {{ $order->payment_method }}</p>

        <p>
            <strong>Dikirim:</strong>
            {{ $order->payment_submitted_at?->format('d-m-Y H:i') ?? '-' }}
        </p>

        <img
            src="{{ asset('storage/' . $order->payment_proof) }}"
            alt="Bukti Pembayaran"
            class="payment-image">

        @if(!$order->paid_at && $order->status === 'pending')

        <form
            action="{{ route('admin.orders.confirm-payment', $order->id) }}"
            method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin mengonfirmasi pembayaran ini?')">
            @csrf

            <button type="submit" class="confirm-button">
                Konfirmasi Pembayaran
            </button>
        </form>

        @elseif($order->paid_at)

        <p class="payment-success">
            Pembayaran sudah dikonfirmasi pada
            {{ $order->paid_at->format('d-m-Y H:i') }}
        </p>

        @endif

        @else

        <p>Customer belum mengirim bukti pembayaran.</p>

        @endif
    </div>

    {{-- MANAJEMEN STATUS PESANAN --}}
    <div class="detail-section">
        <h3>Manajemen Status Pesanan</h3>

        @if($order->paid_at && in_array($order->status, ['pending', 'packed', 'shipped']))

        <form
            action="{{ route('admin.orders.update-status', $order->id) }}"
            method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin mengubah status pesanan?')">
            @csrf
            @method('PATCH')

            <label for="status">Status Berikutnya:</label>

            <select
                name="status"
                id="status"
                required
                style="padding: 10px; margin: 10px; border: 1px solid #ccc; border-radius: 5px;">
                @if($order->status === 'pending')
                <option value="packed">Dikemas</option>
                @elseif($order->status === 'packed')
                <option value="shipped">Dikirim</option>
                @elseif($order->status === 'shipped')
                <option value="completed">Selesai</option>
                @endif
            </select>

            <button type="submit" class="confirm-button">
                Perbarui Status
            </button>
        </form>

        @elseif($order->status === 'completed')
        <p class="payment-success">Pesanan sudah selesai.</p>

        @elseif($order->status === 'cancelled')
        <p class="alert-error">Pesanan sudah dibatalkan.</p>

        @elseif(!$order->paid_at)
        <p>Konfirmasi pembayaran terlebih dahulu sebelum memproses pesanan.</p>
        @endif
    </div>


    {{-- INFORMASI NOMOR RESI --}}
    <div class="detail-section">
        <h3>Informasi Pengiriman / Nomor Resi</h3>

        @if($order->status === 'packed' || $order->status === 'shipped')

            <form
                action="{{ route('admin.orders.update-shipping', $order->id) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 15px;">
                    <label for="courier">Nama Ekspedisi:</label>
                    <input
                        type="text"
                        name="courier"
                        id="courier"
                        value="{{ old('courier', $order->courier) }}"
                        placeholder="Contoh: JNE, J&T, SiCepat"
                        required
                        style="display: block; width: 100%; padding: 10px; margin-top: 8px;"
                    >
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="tracking_number">Nomor Resi:</label>
                    <input
                        type="text"
                        name="tracking_number"
                        id="tracking_number"
                        value="{{ old('tracking_number', $order->tracking_number) }}"
                        placeholder="Masukkan nomor resi"
                        required
                        style="display: block; width: 100%; padding: 10px; margin-top: 8px;"
                    >
                </div>

                <button type="submit" class="confirm-button">
                    Simpan Informasi Pengiriman
                </button>
            </form>

        @else
            <p>Informasi pengiriman dapat diisi setelah pesanan dikemas.</p>
        @endif

        @if($order->courier && $order->tracking_number)
            <p style="margin-top: 20px;">
                <strong>Ekspedisi:</strong> {{ $order->courier }}
            </p>
            <p>
                <strong>Nomor Resi:</strong> {{ $order->tracking_number }}
            </p>
        @endif
    </div>

</div>

@endsection
