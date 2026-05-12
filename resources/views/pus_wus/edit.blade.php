<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('pus-wus.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-venus-mars fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Ubah Data PUS / WUS</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Perbarui data pasangan atau wanita usia subur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('pus-wus.update', $pusWu->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Pendataan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_data" class="form-control" value="{{ $pusWu->tgl_data }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jumlah PUS <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_pus" class="form-control" value="{{ $pusWu->jumlah_pus }}" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jumlah WUS <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_wus" class="form-control" value="{{ $pusWu->jumlah_wus }}" min="0" required>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-warning rounded-pill px-5 py-2 text-dark fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
