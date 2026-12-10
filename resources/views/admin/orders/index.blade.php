@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')

@section('content')

<style>
    .orders-container h2 {
        margin-bottom: 20px;
        font-size: 22px;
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

    .orders-table tr:hover {
        background: #f9f9f9;
    }

    .status {
        padding: 6px 10px;
        border-radius: 5px;
        font-size: 12px;
        display: inline-block;
        background: #eee;
    }

    .payment-waiting {
        color: #9a6700;
        background: #fff3cd;
    }

    .payment-done {
        color: #166534;
        background: #dcfce7;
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

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .pagination {
        margin-top: 20px;
    }
</style>

<div class="orders-container">

    <h2>Daftar Pesanan Customer</h2>

    <form action="{{ route('admin.orders.index') }}" method="GET"
        style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">

        <input
            type="text"
            name="search"
            placeholder="Cari nomor pesanan atau nama customer..."
            value="{{ request('search') }}"
            style="padding: 10px; border: 1px solid #ddd; border-radius: 5px; flex: 1; min-width: 200px;">

        <select name="status"
            style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">

            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="packed" {{ request('status') == 'packed' ? 'selected' : '' }}>Packed</option>
            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>

        </select>

        <input
            type="date"
            name="tanggal"
            value="{{ request('tanggal') }}"
            style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">

        <button type="submit"
            style="padding: 10px 18px; background: #222; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Cari
        </button>

        <a href="{{ route('admin.orders.index') }}"
            style="padding: 10px 18px; background: #ddd; color: #222; text-decoration: none; border-radius: 5px;">
            Reset
        </a>
    </form>
    {{-- Pesan berhasil --}}
    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- Pesan error --}}
    @if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
    @endif

    <table class="orders-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Pesanan</th>
                <th>Customer</th>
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

                <td>
                    {{ $order->order_number }}
                </td>

                <td>
                    {{ $order->user->name ?? '-' }}
                </td>

                <td>
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </td>

                <td>
                    <span class="status">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>

                <td>
                    @if($order->paid_at)
                    <span class="status payment-done">
                        Sudah Dibayar
                    </span>
                    @elseif($order->payment_proof)
                    <span class="status payment-waiting">
                        Menunggu Verifikasi
                    </span>
                    @else
                    <span class="status">
                        Belum Bayar
                    </span>
                    @endif
                </td>

                <td>
                    <a
                        href="{{ route('admin.orders.show', $order->id) }}"
                        class="detail-button">
                        Detail
                    </a>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="7" style="text-align: center; padding: 25px;">
                    Belum ada pesanan customer.
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection