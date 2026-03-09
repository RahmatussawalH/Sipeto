<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', Arial, sans-serif;
            width: 10cm;
            height: 3.3cm;
            margin: 0 auto;
            padding: 4px;
            font-size: 11px;
            line-height: 1.3;
            background: white;
        }
        @media print {
            body {
                width: 10cm;
                height: 3.3cm;
                padding: 4px;
                margin: 0;
                background: white;
            }
        }
        .token-card {
            background: white;
            border: 2px solid #2c3e50;
            padding: 6px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 3px;
        }
        .company-name {
            font-size: 12px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 1px;
        }
        .company-subtitle {
            font-size: 9px;
            font-weight: bold;
            color: #34495e;
        }
        .content {
            flex: 1;
            padding: 3px 0;
        }
        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 8px;
            margin-bottom: 2px;
            font-size: 9px;
        }
        .info-row2 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 4px;
            margin-bottom: 2px;
            font-size: 9px;
        }
        .label {
            font-weight: bold;
            color: #2c3e50;
        }
        .value {
            color: #333;
        }
        .token-section {
            border-top: 2px solid #2c3e50;
            border-bottom: 2px solid #2c3e50;
            padding: 3px;
            text-align: center;
            background: #ecf0f1;
        }
        .token-label {
            font-size: 8px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 1px;
        }
        .token-number {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            letter-spacing: 4px;
            font-family: 'Arial', monospace;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="token-card">
        <!-- Header -->
        <div class="header">
            <div class="company-name">FOURA FOTOCOPY</div>
            <div class="company-subtitle">TOKEN LISTRIK</div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Info Section -->
            <div class="info-row">
                <div>
                    <span class="label">Nama Pelanggan :</span><br>
                    <span class="value">{{ $transaksi->nama }}</span>
                </div>
                <div style="text-align: center;">
                    <span class="label">KWH :</span><br>
                    <span class="value">{{ $transaksi->kwh }}</span>
                </div>
                <div style="text-align: right;">
                    <span class="label" style="text-align: right; display: block;">Total Pembayaran :</span>
                    <span class="value text-black" style="font-weight: bold;">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Token -->
        <div class="token-section">
            <div class="token-number">{{ preg_replace('/(.{4})/', '$1 ', trim($transaksi->token)) }}</div>
        </div>
    </div>
</body>
</html>
