<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Hampir Habis</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
            max-width: 80mm;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 10px;
            margin-bottom: 3px;
        }
        .date {
            font-size: 10px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 3px;
            text-align: left;
            font-size: 10px;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
            font-size: 10px;
        }
        .status-low {
            background-color: #fff3cd;
        }
        .status-critical {
            background-color: #f8d7da;
        }
        @media print {
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SIPETO</div>
        <div class="subtitle">Sistem Point of Sale Toko</div>
        <div class="subtitle">Laporan Barang Hampir Habis</div>
        <div class="date">Tanggal: {{ date('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 20%;">Kode</th>
                <th style="width: 35%;">Nama</th>
                <th style="width: 15%;">Jenis</th>
                <th style="width: 12%;">Stok</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangHampirHabis as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->jenis_barang }}</td>
                <td>{{ $item->stok }}</td>
                <td>
                    @if($item->jenis_barang == 'ATK' && $item->stok < 5)
                        Dibeli
                    @elseif($item->jenis_barang == 'Buku' && $item->stok < 2)
                        Segera
                    @elseif($item->jenis_barang == 'Kertas' && $item->stok < 25)
                        Dibeli
                    @elseif($item->jenis_barang == 'Lem Perekat' && $item->stok == 1)
                        Segera
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada barang yang hampir habis</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 15px; font-size: 10px;">
        <strong>Kriteria Barang Hampir Habis:</strong><br>
        • ATK: Stok < 5<br>
        • Buku: Stok < 2<br>
        • Kertas: Stok < 25<br>
        • Lem Perekat: Stok = 1
    </div>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
