
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Saints Lastsons</title>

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

        .current-image {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 12px;
        }

        .no-image {
            width: 180px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f1ec;
            border-radius: 8px;
            color: #777;
            margin-bottom: 12px;
            font-size: 13px;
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

    <h1>Edit Produk</h1>

    <p class="description">
        Perbarui informasi produk Saints Lastsons.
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
        action="{{ route('admin.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Produk</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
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
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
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
                    value="{{ old('sku', $product->sku) }}"
                    required
                >

                @error('sku')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>

            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="row">

            <div class="form-group">
                <label>Ukuran</label>

                <input
                    type="text"
                    name="size"
                    value="{{ old('size', $product->size) }}"
                    placeholder="Contoh: M, L, XL"
                >
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price', $product->price) }}"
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
                value="{{ old('stock', $product->stock) }}"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Status Produk</label>

            <select name="status" required>
                <option value="available"
                    {{ old('status', $product->status->value ?? $product->status) == 'available' ? 'selected' : '' }}>
                    Available
                </option>

                <option value="sold"
                    {{ old('status', $product->status->value ?? $product->status) == 'sold' ? 'selected' : '' }}>
                    Sold
                </option>

                <option value="draft"
                    {{ old('status', $product->status->value ?? $product->status) == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Foto Produk Saat Ini</label>

            @if ($product->primaryImage)
                <div>
                    <img
                        src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                        alt="{{ $product->name }}"
                        class="current-image"
                    >
                </div>
            @else
                <div class="no-image">
                    Belum ada foto produk
                </div>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti Foto Produk</label>

            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small class="help">
                Kosongkan jika tidak ingin mengganti foto.
                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </small>

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-back">
            Kembali
        </a>

        <button type="submit" class="btn btn-save">
            Simpan Perubahan
        </button>

    </form>

</div>

</body>
</html>
