<div class="page-title">Peralatan</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Data peralatan yang diinputkan akan diverifikasi oleh Pokja Pemilihan.</li>
        <li>Pastikan melampirkan bukti kepemilikan atau surat dukungan/sewa yang sah.</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/equipments/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Alat</a>
</div>

<?php if (empty($equipments)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-tools" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada data peralatan. Silakan tambah data baru.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Nama Alat</th>
                    <th>Tipe</th>
                    <th>Kuantitas</th>
                    <th>Unit</th>
                    <th>Tahun</th>
                    <th>Kondisi</th>
                    <th>Kepemilikan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipments as $idx => $equipment): ?>
                    <?php $company = null; foreach ($companies as $c) { if ($c->id === $equipment->company_id) { $company = $c; break; } } ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><?= htmlspecialchars($company->name ?? 'N/A') ?></td>
                        <td><strong><?= htmlspecialchars($equipment->equipment_name) ?></strong></td>
                        <td><?= htmlspecialchars($equipment->equipment_type) ?></td>
                        <td><?= htmlspecialchars($equipment->quantity) ?></td>
                        <td><?= htmlspecialchars($equipment->unit) ?></td>
                        <td><?= htmlspecialchars($equipment->year_acquired) ?></td>
                        <td><?= htmlspecialchars($equipment->condition) ?></td>
                        <td><span class="badge verified"><?= htmlspecialchars($equipment->owner_type) ?></span></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/equipments/<?= $equipment->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <form method="POST" action="/equipments/<?= $equipment->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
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
