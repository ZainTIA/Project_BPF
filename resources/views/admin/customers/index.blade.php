@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan')

@section('content')

<style>
    .customers-container h2 {
        margin-bottom: 20px;
        font-size: 22px;
    }

    .customers-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .customers-table th,
    .customers-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 14px;
    }

    .customers-table th {
        background: #222;
        color: white;
    }

    .customers-table tr:hover {
        background: #f9f9f9;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .search-form input {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        flex: 1;
        min-width: 200px;
    }

    .search-form button,
    .reset-button {
        padding: 10px 18px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    .search-form button {
        background: #222;
        color: white;
    }

    .reset-button {
        background: #ddd;
        color: #222;
    }

    .pagination {
        margin-top: 20px;
    }
</style>

<div class="customers-container">

    <h2>Daftar Pelanggan</h2>

    <form action="{{ route('admin.customers.index') }}"
        method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Cari nama atau email pelanggan..."
            value="{{ request('search') }}">

        <button type="submit">Cari</button>

        <a href="{{ route('admin.customers.index') }}"
            class="reset-button">
            Reset
        </a>

    </form>

    <table class="customers-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Email</th>
                <th>Tanggal Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $customers->firstItem() + $loop->index }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('admin.customers.orders', $customer->id) }}"
                        style="display: inline-block; padding: 8px 12px; background: #222; color: white; text-decoration: none; border-radius: 5px; font-size: 12px;">
                        Riwayat Transaksi
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:25px;">
                    Belum ada pelanggan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $customers->links() }}
    </div>

</div>

@endsection