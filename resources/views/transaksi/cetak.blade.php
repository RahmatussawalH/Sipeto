<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Penjualan - {{ $transaksi->kode_transaksi }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            width: 20cm;
            height: 14cm;
            margin: 0 auto;
            padding: 10px;
            font-size: 11px;
            line-height: 1.4;
            background: white;
        }
        @media print {
            body {
                width: 20cm;
                height: 14cm;
                padding: 5px;
                margin: 0;
                background: white;
            }
        }
        .receipt {
            background: white;
            border: 2px solid #2c3e50;
            padding: 8px;
        }
        .header {
            text-align: center;
            padding-bottom: 8px;
            border-bottom: 2px solid #2c3e50;
        }
        .company-name {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 2px;
            color: #2c3e50;
        }
        .company-detail {
            font-size: 9px;
            margin-bottom: 1px;
            color: #34495e;
        }
        .receipt-title {
            font-size: 13px;
            font-weight: bold;
            margin: 8px 0 2px 0;
            color: #2c3e50;
        }
        .receipt-subtitle {
            font-size: 10px;
            color: #555;
        }
        .content {
            padding: 8px 0;
        }
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 8px;
            margin-bottom: 8px;
            padding: 6px;
            background: #ecf0f1;
            border-left: 3px solid #3498db;
            font-size: 10px;
        }
        .info-item {
            font-size: 10px;
        }
        .info-label {
            font-weight: bold;
            color: #2c3e50;
            font-size: 9px;
        }
        .info-value {
            color: #333;
            font-size: 10px;
            word-wrap: break-word;
        }
        .divider {
            height: 1px;
            background: #2c3e50;
            margin: 6px 0;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
            font-size: 10px;
        }
        .items-table th {
            background: #34495e;
            color: white;
            padding: 4px 4px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            border-bottom: 2px solid #2c3e50;
        }
        .items-table td {
            border-bottom: 1px solid #bdc3c7;
            padding: 4px 4px;
            font-size: 10px;
        }
        .items-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .summary {
            margin: 6px 0;
            padding: 6px;
            background: #ecf0f1;
            border-left: 3px solid #e74c3c;
        }
        .summary-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 4px;
            font-size: 10px;
        }
        .summary-label {
            font-weight: 600;
            color: #2c3e50;
        }
        .summary-value {
            text-align: right;
            color: #333;
        }
        .total-section {
            background: #34495e;
            color: white;
            padding: 8px 6px;
            margin: 6px 0;
            border: 2px solid #2c3e50;
        }
        .total-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .total-label {
            font-weight: bold;
            font-size: 12px;
        }
        .total-value {
            text-align: right;
            font-weight: bold;
            font-size: 12px;
        }
        .footer {
            padding: 8px 0;
            margin-top: 6px;
            border-top: 2px solid #2c3e50;
            font-size: 10px;
        }
        .footer-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 8px;
        }
        .footer-left, .footer-right {
            font-size: 10px;
        }
        .footer-left p {
            margin-bottom: 4px;
            color: #333;
            font-weight: 500;
        }
        .footer-right {
            text-align: right;
        }
        .footer-right p {
            margin-bottom: 4px;
            color: #333;
            font-weight: 500;
        }
        .signature-space {
            height: 30px;
            margin-bottom: 4px;
            border-top: 1px solid #555;
        }
        .signature-label {
            font-size: 10px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <div class="company-name">FOURA FOTOCOPY</div>
            <div class="company-detail">Jl. Sukadiri Klp. 2</div>
            <div class="company-detail">HP. 085888609864</div>
        </div>

        <!-- Title -->
        <div style="text-align: center; padding: 6px 0; border-bottom: 1px solid #2c3e50;">
            <div class="receipt-title">NOTA PENJUALAN</div>
            <div class="receipt-subtitle">Sistem Penjualan Toko</div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Info Section -->
            <div class="info-section">
                <div class="info-item">
                    <div class="info-label">Tanggal :</div>
                    <div class="info-value">{{ $transaksi->tanggal->format('d M. Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Pembayaran :</div>
                    <div class="info-value">Cash</div>
                </div>
                <div class="info-item">
                    <div class="info-label">No Nota :</div>
                    <div class="info-value" style="color: #e74c3c; font-weight: bold;">{{ $transaksi->kode_transaksi }}</div>
                </div>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Item</th>
                        <th style="width: 15%; text-align: center;">Qty</th>
                        <th style="width: 22%; text-align: right;">Harga</th>
                        <th style="width: 23%; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->detailTransaksi as $detail)
                    <tr>
                        <td style="font-size: 9px;">{{ $detail->barang->nama_barang }}</td>
                        <td class="center">{{ $detail->jumlah }}</td>
                        <td class="right">Rp {{ number_format($detail->barang->harga_jual, 0, ',', '.') }}</td>
                        <td class="right" style="font-weight: bold;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Summary and Total Section -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 8px 0;">
                <!-- Terbilang (Left) -->
                <div class="summary">
                    <div class="summary-row">
                        <div class="summary-label">Terbilang :</div>
                        <div class="summary-value" id="terbilangText"></div>
                    </div>
                </div>

                <!-- Total (Right) -->
                <div class="total-section">
                    <div class="total-row">
                        <div class="total-label">Total :</div>
                        <div class="total-value">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="footer">
                <div class="footer-section">
                    <div class="footer-left">
                        <p style="margin-bottom: 20px;">Terima Kasih</p>
                        <p>Atas Kunjungan Anda</p>
                    </div>
                    <div class="footer-right">
                        <p>Hormat kami,</p>
                        <div class="signature-space"></div>
                        <div class="signature-label">{{ $transaksi->kasir }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi konversi angka ke terbilang (kata-kata dalam Bahasa Indonesia)
        function numberToWords(num) {
            const ones = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan'];
            const teens = ['Sepuluh', 'Sebelas', 'Dua Belas', 'Tiga Belas', 'Empat Belas', 'Lima Belas', 'Enam Belas', 'Tujuh Belas', 'Delapan Belas', 'Sembilan Belas'];
            const tens = ['', '', 'Dua Puluh', 'Tiga Puluh', 'Empat Puluh', 'Lima Puluh', 'Enam Puluh', 'Tujuh Puluh', 'Delapan Puluh', 'Sembilan Puluh'];
            const scales = ['', 'Ribu', 'Juta', 'Miliar', 'Triliun'];

            if (num === 0) return 'Nol';

            let parts = [];
            let scaleIndex = 0;

            while (num > 0 && scaleIndex < scales.length) {
                let part = num % 1000;
                if (part !== 0) {
                    let words = convertHundreds(part, ones, teens, tens);
                    if (scales[scaleIndex]) {
                        words += ' ' + scales[scaleIndex];
                    }
                    parts.unshift(words);
                }
                num = Math.floor(num / 1000);
                scaleIndex++;
            }

            return parts.join(' ');
        }

        function convertHundreds(num, ones, teens, tens) {
            let result = '';

            // Ratusan
            let hundreds = Math.floor(num / 100);
            if (hundreds > 0) {
                result += (hundreds === 1 ? 'Seratus' : ones[hundreds] + ' Ratus');
                if (num % 100 > 0) result += ' ';
            }

            // Puluhan dan Satuan
            num = num % 100;
            if (num >= 10 && num < 20) {
                result += teens[num - 10];
            } else {
                let ten = Math.floor(num / 10);
                let one = num % 10;
                if (ten > 0) {
                    result += tens[ten];
                    if (one > 0) result += ' ';
                }
                if (one > 0) {
                    result += ones[one];
                }
            }

            return result;
        }

        // Ambil total dari halaman dan tampilkan dalam terbilang
        window.addEventListener('load', function() {
            const totalText = document.querySelector('.total-value').textContent;
            const totalNumber = parseInt(totalText.replace(/\D/g, ''));

            if (totalNumber > 0) {
                const terbilang = numberToWords(totalNumber) + ' Rupiah';
                document.getElementById('terbilangText').textContent = terbilang;
            }
        });
    </script>
</body>
</html>
