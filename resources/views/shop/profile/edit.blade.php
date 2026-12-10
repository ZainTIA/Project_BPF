<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Saints Lastsons</title>

    <style>
        nav {
            background: #111;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-button {
            color: white;
            text-decoration: none;
            border: 1px solid white;
            padding: 9px 15px;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.3s;
        }

        .back-button:hover {
            background: white;
            color: #111;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
        }

        nav {
            background: #111;
            color: white;
            padding: 20px 8%;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);
        }

        h2 {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background: #111;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #444;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        hr {
            margin: 35px 0;
            border: 0;
            border-top: 1px solid #ddd;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px 12px;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('shop.index') }}">SAINTS LASTSONS</a>

        <a href="{{ route('shop.index') }}" class="back-button">
            ← Kembali ke Toko
        </a>
    </nav>

    <div class="container">

        <h2>Profil Saya</h2>

        @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="error" style="margin-bottom: 20px;">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form Informasi Profil -->
        <form action="{{ route('shop.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="phone"
                    value="{{ old('phone', $user->phone) }}">
            </div>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <hr>

        <!-- Form Ganti Password -->
        <h2>Ganti Password</h2>

        <form action="{{ route('shop.profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Password Saat Ini</label>
                <input type="password" name="current_password" required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit">Ubah Password</button>
        </form>

    </div>

</body>

</html>