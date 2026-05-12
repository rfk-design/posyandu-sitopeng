<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-secondary bg-opacity-10 text-secondary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-gear fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Pengaturan Posyandu</h4>
                    <p class="text-gray-500 mb-0 small">Konfigurasi profil untuk keperluan cetak laporan resmi.</p>
                </div>
            </div>
        </div>
    </div>



    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('pengaturan.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Posyandu <span class="text-danger">*</span></label>
                    <input type="text" name="nama_posyandu" class="form-control" value="{{ old('nama_posyandu', $pengaturan->nama_posyandu) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Kelurahan <span class="text-danger">*</span></label>
                    <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan', $pengaturan->kelurahan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Petugas Pembina <span class="text-danger">*</span></label>
                    <input type="text" name="petugas_pembina" class="form-control" value="{{ old('petugas_pembina', $pengaturan->petugas_pembina) }}" required>
                    <small class="text-muted">Nama Bidan atau petugas puskesmas pembina posyandu.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Ketua Posyandu <span class="text-danger">*</span></label>
                    <input type="text" name="ketua_posyandu" class="form-control" value="{{ old('ketua_posyandu', $pengaturan->ketua_posyandu) }}" required>
                    <small class="text-muted">Nama yang akan menandatangani laporan bulanan.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Jumlah Kader Bertugas <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah_kader_manual" class="form-control" value="{{ old('jumlah_kader_manual', $pengaturan->jumlah_kader_manual) }}" min="0" required>
                    <small class="text-muted">Jumlah kader yang akan tampil di Laporan F1.</small>
                </div>

                <div class="mt-4 pt-3 border-top d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-pill shadow-sm py-2">
                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-pill py-2">
                        <i class="fa-solid fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
