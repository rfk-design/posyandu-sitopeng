<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <a href="{{ route('pelayanan-kb.index') }}" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-6 fs-md-5">Ubah Pelayanan KB</h6>
                        <p class="text-muted mb-0 smaller d-none d-md-block">Perbarui data riwayat pelayanan KB.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('pelayanan-kb.update', $pelayananKb->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pilih Master Ibu (Jika Ada)</label>
                        <select name="ibu_id" id="select_ibu" class="form-select select2">
                            <option value="">-- Masukkan Manual --</option>
                            @foreach($ibus as $ibu)
                                <option value="{{ $ibu->id }}" data-nik="{{ $ibu->nik }}" data-nama="{{ $ibu->nama_ibu }}" {{ $pelayananKb->ibu_id == $ibu->id ? 'selected' : '' }}>
                                    {{ $ibu->nama_ibu }} ({{ $ibu->nik }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_kunjungan" class="form-control" value="{{ $pelayananKb->tgl_kunjungan }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Ibu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ibu" id="input_nama" class="form-control" value="{{ $pelayananKb->nama_ibu }}" required {{ $pelayananKb->ibu_id ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">NIK Ibu (Opsional)</label>
                        <input type="text" name="nik" id="input_nik" class="form-control" value="{{ $pelayananKb->nik }}" {{ $pelayananKb->ibu_id ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jenis KB <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_kb" class="form-control" list="kb-list" value="{{ $pelayananKb->jenis_kb }}" required>
                        <datalist id="kb-list">
                            <option value="Suntik 1 Bulan">
                            <option value="Suntik 3 Bulan">
                            <option value="Pil KB">
                            <option value="IUD">
                            <option value="Implan">
                            <option value="Kondom">
                            <option value="MOW / MOP">
                        </datalist>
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
            const nik = selected.getAttribute('data-nik');
            
            if (nama) {
                document.getElementById('input_nama').value = nama;
                document.getElementById('input_nama').readOnly = true;
                document.getElementById('input_nik').value = nik || '';
                document.getElementById('input_nik').readOnly = true;
            } else {
                document.getElementById('input_nama').readOnly = false;
                document.getElementById('input_nik').readOnly = false;
            }
        });
    </script>
    @endpush
</x-app-layout>
