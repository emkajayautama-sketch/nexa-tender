<div class="page-title">Edit Identitas Perusahaan</div>

<form method="POST" action="/companies/<?= $company->id ?>/update" enctype="multipart/form-data">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label for="name">Nama Perusahaan *</label>
            <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($company->name) ?>" required>
        </div>
        <div class="form-group">
            <label for="company_type">Tipe Perusahaan *</label>
            <select name="company_type" id="company_type" class="form-control" required>
                <option value="PT" <?= $company->company_type === 'PT' ? 'selected' : '' ?>>PT (Perseroan Terbatas)</option>
                <option value="CV" <?= $company->company_type === 'CV' ? 'selected' : '' ?>>CV (Commanditaire Vennootschap)</option>
                <option value="Koperasi" <?= $company->company_type === 'Koperasi' ? 'selected' : '' ?>>Koperasi</option>
                <option value="BUMN" <?= $company->company_type === 'BUMN' ? 'selected' : '' ?>>BUMN</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="address">Alamat *</label>
        <textarea name="address" id="address" class="form-control" style="min-height: 100px; resize: vertical;" required><?= htmlspecialchars($company->address) ?></textarea>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label for="npwp">NPWP *</label>
            <input type="text" name="npwp" id="npwp" class="form-control" value="<?= htmlspecialchars($company->npwp) ?>" required>
        </div>
        <div class="form-group">
            <label for="nib">NIB *</label>
            <input type="text" name="nib" id="nib" class="form-control" value="<?= htmlspecialchars($company->nib) ?>" required>
        </div>
    </div>

    <div class="form-group">
        <label for="director_name">Nama Direktur *</label>
        <input type="text" name="director_name" id="director_name" class="form-control" value="<?= htmlspecialchars($company->director_name) ?>" required>
    </div>

    <div class="form-group">
        <label for="phone">Telepon *</label>
        <input type="tel" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($company->phone) ?>" required>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control">
            <option value="active" <?= $company->status === 'active' ? 'selected' : '' ?>>Aktif</option>
            <option value="inactive" <?= $company->status === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>
    </div>

    <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">
    <h3 style="margin-bottom: 20px; color: #2c3e50;">Pengaturan Kop Surat (Untuk Cetak Pernyataan)</h3>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label for="header_image">Gambar Kop Surat (JPG/PNG)</label>
            <input type="file" name="header_image" id="header_image" class="form-control" accept="image/*">
            <?php if (!empty($company->header_image)): ?>
                <div style="margin-top: 10px;">
                    <img src="<?= htmlspecialchars($company->header_image) ?>" style="max-height: 80px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="header_position">Posisi Kop Surat</label>
            <select name="header_position" id="header_position" class="form-control">
                <option value="full" <?= $company->header_position === 'full' ? 'selected' : '' ?>>Penuh (Full Width)</option>
                <option value="left" <?= $company->header_position === 'left' ? 'selected' : '' ?>>Rata Kiri</option>
                <option value="center" <?= $company->header_position === 'center' ? 'selected' : '' ?>>Tengah (Center)</option>
                <option value="right" <?= $company->header_position === 'right' ? 'selected' : '' ?>>Rata Kanan</option>
            </select>
        </div>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 30px;">
        <button type="submit" class="btn-action success"><i class="fas fa-save"></i> Simpan Perubahan</button>
        <a href="/companies" class="btn-action" style="background: #e5e7eb; color: #374151;"><i class="fas fa-times"></i> Batal</a>
    </div>
</form>
