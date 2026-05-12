<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex align-items-center">
            <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                <i class="fa-solid fa-file-pen fs-3"></i>
            </div>
            <div>
                <h4 class="fw-800 text-dark mb-0">Ubah Pemeriksaan</h4>
                <p class="text-gray-500 mb-0 small">Perbarui data pemeriksaan bulanan balita.</p>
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

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('pemeriksaan.update', $pemeriksaan->id) }}" method="POST" id="formPemeriksaan">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Balita <span class="text-danger">*</span></label>
                    <input list="list-balita" name="balita_display" class="form-control" placeholder="Ketik Nama atau NIK Balita..." id="input-balita" 
                        value="{{ $pemeriksaan->balita->nama_balita }} (NIK: {{ $pemeriksaan->balita->nik }})" 
                        data-umur="{{ $pemeriksaan->balita->getUmurBulan() }}"
                        autocomplete="off" required>
                    <datalist id="list-balita">
                        @foreach($balitas as $balita)
                                    <option data-id="{{ $balita->id }}" 
                                            data-umur="{{ $balita->getUmurBulan() }}"
                                            value="{{ $balita->nama_balita }} (NIK: {{ $balita->nik }})"></option>
                        @endforeach
                    </datalist>
                    <!-- Hidden input untuk mengirim ID balita yang asli ke controller -->
                    <input type="hidden" name="balita_id" id="balita_id" value="{{ $pemeriksaan->balita_id }}">
                    <small class="text-muted">Pilih dari daftar yang muncul saat mengetik.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Periksa <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_periksa" class="form-control" value="{{ old('tgl_periksa', $pemeriksaan->tgl_periksa) }}" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Berat Badan (kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="bb" id="inputBB" class="form-control" value="{{ old('bb', $pemeriksaan->bb) }}" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="tb" class="form-control" value="{{ old('tb', $pemeriksaan->tb) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Lingkar Kepala (cm) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" name="lk" class="form-control" value="{{ old('lk', $pemeriksaan->lk) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">ASI Eksklusif? <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_asi" id="asi_ya" value="1" {{ old('status_asi', $pemeriksaan->status_asi) == 1 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="asi_ya">Ya</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_asi" id="asi_tidak" value="0" {{ old('status_asi', $pemeriksaan->status_asi) == 0 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="asi_tidak">Tidak</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pemberian Vitamin A? <span class="text-danger">*</span></label>
                        <select name="vit_a" class="form-select rounded-3 shadow-sm" required>
                            <option value="Tidak" {{ old('vit_a', $pemeriksaan->vit_a) == 'Tidak' ? 'selected' : '' }}>Tidak / Belum Waktunya</option>
                            <option value="Biru" {{ old('vit_a', $pemeriksaan->vit_a) == 'Biru' ? 'selected' : '' }}>Vitamin A Biru (100.000 IU)</option>
                            <option value="Merah" {{ old('vit_a', $pemeriksaan->vit_a) == 'Merah' ? 'selected' : '' }}>Vitamin A Merah (200.000 IU)</option>
                        </select>
                        <small class="text-muted" style="font-size: 0.7rem;">Biru: 6-12 bln, Merah: 12-59 bln</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Dapat PMT?</label>
                        <select name="pmt" class="form-select" required>
                            <option value="1" {{ old('pmt', $pemeriksaan->pmt) == 1 ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ old('pmt', $pemeriksaan->pmt) == 0 ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('pemeriksaan.index') }}" class="btn btn-light btn-lg flex-fill rounded-pill shadow-sm fw-bold">Batal</a>
                    <button type="submit" class="btn btn-warning text-dark btn-lg flex-fill rounded-pill shadow-sm fw-bold">
                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Validasi & Datalist Handler -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputBalita = document.getElementById('input-balita');
            const hiddenBalitaId = document.getElementById('balita_id');
            const listBalita = document.getElementById('list-balita');

            inputBalita.addEventListener('input', function(e) {
                const inputValue = this.value;
                const options = listBalita.options;
                
                hiddenBalitaId.value = ""; // Reset setiap kali mengetik

                for(let i = 0; i < options.length; i++) {
                    if(options[i].value === inputValue) {
                        hiddenBalitaId.value = options[i].getAttribute('data-id');
                        inputBalita.dataset.umur = options[i].getAttribute('data-umur');
                        break;
                    }
                }
            });

            // Validasi sbelum submit agar ID balita wajib terisi
            document.getElementById('formPemeriksaan').addEventListener('submit', function(e) {
                const form = this;
                if(!hiddenBalitaId.value) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Balita Belum Dipilih',
                        text: 'Mohon pilih Balita dari daftar yang tersedia sebelum menyimpan.',
                        confirmButtonColor: '#198754'
                    });
                    inputBalita.focus();
                    return;
                }

                // Validasi Berat Badan Tidak Wajar
                const inputBB = document.getElementById('inputBB');
                const bb = parseFloat(inputBB.value);
                const umur = parseInt(inputBalita.dataset.umur || 0);

                if (umur < 12 && bb > 30) {
                    e.preventDefault(); // Stop form submission
                    
                    Swal.fire({
                        title: 'Data Terdeteksi Tidak Wajar',
                        html: `Berat badan <strong>${bb} kg</strong> untuk bayi umur <strong>${umur} bulan</strong> terlihat terlalu tinggi.<br><br>Apakah Anda yakin data ini sudah benar?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#dc3545',
                        confirmButtonText: 'Ya, Sudah Benar',
                        cancelButtonText: 'Cek Kembali',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        } else {
                            inputBB.focus();
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>
