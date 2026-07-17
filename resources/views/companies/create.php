<div class="page-title">Tambah Identitas Perusahaan</div>

<form method="POST" action="/companies/store">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label for="name">Nama Perusahaan *</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="company_type">Jenis Perusahaan *</label>
            <select name="company_type" id="company_type" class="form-control" required>
                <option value="PT">PT (Perseroan Terbatas)</option>
                <option value="CV">CV (Comanditaire Vennootschap)</option>
                <option value="Firma">Firma</option>
                <option value="UMKM">UMKM</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="address">Alamat *</label>
        <textarea name="address" id="address" class="form-control" style="min-height: 100px; resize: vertical;" required></textarea>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="form-group">
            <label for="npwp">NPWP *</label>
            <input type="text" name="npwp" id="npwp" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="nib">NIB *</label>
            <input type="text" name="nib" id="nib" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label for="director_name">Nama Direktur *</label>
        <input type="text" name="director_name" id="director_name" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="phone">Telepon *</label>
        <input type="tel" name="phone" id="phone" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control">
            <option value="active">Aktif</option>
            <option value="inactive">Tidak Aktif</option>
        </select>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 30px;">
        <button type="submit" class="btn-action success"><i class="fas fa-save"></i> Simpan</button>
        <a href="/companies" class="btn-action" style="background: #e5e7eb; color: #374151;"><i class="fas fa-times"></i> Batal</a>
    </div>
</form>
