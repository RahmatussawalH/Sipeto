    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Struk PDAM - {{ $transaksi->id }}</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Courier New', monospace;
                width: 100%;
                max-width: 400px;
                margin: 0 auto;
                padding: 10px;
                font-size: 12px;
            }
            @media (max-width: 480px) {
                body {
                    font-size: 11px;
                    max-width: 100%;
                    padding: 8px;
                }
            }
            .center {
                text-align: center;
            }
            .right {
                text-align: right;
            }
            .bold {
                font-weight: bold;
            }
            h2 {
                margin-bottom: 5px;
                font-size: 16px;
            }
            @media (max-width: 480px) {
                h2 {
                    font-size: 14px;
                }
            }
            p, div {
                margin: 4px 0;
                line-height: 1.4;
            }
            .info-line {
                display: flex;
                justify-content: space-between;
                font-size: 11px;
            }
            @media (max-width: 480px) {
                .info-line {
                    font-size: 10px;
                }
            }
            hr {
                border: none;
                border-top: 1px solid #000;
                margin: 10px 0;
            }
            .total-section {
                margin: 10px 0;
                padding: 10px 0;
                border-top: 1px dashed #000;
                border-bottom: 1px dashed #000;
            }
            .total-line {
                display: flex;
                justify-content: space-between;
                font-weight: bold;
                margin: 5px 0;
            }
        </style>
    </head>
    <body onload="window.print()">
        <div class="center bold">
            <img src="/logo_PDAM.png" alt="Logo PDAM" style="width: 50px; height: auto; margin-bottom: 10px;">
            <h2>PEMBAYARAN PDAM</h2>
            <p class="text-sm">Dibayar ke PDAM Melalui GOPAY</p>
        </div>

        <hr>

        <div class="center" style="margin-bottom: 10px;">
            <p style="margin: 2px 0;">Status: <strong>BERHASIL</strong></p>
        </div>

        <hr>

        <div>
            <div class="info-line">
                <span>Tanggal :</span>
                <span>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}</span>
            </div>
            <div class="info-line">
                <span>ID Referensi :</span>
                <span>{{ $transaksi->no_ref }}</span>
            </div>
            <div class="info-line">
                <span>ID PELANGGAN :</span>
                <span> {{ $transaksi->id_pelanggan }}</span>
            </div>
            <div class="info-line">
                <span>NAMA :</span>
                <span>{{ $transaksi->nama }}</span>
            </div>
            <div class="info-line">
                <span>ALAMAT :</span>
                <span>{{ $transaksi->alamat ?? '-' }}</span>
            </div>
            <div class="info-line">
                <span>PERIODE :</span>
                <span>{{ $transaksi->periode }}</span>
            </div>
        </div>

        <hr>

        <div>
            <div class="info-line">
                <span>Meter Sebelumnya :</span>
                <span>{{ $transaksi->meter_sebelumnya }}</span>
            </div>
            <div class="info-line">
                <span>Meter Kini :</span>
                <span>{{ $transaksi->meter_kini }}</span>
            </div>
            <div class="info-line">
                <span>Pemakaian :</span>
                <span>{{ $transaksi->pemakaian }} m³</span>
            </div>
        </div>

        <hr>

        <div>
            <div class="info-line">
                <span>Jumlah Tagihan</span>
                <span>Rp {{ number_format($transaksi->jumlah_tagihan, 0, ',', '.') }}</span>
            </div>
            <div class="info-line">
                <span>Biaya Admin</span>
                <span>Rp {{ number_format($transaksi->biaya_admin, 0, ',', '.') }}</span>
            </div>
            <div class="info-line">
                <span>Biaya Layanan</span>
                <span>Rp {{ number_format($transaksi->biaya_layanan, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="total-section">
            <div class="total-line">
                <span>TOTAL PEMBAYARAN</span>
                <span>Rp {{ number_format($transaksi->total_pembayaran, 0, ',', '.') }}</span>
            </div>
        </div>

        <hr>

        <div class="center" style="margin-top: 10px; font-size: 10px;">
            <p>Struk ini merupakan bukti</p>
            <p>pembayaran yang sah</p>
        </div>
    </body>
    </html>
