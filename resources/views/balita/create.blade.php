<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex align-items-center">
            <a href="{{ route('balita.index') }}" class="btn btn-light rounded-circle shadow-sm me-4" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold text-dark mb-0">Tambah Data Balita</h4>
                <p class="text-muted mb-0 small">Masukkan informasi detail balita baru ke dalam sistem.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('balita.store') }}" method="POST" id="formBalita">
                @csrf
                
                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-child me-2"></i>Identitas Balita</h6>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">NIK Balita <span class="text-danger">*</span></label>
                        <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}" placeholder="16 Digit NIK" required maxlength="16">
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Lengkap Balita <span class="text-danger">*</span></label>
                        <input type="text" name="nama_balita" class="form-control @error('nama_balita') is-invalid @enderror" value="{{ old('nama_balita') }}" placeholder="Masukkan nama lengkap balita" required>
                        @error('nama_balita') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_lahir" class="form-control @error('tgl_lahir') is-invalid @enderror" value="{{ old('tgl_lahir') }}" required>
                        @error('tgl_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-users me-2"></i>Informasi Keluarga</h6>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Orang Tua <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ortu" class="form-control @error('nama_ortu') is-invalid @enderror" value="{{ old('nama_ortu') }}" placeholder="Nama Ibu/Ayah" required>
                        @error('nama_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">No. HP Orang Tua <span class="text-danger">*</span></label>
                        <input type="text" name="no_hp_ortu" class="form-control @error('no_hp_ortu') is-invalid @enderror" value="{{ old('no_hp_ortu') }}" placeholder="Contoh: 08123456789" required>
                        @error('no_hp_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Alamat RT <span class="text-danger">*</span></label>
                        <input type="text" name="alamat_rt" class="form-control @error('alamat_rt') is-invalid @enderror" value="{{ old('alamat_rt') }}" placeholder="Contoh: RT 01/RW 02" required>
                        @error('alamat_rt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status Ekonomi Keluarga <span class="text-danger">*</span></label>
                        <select name="status_ekonomi" class="form-select @error('status_ekonomi') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="Nongakin" {{ old('status_ekonomi') == 'Nongakin' ? 'selected' : '' }}>Keluarga Mampu (Nongakin)</option>
                            <option value="Gakin" {{ old('status_ekonomi') == 'Gakin' ? 'selected' : '' }}>Keluarga Miskin (Gakin)</option>
                        </select>
                        @error('status_ekonomi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Terdaftar di Posyandu <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_daftar" class="form-control @error('tanggal_daftar') is-invalid @enderror" value="{{ old('tanggal_daftar', date('Y-m-d')) }}" required>
                        @error('tanggal_daftar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Ubah ke tanggal lama jika memasukkan data balita dari buku manual.</small>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-weight-scale me-2"></i>Data Kelahiran</h6>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Berat Badan Lahir (kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="bb_lahir" class="form-control @error('bb_lahir') is-invalid @enderror" value="{{ old('bb_lahir') }}" placeholder="0.00" required>
                        @error('bb_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Panjang Badan Lahir (cm) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="pb_lahir" class="form-control @error('pb_lahir') is-invalid @enderror" value="{{ old('pb_lahir') }}" placeholder="0.00" required>
                        @error('pb_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <button type="submit" id="btnSubmit" class="btn btn-primary rounded-pill shadow-sm fw-bold px-5 py-2">
                        <i class="fa-solid fa-save me-2"></i> Simpan Data Balita
                    </button>
                    <button type="reset" class="btn btn-light rounded-pill shadow-sm fw-bold px-4 py-2">
                        Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('formBalita').addEventListener('submit', function() {
            var btn = document.getElementById('btnSubmit');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Menyimpan...';
        });
    </script>
        </div>
    </div>
</x-app-layout>
