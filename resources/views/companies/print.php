<!doctype html>
<html>
<head>
    <title>Cetak Data Perusahaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #667eea;
            font-size: 12px;
        }
        .print-date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 12px;
            color: #95a5a6;
        }
        .content {
            background: white;
            padding: 20px;
            border: 1px solid #ecf0f1;
            border-radius: 8px;
        }
        .field-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        .field-row:last-child {
            border-bottom: none;
        }
        .field-label {
            font-weight: 600;
            color: #2c3e50;
        }
        .field-value {
            color: #555;
        }
        .no-print {
            display: none;
        }
        @media print {
            body {
                padding: 0;
            }
            .print-button {
                display: none;
            }
        }
        .print-button {
            text-align: center;
            margin-top: 30px;
        }
        button {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        button:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Data Perusahaan</h1>
            <p>Sistem Kualifikasi Tender</p>
        </div>

        <div class="print-date">
            Dicetak pada: <?= date('d/m/Y H:i:s') ?>
        </div>

        <div class="content">
            <div class="field-row">
                <div class="field-label">Nama Perusahaan</div>
                <div class="field-value"><?= htmlspecialchars($company->name) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">Tipe Perusahaan</div>
                <div class="field-value"><?= htmlspecialchars($company->company_type) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">Alamat</div>
                <div class="field-value"><?= nl2br(htmlspecialchars($company->address)) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">NPWP</div>
                <div class="field-value"><?= htmlspecialchars($company->npwp) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">NIB</div>
                <div class="field-value"><?= htmlspecialchars($company->nib) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">Nama Direktur</div>
                <div class="field-value"><?= htmlspecialchars($company->director_name) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">Telepon</div>
                <div class="field-value"><?= htmlspecialchars($company->phone) ?></div>
            </div>

            <div class="field-row">
                <div class="field-label">Status</div>
                <div class="field-value"><strong><?= ucfirst($company->status) ?></strong></div>
            </div>
        </div>

        <div class="print-button">
            <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
            <button onclick="window.history.back()" style="background: #ecf0f1; color: #2c3e50; margin-left: 10px;">← Kembali</button>
        </div>
    </div>
</body>
</html>
