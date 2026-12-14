<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin | Saints-Lastsons</title>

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

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #171717;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 45px;
        }

        .sidebar p {
            font-size: 11px;
            color: #888;
            margin: 25px 0 12px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 7px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #333;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .admin-info {
            color: #666;
            font-size: 14px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 30px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .back-dashboard {
            display: inline-block;
            padding: 10px 16px;
            margin-bottom: 20px;
            background: #222;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.3s;
        }

        .back-dashboard:hover {
            background: #444;
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="logo">
            SAINTS-LASTSONS
        </div>

        <p>MAIN MENU</p>

        <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <p>MANAGEMENT</p>

        <a href="{{ route('admin.products.index') }}">Produk</a>

        <a href="{{ route('admin.orders.index') }}"
            class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            Pesanan
        </a>
        
        <a href="{{ route('admin.customers.index') }}"
            class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            Pelanggan
        </a>

        <p>ACCOUNT</p>



        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>

    </aside>

    <main class="main">

        <div class="topbar">
            <h1>@yield('title', 'Dashboard')</h1>

            <div class="admin-info">
                Administrator: {{ auth()->user()->name }}
            </div>
        </div>

        <div class="content">

            @if (!request()->routeIs('admin.dashboard'))
            <a href="{{ route('admin.dashboard') }}" class="back-dashboard">
                ← Kembali ke Dashboard
            </a>
            @endif

            @yield('content')

        </div>

    </main>

</body>

</html>