<!doctype html>
<html>
<head>
    <title>Surat Pernyataan - <?= htmlspecialchars($company->name ?? 'Perusahaan') ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            background: #e2e8f0; 
            color: #000;
        }
        
        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 10mm auto;
            border: 1px #D3D3D3 solid;
            border-radius: 5px;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Kop Surat Header */
        .kop-surat {
            width: 100%;
            margin-bottom: 20px;
            text-align: center;
        }

        .kop-surat img {
            max-height: 120px;
        }

        .kop-surat.pos-full img {
            width: 100%;
            max-height: none;
            height: auto;
        }

        .kop-surat.pos-left { text-align: left; }
        .kop-surat.pos-center { text-align: center; }
        .kop-surat.pos-right { text-align: right; }

        .surat-title {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
            font-size: 16px;
        }
        .surat-number {
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .content {
            font-size: 14px;
            line-height: 1.5;
            text-align: justify;
        }

        .signature-section {
            margin-top: 50px;
            width: 100%;
        }

        .signature-box {
            float: right;
            text-align: center;
            width: 300px;
        }

        .actions {
            text-align: center;
            margin: 20px 0;
        }
        
        button {
            padding: 10px 20px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            margin: 0 5px;
        }
        button:hover { background: #2563eb; }
        .btn-back { background: #64748b; }
        .btn-back:hover { background: #475569; }

        @page {
            size: A4;
            margin: 0;
        }
        
        @media print {
            body { background: white; margin: 0; }
            .page {
                margin: 0;
                border: none;
                border-radius: 0;
                width: 100%;
                min-height: auto;
                box-shadow: none;
                padding: 20mm;
            }
            .actions { display: none; }
        }
    </style>
</head>
<body>

    <div class="actions">
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.history.back()" class="btn-back">← Kembali</button>
    </div>

    <div class="page">
        <!-- Header Kop Surat -->
        <?php if (!empty($company->header_image)): ?>
            <div class="kop-surat pos-<?= htmlspecialchars($company->header_position ?? 'center') ?>">
                <img src="<?= htmlspecialchars($company->header_image) ?>" alt="Kop Surat">
            </div>
            <?php if ($company->header_position !== 'full'): ?>
                <hr style="border: none; border-top: 3px solid #000; margin-bottom: 2px;">
                <hr style="border: none; border-top: 1px solid #000; margin-bottom: 20px;">
            <?php endif; ?>
        <?php endif; ?>

        <!-- Judul Surat -->
        <div class="surat-title">
            <?= htmlspecialchars(strtoupper($statement->statement_type)) ?>
        </div>
        <div class="surat-number">
            Nomor: <?= htmlspecialchars($statement->statement_number) ?>
        </div>

        <!-- Isi Surat -->
        <div class="content">
            <?= nl2br(htmlspecialchars($statement->content)) ?>
        </div>

        <!-- Tanda Tangan -->
        <div class="signature-section">
            <div class="signature-box">
                <p><?= htmlspecialchars($company->address ?? 'Kota') ?>, <?= htmlspecialchars($statement->statement_date) ?></p>
                <p><?= htmlspecialchars($company->name ?? '') ?></p>
                <br><br><br><br>
                <p style="font-weight: bold; text-decoration: underline;">
                    <?= htmlspecialchars($statement->signatory_name) ?>
                </p>
                <p><?= htmlspecialchars($statement->signatory_position) ?></p>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

</body>
</html>
