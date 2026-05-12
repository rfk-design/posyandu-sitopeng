<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('barang-gizi.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-box-open fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Tambah Stok Barang Gizi</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Masukkan data persediaan barang gizi baru.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('barang-gizi.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kapsul Vit A Merah" required>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Sisa Bulan Lalu <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="sisa_bulan_lalu" class="form-control" value="0" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Diterima Bulan Ini <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="diterima_bulan_ini" class="form-control" value="0" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Dikeluarkan Bulan Ini <span class="text-danger">*</span></label>
                        <input type="number" min="0" name="dikeluarkan_bulan_ini" class="form-control" value="0" required>
                    </div>
                </div>

                <div class="alert alert-info border-0 rounded-4 mt-2">
                    <i class="fa-solid fa-circle-info me-2"></i> 
                    <strong>Sisa Bulan Ini</strong> akan dihitung otomatis oleh sistem berdasarkan data yang Anda masukkan.
                </div>

                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary rounded-pill shadow-sm fw-bold px-5 py-2">
                        <i class="fa-solid fa-save me-2"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
