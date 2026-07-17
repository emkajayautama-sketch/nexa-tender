<div class="page-title">Sistem Informasi Kinerja Penyedia</div>

<div class="alert-info">
    <h4><i class="fas fa-info-circle"></i> Informasi</h4>
    <ol>
        <li>Selamat datang di portal kualifikasi tender perusahaan.</li>
        <li>Pastikan semua data identitas, perizinan, pajak, dan pengalaman telah diisi dan diverifikasi.</li>
        <li>Data yang telah diverifikasi tidak dapat diubah tanpa persetujuan panitia pengadaan.</li>
    </ol>
</div>

<style>
    .modules-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .module-card {
        background: white;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border: 1px solid var(--border-color);
        transition: all 0.3s;
        border-top: 4px solid var(--primary);
    }
    
    .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .module-card h3 {
        font-size: 18px;
        margin-bottom: 12px;
        color: var(--primary);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .module-card p {
        color: var(--text-gray);
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 20px;
        min-height: 42px;
    }
</style>

<div class="modules-grid">
    <div class="module-card">
        <h3><i class="fas fa-building"></i> Identitas Perusahaan</h3>
        <p>Kelola data perusahaan, NPWP, NIB, dan informasi direktur perusahaan Anda.</p>
        <a href="/companies" class="btn-action">Kelola Identitas <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="module-card">
        <h3><i class="fas fa-file-contract"></i> Akta / Izin Usaha</h3>
        <p>Kelola surat pernyataan, akta, dan dokumen resmi yang diperlukan.</p>
        <a href="/statements" class="btn-action">Kelola Dokumen <i class="fas fa-arrow-right"></i></a>
    </div>
    
    <div class="module-card">
        <h3><i class="fas fa-users"></i> SDM / Manajerial</h3>
        <p>Kelola data personel, keahlian, sertifikat, dan pengalaman kerja.</p>
        <a href="/personnels" class="btn-action">Kelola SDM <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="module-card">
        <h3><i class="fas fa-briefcase"></i> Pengalaman Kerja</h3>
        <p>Catat dan kelola proyek yang telah dikerjakan perusahaan Anda.</p>
        <a href="/work-experiences" class="btn-action">Kelola Pengalaman <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="module-card">
        <h3><i class="fas fa-tools"></i> Peralatan</h3>
        <p>Kelola aset alat dan peralatan yang dimiliki perusahaan.</p>
        <a href="/equipments" class="btn-action">Kelola Peralatan <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="module-card">
        <h3><i class="fas fa-calculator"></i> Pajak / Finansial</h3>
        <p>Kelola data keuangan dan laporan pajak tahunan perusahaan Anda.</p>
        <a href="/financials" class="btn-action">Kelola Finansial <i class="fas fa-arrow-right"></i></a>
    </div>
    
    <div class="module-card">
        <h3><i class="fas fa-star"></i> Penilaian Tender</h3>
        <p>Kelola paket tender, nilai, dan kategori tender yang tersedia.</p>
        <a href="/tender-packages" class="btn-action">Lihat Penilaian <i class="fas fa-arrow-right"></i></a>
    </div>
</div>
