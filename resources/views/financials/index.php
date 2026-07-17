<div class="page-title">Laporan Pajak / Finansial</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Data Pajak yang sebelumnya diperlukan data input dari pelaku usaha, sekarang cukup menggunakan hasil pengecekan KSWP dari DJP online.</li>
        <li>Pastikan SPT Tahunan dan laporan keuangan sesuai dengan periode penilaian.</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/financials/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Finansial</a>
</div>

<?php if (empty($financials)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-file-invoice-dollar" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada data finansial yang terdaftar.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Tahun</th>
                    <th>Pendapatan</th>
                    <th>Biaya</th>
                    <th>Laba</th>
                    <th>Aset</th>
                    <th>Liabilitas</th>
                    <th>Ekuitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($financials as $idx => $financial): ?>
                    <?php $company = null; foreach ($companies as $c) { if ($c->id === $financial->company_id) { $company = $c; break; } } ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><?= htmlspecialchars($company->name ?? 'N/A') ?></td>
                        <td><strong><?= htmlspecialchars($financial->financial_year) ?></strong></td>
                        <td>Rp <?= number_format($financial->revenue, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($financial->cost, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($financial->profit, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($financial->assets, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($financial->liabilities, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($financial->equity, 0, ',', '.') ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/financials/<?= $financial->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <form method="POST" action="/financials/<?= $financial->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
                                    <button type="submit" class="btn-action danger" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
