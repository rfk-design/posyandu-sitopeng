<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('ibu.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-person-pregnant fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Ubah Master Data Ibu</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Perbarui biodata statis ibu terdaftar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('ibu.update', $ibu->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">NIK <span class="text-danger">*</span></label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik', $ibu->nik) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Lengkap Ibu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $ibu->nama_ibu) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Suami</label>
                        <input type="text" name="nama_suami" class="form-control" value="{{ old('nama_suami', $ibu->nama_suami) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Umur <span class="text-danger">*</span></label>
                        <input type="number" name="umur" class="form-control" value="{{ old('umur', $ibu->umur) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">RT <span class="text-danger">*</span></label>
                        <input type="text" name="rt" class="form-control" value="{{ old('rt', $ibu->rt) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status Ibu</label>
                        <input type="text" name="status" class="form-control" list="status-list" value="{{ old('status', $ibu->status) }}" placeholder="Pilih atau ketik status baru...">
                        <datalist id="status-list">
                            <option value="Hamil">
                            <option value="Menyusui">
                            <option value="Nifas">
                            <option value="WUS">
                            <option value="PUS">
                        </datalist>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $ibu->alamat) }}</textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-warning rounded-pill px-5 py-2 text-dark fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
