<div class="page-title">Izin Usaha / Akta</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Data Akta Pendirian, Akta Perubahan, dan Surat Pernyataan dapat diunggah di sini.</li>
        <li>Tanda centang hijau menandakan bahwa data tersebut sudah diverifikasi.</li>
    </ol>
</div>

<div class="action-bar">
    <a href="/statements/create" class="btn-action success"><i class="fas fa-plus"></i> Tambah Dokumen</a>
</div>

<?php if (empty($statements)): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-gray);">
        <i class="fas fa-file-contract" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
        <p>Belum ada dokumen / akta yang terdaftar.</p>
    </div>
<?php else: ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Tipe Dokumen</th>
                    <th>Nomor Dokumen</th>
                    <th>Subjek / Keterangan</th>
                    <th>Tanggal Terbit</th>
                    <th>Penandatangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statements as $idx => $statement): ?>
                    <?php $company = null; foreach ($companies as $c) { if ($c->id === $statement->company_id) { $company = $c; break; } } ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><?= htmlspecialchars($company->name ?? 'N/A') ?></td>
                        <td><strong><?= htmlspecialchars($statement->statement_type) ?></strong></td>
                        <td><?= htmlspecialchars($statement->statement_number) ?></td>
                        <td><?= htmlspecialchars($statement->subject) ?></td>
                        <td><?= htmlspecialchars($statement->statement_date) ?></td>
                        <td><?= htmlspecialchars($statement->signatory_name) ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="/statements/<?= $statement->id ?>/edit" class="btn-action" style="padding: 4px 8px; font-size: 11px;"><i class="fas fa-edit"></i> Edit</a>
                                <form method="POST" action="/statements/<?= $statement->id ?>/delete" style="display: inline;" onsubmit="return confirm('Yakin ingin hapus?');">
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
