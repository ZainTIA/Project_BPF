<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SAINTS LASTSONS</title>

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

        header {
            background: #111;
            color: white;
            padding: 22px 8%;
        }

        header h2 {
            letter-spacing: 2px;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .back {
            color: #111;
            text-decoration: none;
            font-size: 14px;
        }

        .notification {
            background: white;
            padding: 22px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .notification.unread {
            border-left: 5px solid #111;
            background: #fff;
        }

        .notification h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .notification p {
            color: #555;
            line-height: 1.6;
        }

        .date {
            display: block;
            margin-top: 12px;
            font-size: 12px;
            color: #888;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 8px;
            color: #777;
        }

        @media (max-width: 600px) {
            .container {
                margin-top: 25px;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>SAINTS LASTSONS</h2>
    </header>

    <div class="container">

        <div class="top">
            <h2>Notifikasi Saya</h2>
            <a href="{{ route('shop.orders.index') }}" class="back">
                ← Kembali ke Pesanan
            </a>
        </div>

        @forelse($notifications as $notification)
        <div class="notification {{ $notification->is_read ? '' : 'unread' }}">
            <h3>{{ $notification->title }}</h3>

            <p>{{ $notification->message }}</p>

            <span class="date">
                {{ $notification->created_at->format('d M Y, H:i') }}
            </span>

            @if($notification->order_id)
            <a href="{{ route('shop.orders.show', $notification->order_id) }}"
                style="display: inline-block;
               margin-top: 15px;
               margin-right: 8px;
               background: #747b58;
               color: white;
               padding: 9px 15px;
               border-radius: 4px;
               font-size: 12px;">
                Lihat Pesanan
            </a>
            @endif

            @if(!$notification->is_read)
            <form action="{{ route('shop.notifications.read', $notification->id) }}"
                method="POST"
                style="margin-top: 15px;">

                @csrf
                @method('PATCH')

                <button type="submit"
                    style="background: #171717;
                   color: white;
                   border: none;
                   padding: 9px 15px;
                   border-radius: 4px;
                   cursor: pointer;">
                    Tandai Sudah Dibaca
                </button>

            </form>
            @else
            <span style="display: inline-block; margin-top: 15px; color: #747b58; font-size: 12px;">
                ✓ Sudah Dibaca
            </span>
            @endif
        </div>
        @empty
        <div class="empty">
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi pesanan kamu akan muncul di sini.</p>
        </div>
        @endforelse

        <div style="margin-top: 20px;">
            {{ $notifications->links() }}
        </div>

    </div>

</body>

</html>