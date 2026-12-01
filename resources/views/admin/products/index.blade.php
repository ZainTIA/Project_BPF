
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Saints Lastsons</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            background: #f3f1ec;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .description {
            color: #777;
            margin: 0;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-dashboard {
            background: #e8e2d5;
            color: #222;
        }

        .btn-add {
            background: #252525;
            color: white;
        }

        .btn-edit {
            background: #e8e2d5;
            color: #222;
        }

        .btn-delete {
            background: #c0392b;
            color: white;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f7f6f2;
            color: #555;
        }

        .product-image {
            width: 65px;
            height: 75px;
            object-fit: cover;
            border-radius: 6px;
            background: #eee;
        }

        .no-image {
            width: 65px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f1ec;
            color: #999;
            border-radius: 6px;
            font-size: 10px;
            text-align: center;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #eee;
            font-size: 12px;
        }

        .success {
            background: #e4f5e8;
            color: #24743b;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Kelola Produk</h1>
            <p class="description">
                Daftar produk Saints Lastsons.
            </p>
        </div>

        <div class="header-buttons">
            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-dashboard">
                ← Kembali ke Dashboard
            </a>

            <a href="{{ route('admin.products.create') }}"
               class="btn btn-add">
                + Tambah Produk
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $index => $product)
                    <tr>
                        <td>
                            {{ $products->firstItem() + $index }}
                        </td>

                        <td>
                            @if ($product->primaryImage)
                                <img
                                    src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                    alt="{{ $product->name }}"
                                    class="product-image"
                                >
                            @else
                                <div class="no-image">
                                    Belum ada foto
                                </div>
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>

                        <td>
                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                        </td>

                        <td>{{ $product->stock }}</td>

                        <td>
                            <span class="status">
                                {{ ucfirst($product->status->value ?? $product->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('admin.products.edit', $product->id) }}"
                                    class="btn btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada produk yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $products->links() }}
    </div>

</div>

</body>
</html>
