<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('ibu-nifas.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-capsules fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Ubah Data Ibu Nifas & Vit A</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Perbarui data riwayat nifas dan vitamin.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('ibu-nifas.update', $ibuNifa->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih Master Ibu (Jika Ada)</label>
                        <select name="ibu_id" id="select_ibu" class="form-select select2">
                            <option value="">-- Masukkan Manual --</option>
                            @foreach($ibus as $ibu)
                                <option value="{{ $ibu->id }}" data-nama="{{ $ibu->nama_ibu }}" {{ $ibuNifa->ibu_id == $ibu->id ? 'selected' : '' }}>
                                    {{ $ibu->nama_ibu }} ({{ $ibu->nik }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Ibu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ibu" id="input_nama" class="form-control" value="{{ $ibuNifa->nama_ibu }}" required {{ $ibuNifa->ibu_id ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_periksa" class="form-control" value="{{ $ibuNifa->tgl_periksa }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status Nifas? <span class="text-danger">*</span></label>
                        <select name="status_nifas" class="form-select" required>
                            <option value="1" {{ $ibuNifa->status_nifas ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ !$ibuNifa->status_nifas ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Vit A Kapsul 1</label>
                        <input type="date" name="tgl_vit_a_1" class="form-control" value="{{ $ibuNifa->tgl_vit_a_1 }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Vit A Kapsul 2</label>
                        <input type="date" name="tgl_vit_a_2" class="form-control" value="{{ $ibuNifa->tgl_vit_a_2 }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-warning rounded-pill px-5 py-2 text-dark fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('select_ibu').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const nama = selected.getAttribute('data-nama');
            
            if (nama) {
                document.getElementById('input_nama').value = nama;
                document.getElementById('input_nama').readOnly = true;
            } else {
                document.getElementById('input_nama').readOnly = false;
            }
        });
    </script>
    @endpush
</x-app-layout>
