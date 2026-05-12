<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('ibu-nifas.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-capsules fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Tambah Data Ibu Nifas & Vit A</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Catat riwayat nifas dan pemberian vitamin.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('ibu-nifas.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="alert alert-info border-0 rounded-4 shadow-sm">
                            <i class="fa-solid fa-info-circle me-2"></i> Pilih <strong>Master Ibu</strong> jika sudah terdaftar, atau langsung ketik <strong>Nama Ibu</strong> jika belum ada di sistem.
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih dari Master Ibu</label>
                        <select name="ibu_id" id="select_ibu" class="form-select select2">
                            <option value="">-- Masukkan Manual / Belum Terdaftar --</option>
                            @foreach($ibus as $ibu)
                                <option value="{{ $ibu->id }}" data-nama="{{ $ibu->nama_ibu }}">
                                    {{ $ibu->nama_ibu }} ({{ $ibu->nik }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Ibu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ibu" id="input_nama" class="form-control" placeholder="Ketik nama lengkap..." required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_periksa" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status Nifas? <span class="text-danger">*</span></label>
                        <select name="status_nifas" class="form-select" required>
                            <option value="1" selected>Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Vit A Kapsul 1</label>
                        <input type="date" name="tgl_vit_a_1" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Vit A Kapsul 2</label>
                        <input type="date" name="tgl_vit_a_2" class="form-control">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger rounded-pill px-5 py-2">Simpan Data Nifas</button>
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
                document.getElementById('input_nama').value = '';
                document.getElementById('input_nama').readOnly = false;
            }
        });
    </script>
    @endpush
</x-app-layout>
