<x-app-layout>
    <div class="bg-white bg-opacity-80 backdrop-blur-md rounded-4 shadow-sm p-3 mb-4 d-flex align-items-center gap-3" style="backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.5);">
        <a href="{{ route('pemeriksaan.index') }}" class="btn btn-light rounded-circle shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
            <i class="fa-solid fa-file-medical fs-3"></i>
        </div>
        <div>
            <h4 class="fw-bold text-dark mb-0">Input Pemeriksaan</h4>
            <p class="text-muted mb-0 small">Masukkan data pemeriksaan bulanan balita dengan teliti.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <form action="{{ route('pemeriksaan.store') }}" method="POST" id="formPemeriksaan">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Balita <span class="text-danger">*</span></label>
                    <input list="list-balita" name="balita_display" class="form-control" placeholder="Ketik Nama atau NIK Balita..." id="input-balita" autocomplete="off" required>
                    <datalist id="list-balita">
                        @foreach($balitas as $balita)
                            <option data-id="{{ $balita->id }}" 
                                    data-umur="{{ $balita->getUmurBulan() }}"
                                    value="{{ $balita->nama_balita }} (NIK: {{ $balita->nik }})"></option>
                        @endforeach
                    </datalist>
                    <!-- Hidden input untuk mengirim ID balita yang asli ke controller -->
                    <input type="hidden" name="balita_id" id="balita_id">
                    <small class="text-muted">Pilih dari daftar yang muncul saat mengetik.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Periksa <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_periksa" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Berat Badan (kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="bb" id="inputBB" class="form-control" placeholder="Contoh: 8.5" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="tb" id="inputTB" class="form-control" placeholder="Contoh: 75.2" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Lingkar Kepala (cm) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" name="lk" id="inputLK" class="form-control" placeholder="Contoh: 45.5" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">ASI Eksklusif? <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_asi" id="asi_ya" value="1" required>
                                <label class="form-check-label" for="asi_ya">Ya</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status_asi" id="asi_tidak" value="0" checked required>
                                <label class="form-check-label" for="asi_tidak">Tidak</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Pemberian Vitamin A? <span class="text-danger">*</span></label>
                        <select name="vit_a" class="form-select rounded-3 shadow-sm border-primary border-opacity-25" required>
                            <option value="Tidak" selected>Tidak / Belum Waktunya</option>
                            <option value="Biru">Vitamin A Biru (100.000 IU)</option>
                            <option value="Merah">Vitamin A Merah (200.000 IU)</option>
                        </select>
                        <small class="text-muted" style="font-size: 0.7rem;">Biru: 6-12 bln, Merah: 12-59 bln</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Dapat PMT?</label>
                        <select name="pmt" class="form-select" required>
                            <option value="1">Ya</option>
                            <option value="0" selected>Tidak</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-bold">
                        <i class="fa-solid fa-save me-2"></i> Simpan Data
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
                            // Jika dikonfirmasi, bypass validasi dan submit form secara manual
                            // Kita ganti listener atau pakai flag agar tidak loop
                            form.submit();
                        } else {
                            inputBB.focus();
                        }
                    });
                }
            });

            const inputBB = document.getElementById('inputBB');
            const inputTB = document.getElementById('inputTB');
            const inputLK = document.getElementById('inputLK');

            function setupValidationMessage(element, customMessage) {
                element.addEventListener('invalid', function(e) {
                    if (this.validity.valueMissing) {
                        this.setCustomValidity('Ibu Kader, mohon isi kotak ini ya.');
                    } else if (this.validity.badInput || this.validity.stepMismatch || this.validity.typeMismatch) {
                        this.setCustomValidity(customMessage);
                    } else {
                        this.setCustomValidity('');
                    }
                });
                
                element.addEventListener('input', function(e) {
                    this.setCustomValidity('');
                });
            }

            setupValidationMessage(inputBB, 'Mohon masukkan angka yang benar untuk berat badan (contoh: 8.5)');
            setupValidationMessage(inputTB, 'Mohon masukkan angka yang benar untuk tinggi badan (contoh: 75.2)');
            setupValidationMessage(inputLK, 'Mohon masukkan angka yang benar untuk lingkar kepala');
        });
    </script>
</x-app-layout>
