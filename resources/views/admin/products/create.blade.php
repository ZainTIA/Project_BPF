
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Saints Lastsons</title>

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
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
        }

        h1 {
            margin-top: 0;
        }

        .description {
            color: #777;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .help {
            display: block;
            color: #777;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-save {
            background: #252525;
            color: white;
        }

        .btn-back {
            background: #e5e5e5;
            color: #222;
            margin-right: 8px;
        }

        .error {
            color: #d00;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #ffe5e5;
            color: #b00020;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Produk</h1>

    <p class="description">
        Tambahkan produk baru ke koleksi Saints Lastsons.
    </p>

    @if ($errors->any())
        <div class="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="form-group">
            <label>Nama Produk</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Vintage Jacket"
                required
            >

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">

            <div class="form-group">
                <label>Kategori</label>

                <select name="category_id" required>
                    <option value="">Pilih Kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>SKU</label>

                <input
                    type="text"
                    name="sku"
                    value="{{ old('sku') }}"
                    placeholder="Contoh: STL-001"
                    required
                >

                @error('sku')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>

            <textarea
                name="description"
                placeholder="Masukkan deskripsi produk"
            >{{ old('description') }}</textarea>
        </div>

        <div class="row">

            <div class="form-group">
                <label>Ukuran</label>

                <input
                    type="text"
                    name="size"
                    value="{{ old('size') }}"
                    placeholder="Contoh: M, L, XL"
                >
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price') }}"
                    min="0"
                    step="0.01"
                    required
                >

                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-group">
            <label>Stok</label>

            <input
                type="number"
                name="stock"
                value="{{ old('stock', 0) }}"
                min="0"
                required
            >

            @error('stock')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Status Produk</label>

            <select name="status" required>
                <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>
                    Available
                </option>

                <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>
                    Sold
                </option>

                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
            </select>

            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Foto Produk</label>

            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small class="help">
                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                Foto bersifat opsional.
            </small>

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-back">
            Kembali
        </a>

        <button type="submit" class="btn btn-save">
            Simpan Produk
        </button>

    </form>

</div>

</body>
</html>
