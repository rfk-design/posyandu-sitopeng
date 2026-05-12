<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('buku-administrasi.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-book fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Ubah Data Buku Administrasi</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Perbarui data identitas dan riwayat imunisasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('buku-administrasi.update', $administrasi->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Section 1: Data Identitas -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold text-primary mb-0"><i class="fa-solid fa-id-card me-2"></i>Data Identitas Bayi</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap Bayi</label>
                        <input type="text" name="nama_bayi" class="form-control rounded-3" value="{{ $administrasi->nama_bayi }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu" class="form-control rounded-3" value="{{ $administrasi->nama_ortu }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIK Bayi</label>
                        <input type="text" name="nik" class="form-control rounded-3" value="{{ $administrasi->nik }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control rounded-3" value="{{ $administrasi->tgl_lahir }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="lp" class="form-select rounded-3" required>
                            <option value="L" {{ $administrasi->lp == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $administrasi->lp == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control rounded-3" rows="2">{{ $administrasi->alamat }}</textarea>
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
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Hb0</label>
                        <input type="date" name="hb0" class="form-control form-control-sm rounded-3" value="{{ $administrasi->hb0 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">BCG</label>
                        <input type="date" name="bcg" class="form-control form-control-sm rounded-3" value="{{ $administrasi->bcg }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">DPT 1</label>
                        <input type="date" name="dpt1" class="form-control form-control-sm rounded-3" value="{{ $administrasi->dpt1 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">DPT 2</label>
                        <input type="date" name="dpt2" class="form-control form-control-sm rounded-3" value="{{ $administrasi->dpt2 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">DPT 3</label>
                        <input type="date" name="dpt3" class="form-control form-control-sm rounded-3" value="{{ $administrasi->dpt3 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 1</label>
                        <input type="date" name="polio1" class="form-control form-control-sm rounded-3" value="{{ $administrasi->polio1 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 2</label>
                        <input type="date" name="polio2" class="form-control form-control-sm rounded-3" value="{{ $administrasi->polio2 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 3</label>
                        <input type="date" name="polio3" class="form-control form-control-sm rounded-3" value="{{ $administrasi->polio3 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Polio 4</label>
                        <input type="date" name="polio4" class="form-control form-control-sm rounded-3" value="{{ $administrasi->polio4 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PCV 1</label>
                        <input type="date" name="pcv1" class="form-control form-control-sm rounded-3" value="{{ $administrasi->pcv1 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PCV 2</label>
                        <input type="date" name="pcv2" class="form-control form-control-sm rounded-3" value="{{ $administrasi->pcv2 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PCV 3</label>
                        <input type="date" name="pcv3" class="form-control form-control-sm rounded-3" value="{{ $administrasi->pcv3 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">IPV 1</label>
                        <input type="date" name="ipv1" class="form-control form-control-sm rounded-3" value="{{ $administrasi->ipv1 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">IPV 2</label>
                        <input type="date" name="ipv2" class="form-control form-control-sm rounded-3" value="{{ $administrasi->ipv2 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Rotavirus 1</label>
                        <input type="date" name="rv1" class="form-control form-control-sm rounded-3" value="{{ $administrasi->rv1 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Rotavirus 2</label>
                        <input type="date" name="rv2" class="form-control form-control-sm rounded-3" value="{{ $administrasi->rv2 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Rotavirus 3</label>
                        <input type="date" name="rv3" class="form-control form-control-sm rounded-3" value="{{ $administrasi->rv3 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">MR 1</label>
                        <input type="date" name="mr1" class="form-control form-control-sm rounded-3" value="{{ $administrasi->mr1 }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">MR 2</label>
                        <input type="date" name="mr2" class="form-control form-control-sm rounded-3" value="{{ $administrasi->mr2 }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status Sertifikat</label>
                        <input type="text" name="sertifikat" class="form-control form-control-sm rounded-3" value="{{ $administrasi->sertifikat }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Keterangan Tambahan</label>
                        <input type="text" name="keterangan" class="form-control form-control-sm rounded-3" value="{{ $administrasi->keterangan }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mb-5">
            <a href="{{ route('buku-administrasi.index') }}" class="btn btn-outline-secondary rounded-pill px-5 me-2">Batal</a>
            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">Simpan Perubahan</button>
        </div>
    </form>
</x-app-layout>
