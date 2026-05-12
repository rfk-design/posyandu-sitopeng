<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex align-items-center">
            <a href="{{ route('balita.index') }}" class="btn btn-light rounded-circle shadow-sm me-4" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold text-dark mb-0">Ubah Data Balita</h4>
                <p class="text-muted mb-0 small">Perbarui informasi balita di bawah ini.</p>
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
            <form action="{{ route('balita.update', $balita->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">NIK Balita</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik', $balita->nik) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap Balita</label>
                    <input type="text" name="nama_balita" class="form-control" value="{{ old('nama_balita', $balita->nama_balita) }}" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir', $balita->tgl_lahir) }}" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" {{ old('jenis_kelamin', $balita->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin', $balita->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Orang Tua</label>
                    <input type="text" name="nama_ortu" class="form-control" value="{{ old('nama_ortu', $balita->nama_ortu) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Alamat RT</label>
                    <input type="text" name="alamat_rt" class="form-control" value="{{ old('alamat_rt', $balita->alamat_rt) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">No. HP Orang Tua</label>
                    <input type="text" name="no_hp_ortu" class="form-control" value="{{ old('no_hp_ortu', $balita->no_hp_ortu) }}" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">BB Lahir (kg)</label>
                        <input type="number" step="0.01" min="0" name="bb_lahir" class="form-control" value="{{ old('bb_lahir', $balita->bb_lahir) }}" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">PB Lahir (cm)</label>
                        <input type="number" step="0.01" min="0" name="pb_lahir" class="form-control" value="{{ old('pb_lahir', $balita->pb_lahir) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Status Ekonomi</label>
                    <select name="status_ekonomi" class="form-select" required>
                        <option value="Nongakin" {{ old('status_ekonomi', $balita->status_ekonomi) == 'Nongakin' ? 'selected' : '' }}>Non-Gakin</option>
                        <option value="Gakin" {{ old('status_ekonomi', $balita->status_ekonomi) == 'Gakin' ? 'selected' : '' }}>Gakin</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Tanggal Terdaftar di Posyandu</label>
                    <input type="date" name="tanggal_daftar" class="form-control" value="{{ old('tanggal_daftar', $balita->tanggal_daftar) }}" required>
                    <small class="text-muted">Gunakan tanggal pendaftaran asli dari buku manual.</small>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('balita.index') }}" class="btn btn-light btn-lg flex-fill rounded-pill shadow-sm fw-bold">Batal</a>
                    <button type="submit" class="btn btn-primary btn-lg flex-fill rounded-pill shadow-sm fw-bold">
                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
