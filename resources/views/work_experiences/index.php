<div class="page-title">Pengalaman Kerja</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Silakan melakukan penambahan pengalaman kerja perusahaan.</li>
        <li>Saat ini sistem sedang melakukan proses pemadanan data. Proses pembuatan shortlist untuk kualifikasi tender akan menggunakan data pengalaman ini.</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/work-experiences/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Pengalaman</a>
</div>

<?php if (empty($experiences)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-briefcase" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada pengalaman kerja yang terdaftar.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Nama Proyek</th>
                    <th>Klien</th>
                    <th>Tipe</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($experiences as $idx => $experience): ?>
                    <?php $company = null; foreach ($companies as $c) { if ($c->id === $experience->company_id) { $company = $c; break; } } ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><?= htmlspecialchars($company->name ?? 'N/A') ?></td>
                        <td><strong><?= htmlspecialchars($experience->project_name) ?></strong></td>
                        <td><?= htmlspecialchars($experience->client_name) ?></td>
                        <td><?= htmlspecialchars($experience->project_type) ?></td>
                        <td><?= htmlspecialchars($experience->start_date) ?></td>
                        <td><?= htmlspecialchars($experience->end_date) ?></td>
                        <td>Rp <?= number_format((float)$experience->value, 0, ',', '.') ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/work-experiences/<?= $experience->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <form method="POST" action="/work-experiences/<?= $experience->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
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
