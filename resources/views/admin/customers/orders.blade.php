@extends('layouts.admin')

@section('title', 'Riwayat Transaksi Pelanggan')

@section('content')

<style>
    .customer-info {
        background: #f5f5f5;
        padding: 18px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .customer-info p {
        margin-bottom: 8px;
        font-size: 14px;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .orders-table th,
    .orders-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 14px;
    }

    .orders-table th {
        background: #222;
        color: white;
    }

    .status {
        padding: 6px 10px;
        border-radius: 5px;
        background: #eee;
        font-size: 12px;
        display: inline-block;
    }

    .detail-button {
        display: inline-block;
        padding: 8px 13px;
        background: #222;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12px;
    }

    .detail-button:hover {
        background: #444;
    }

    .pagination {
        margin-top: 20px;
    }
</style>

<div>

    <h2 style="margin-bottom: 20px;">Riwayat Transaksi Pelanggan</h2>

    <div class="customer-info">
        <h3 style="margin-bottom: 12px;">Informasi Pelanggan</h3>

        <p><strong>Nama:</strong> {{ $customer->name }}</p>
        <p><strong>Email:</strong> {{ $customer->email }}</p>
        <p><strong>Nomor HP:</strong> {{ $customer->phone ?? '-' }}</p>
        <p><strong>Total Pesanan:</strong> {{ $customer->orders()->count() }}</p>
    </div>

    <h3 style="margin-bottom: 15px;">Daftar Transaksi</h3>

    <div style="overflow-x: auto;">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $orders->firstItem() + $loop->index }}</td>

                    <td>{{ $order->order_number }}</td>

                    <td>{{ $order->created_at->format('d-m-Y') }}</td>

                    <td>
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>

                    <td>
                        <span class="status">
                            {{ ucfirst($order->status->value ?? $order->status) }}
                        </span>
                    </td>

                    <td>
                        @if($order->paid_at)
                        Sudah Dibayar
                        @elseif($order->payment_proof)
                        Menunggu Verifikasi
                        @else
                        Belum Bayar
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                            class="detail-button">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 25px;">
                        Pelanggan ini belum memiliki transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection