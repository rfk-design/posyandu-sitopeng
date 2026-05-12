<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-bullhorn fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Ubah Pengumuman</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Perbarui informasi pada papan pengumuman.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('pengumuman.update', $pengumuman->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Pengumuman <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $pengumuman->judul) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Kegiatan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ old('tanggal_kegiatan', $pengumuman->tanggal_kegiatan) }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Isi Pengumuman <span class="text-danger">*</span></label>
                    <textarea name="isi" class="form-control" rows="5" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-warning rounded-pill shadow-sm fw-bold px-5 py-2 text-dark">
                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
