<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | SAINTS LASTSONS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f0;
            color: #222;
        }

        header {
            background: #1d211c;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        header a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #777;
        }

        .order-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 18px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            border-bottom: 1px solid #eee;
            padding-bottom: 17px;
            margin-bottom: 18px;
        }

        .order-number {
            font-weight: bold;
            margin-bottom: 7px;
        }

        .muted {
            color: #888;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #fff2d9;
            color: #9a6700;
            font-size: 12px;
            font-weight: bold;
            height: fit-content;
        }

        .order-info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .order-total {
            font-size: 19px;
            font-weight: bold;
            margin-top: 7px;
        }

        .detail-btn {
            display: inline-block;
            background: #62694b;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .detail-btn:hover {
            background: #4e543b;
        }

        .empty {
            background: white;
            padding: 55px 20px;
            border-radius: 10px;
            text-align: center;
        }

        .empty h2 {
            margin-bottom: 10px;
        }

        .shop-btn {
            display: inline-block;
            margin-top: 20px;
            background: #62694b;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 6px;
        }

        .pagination {
            margin-top: 25px;
        }

        @media(max-width: 600px) {
            .container {
                margin-top: 25px;
            }

            .order-card {
                padding: 18px;
            }

            .order-info {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">SAINTS LASTSONS</div>
        <a href="{{ route('shop.index') }}">← Kembali ke Toko</a>
    </header>

    <div class="container">

        <div class="page-title">
            <h1>Riwayat Pesanan</h1>
            <p>Lihat semua pesanan yang pernah kamu buat.</p>
        </div>

        @if ($orders->isEmpty())

        <div class="empty">
            <h2>Belum Ada Pesanan</h2>
            <p class="muted">
                Kamu belum memiliki riwayat pesanan.
            </p>

            <a href="{{ route('shop.index') }}" class="shop-btn">
                MULAI BELANJA
            </a>
        </div>

        @else

        @foreach ($orders as $order)

        <div class="order-card">

            <div class="order-header">
                <div>
                    <div class="order-number">
                        {{ $order->order_number }}
                    </div>

                    <div class="muted">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <span class="status">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="order-info">

                <div>
                    <p class="muted">
                        {{ $order->items->count() }} jenis produk
                    </p>

                    <div class="order-total">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </div>
                </div>

                <a href="{{ route('shop.orders.show', $order->id) }}"
                    class="detail-btn">
                    LIHAT DETAIL
                </a>

            </div>

        </div>

        @endforeach

        <div class="pagination">
            {{ $orders->links() }}
        </div>

        @endif

    </div>

</body>

</html>