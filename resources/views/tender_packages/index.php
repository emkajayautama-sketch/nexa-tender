<div class="page-title">Penilaian / Paket Tender</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Data paket tender akan dievaluasi berdasarkan kriteria yang telah ditentukan.</li>
        <li>Jumlah paket yang sedang dikerjakan dapat mempengaruhi nilai sisa kemampuan nyata (SKN).</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/tender-packages/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Paket Tender</a>
</div>

<?php if (empty($packages)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-box" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada paket tender yang terdaftar.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Paket</th>
                    <th>Institusi</th>
                    <th>Kategori</th>
                    <th>Nilai Paket</th>
                    <th>Tanggal Buka</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages as $idx => $package): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><strong><?= htmlspecialchars($package->package_name) ?></strong></td>
                        <td><?= htmlspecialchars($package->institution) ?></td>
                        <td><?= htmlspecialchars($package->category) ?></td>
                        <td>Rp <?= number_format($package->package_value, 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($package->opening_date) ?></td>
                        <td>
                            <?php if(strtolower($package->status) == 'aktif' || strtolower($package->status) == 'buka'): ?>
                                <span class="badge verified"><?= ucfirst($package->status) ?></span>
                            <?php else: ?>
                                <span class="badge unverified"><?= ucfirst($package->status) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/tender-packages/<?= $package->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <form method="POST" action="/tender-packages/<?= $package->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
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
