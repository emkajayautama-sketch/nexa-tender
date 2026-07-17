<div class="page-title">Identitas Perusahaan</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Data Perusahaan bisa diedit, tetapi ketika edit, akan mengubah sumber data yang digunakan.</li>
        <li>Pastikan nama perusahaan, NPWP, dan NIB sesuai dengan dokumen resmi yang diterbitkan pemerintah.</li>
        <li>Status "Aktif" menandakan bahwa perusahaan siap mengikuti kualifikasi tender.</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/companies/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Perusahaan</a>
</div>

<?php if (empty($companies)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-box-open" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada data identitas perusahaan. Silakan tambah data baru.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perusahaan</th>
                    <th>Jenis</th>
                    <th>Direktur</th>
                    <th>NPWP</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $idx => $company): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><strong><?= htmlspecialchars($company->name) ?></strong></td>
                        <td><?= htmlspecialchars($company->company_type) ?></td>
                        <td><?= htmlspecialchars($company->director_name) ?></td>
                        <td><?= htmlspecialchars($company->npwp) ?></td>
                        <td><?= htmlspecialchars($company->phone) ?></td>
                        <td>
                            <?php if(strtolower($company->status) == 'aktif'): ?>
                                <span class="badge verified"><i class="fas fa-check"></i> Aktif</span>
                            <?php else: ?>
                                <span class="badge unverified"><?= ucfirst($company->status) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/companies/<?= $company->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <a href="/companies/<?= $company->id ?>/print" target="_blank" class="btn-action success" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-print"></i> Cetak</a>
                                <form method="POST" action="/companies/<?= $company->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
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
