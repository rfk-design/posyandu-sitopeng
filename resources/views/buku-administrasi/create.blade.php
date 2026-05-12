<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('buku-administrasi.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-book fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Tambah Data Buku Administrasi</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Catat data bayi dan riwayat imunisasi dasar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('buku-administrasi.store') }}" method="POST">
        @csrf
        
        <!-- Section 1: Data Identitas -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-id-card me-2"></i>Data Identitas Bayi</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap Bayi</label>
                        <input type="text" name="nama_bayi" class="form-control rounded-3" required placeholder="Contoh: Ahmad Zaki">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Orang Tua (Ayah/Ibu)</label>
                        <input type="text" name="nama_ortu" class="form-control rounded-3" required placeholder="Contoh: Budi Sudarsono">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIK Bayi (Jika ada)</label>
                        <input type="text" name="nik" class="form-control rounded-3" placeholder="NIK 16 Digit">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="lp" class="form-select rounded-3" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control rounded-3" rows="2" placeholder="Contoh: RT 01 RW 02 Desa Cempaka II"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Riwayat Imunisasi -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold text-success mb-0"><i class="fa-solid fa-syringe me-2"></i>Riwayat Tanggal Imunisasi</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <!-- Kelompok Dasar -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Hb0 (0-7 Hari)</label>
                        <input type="date" name="hb0" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">BCG (1 Bulan)</label>
                        <input type="date" name="bcg" class="form-control form-control-sm rounded-3">
                    </div>
                    
                    <!-- DPT -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">DPT 1</label>
                        <input type="date" name="dpt1" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">DPT 2</label>
                        <input type="date" name="dpt2" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">DPT 3</label>
                        <input type="date" name="dpt3" class="form-control form-control-sm rounded-3">
                    </div>

                    <!-- Polio -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 1</label>
                        <input type="date" name="polio1" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 2</label>
                        <input type="date" name="polio2" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 3</label>
                        <input type="date" name="polio3" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 4</label>
                        <input type="date" name="polio4" class="form-control form-control-sm rounded-3">
                    </div>

                    <!-- PCV -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PCV 1</label>
                        <input type="date" name="pcv1" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PCV 2</label>
                        <input type="date" name="pcv2" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PCV 3</label>
                        <input type="date" name="pcv3" class="form-control form-control-sm rounded-3">
                    </div>

                    <!-- IPV -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">IPV 1</label>
                        <input type="date" name="ipv1" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">IPV 2</label>
                        <input type="date" name="ipv2" class="form-control form-control-sm rounded-3">
                    </div>

                    <!-- Rotavirus -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Rotavirus 1</label>
                        <input type="date" name="rv1" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Rotavirus 2</label>
                        <input type="date" name="rv2" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Rotavirus 3</label>
                        <input type="date" name="rv3" class="form-control form-control-sm rounded-3">
                    </div>

                    <!-- MR -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">MR 1 (Campak)</label>
                        <input type="date" name="mr1" class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">MR 2</label>
                        <input type="date" name="mr2" class="form-control form-control-sm rounded-3">
                    </div>

                    <!-- Sertifikat & Ket -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status Sertifikat</label>
                        <input type="text" name="sertifikat" class="form-control form-control-sm rounded-3" placeholder="Contoh: Sudah Diberikan / Belum">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Keterangan Tambahan</label>
                        <input type="text" name="keterangan" class="form-control form-control-sm rounded-3">
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mb-5">
            <a href="{{ route('buku-administrasi.index') }}" class="btn btn-outline-secondary rounded-pill px-5 me-2">Batal</a>
            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">Simpan Data</button>
        </div>
    </form>
</x-app-layout>
