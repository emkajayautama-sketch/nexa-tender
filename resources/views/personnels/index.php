<div class="page-title">SDM / Manajerial</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Data SDM yang diinputkan akan diverifikasi oleh Pokja Pemilihan.</li>
        <li>Pastikan melampirkan ijazah dan sertifikat keahlian yang masih berlaku.</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/personnels/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Personel</a>
</div>

<?php if (empty($personnels)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-users" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada data personel. Silakan tambah data baru.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Pendidikan</th>
                    <th>Keahlian</th>
                    <th>Pengalaman</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnels as $idx => $personnel): ?>
                    <?php $company = null; foreach ($companies as $c) { if ($c->id === $personnel->company_id) { $company = $c; break; } } ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><?= htmlspecialchars($company->name ?? 'N/A') ?></td>
                        <td><strong><?= htmlspecialchars($personnel->name) ?></strong></td>
                        <td><?= htmlspecialchars($personnel->position) ?></td>
                        <td><?= htmlspecialchars($personnel->education) ?></td>
                        <td><span class="badge verified"><?= htmlspecialchars($personnel->specialty) ?></span></td>
                        <td><?= htmlspecialchars($personnel->experience_years) ?> Tahun</td>
                        <td><?= htmlspecialchars($personnel->email) ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/personnels/<?= $personnel->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <form method="POST" action="/personnels/<?= $personnel->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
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
