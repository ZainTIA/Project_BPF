<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penjualan | Saints-Lastsons</title>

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

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header a {
            color: #333;
            text-decoration: none;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 25px 0;
        }

        .card,
        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #00000008;
        }

        .card p {
            color: #777;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 26px;
        }

        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        input,
        button {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background: #222;
            color: white;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f5f5f5;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        @media(max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Laporan Penjualan</h1>
            <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
        </div>

        <form action="{{ route('admin.reports.sales') }}" method="GET" class="filter">
            <input
                type="number"
                name="tahun"
                value="{{ $tahun }}"
                min="2020"
                max="2100">

            <button type="submit">Filter Tahun</button>
        </form>

        <div class="stats">

            <div class="card">
                <p>Total Pendapatan Tahun {{ $tahun }}</p>
                <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>

            <div class="card">
                <p>Total Pesanan Dibayar</p>
                <h2>{{ $totalPesanan }}</h2>
            </div>

        </div>


        <div class="section" style="margin-bottom: 25px;">
            <h3 style="margin-bottom: 20px;">
                Grafik Penjualan Bulanan {{ $tahun }}
            </h3>

            <div style="position: relative; height: 350px;">
                <canvas
                    id="salesChart"
                    data-labels="{{ json_encode(array_column($laporanBulanan, 'nama_bulan')) }}"
                    data-values="{{ json_encode(array_column($laporanBulanan, 'total')) }}">
                </canvas>
            </div>
        </div>


        <div class="section">
            <h3>Rekap Penjualan Bulanan {{ $tahun }}</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($laporanBulanan as $laporan)
                        <tr>
                            <td>{{ $laporan['nama_bulan'] }}</td>
                            <td>
                                Rp {{ number_format($laporan['total'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section" style="margin-top: 25px;">
            <h3>Detail Transaksi</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>{{ $order->paid_at->format('d-m-Y H:i') }}</td>
                            <td>
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center;">
                                Belum ada transaksi pada tahun ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const canvas = document.getElementById('salesChart');
        const labels = JSON.parse(canvas.dataset.labels);
        const values = JSON.parse(canvas.dataset.values);

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: values,
                    backgroundColor: '#222',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>