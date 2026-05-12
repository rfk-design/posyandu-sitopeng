<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-baby fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Data Balita</h4>
                    <p class="text-gray-500 mb-0 small">Manajemen data tumbuh kembang anak.</p>
                </div>
            </div>
            <div class="d-flex gap-2 button-wrapper">
                <button type="button" class="btn btn-outline-danger btn-pill btn-cetak" data-bs-toggle="modal" data-bs-target="#modalCetakBalita">
                    <i class="fa-solid fa-file-pdf me-2"></i> Cetak Laporan
                </button>
                <a href="{{ route('balita.create') }}" class="btn btn-primary btn-pill shadow-sm py-2 btn-tambah">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Balita
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Cetak Balita -->
    <div class="modal fade" id="modalCetakBalita" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('balita.cetakPdf') }}" method="GET" target="_blank">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Filter Laporan Balita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4">
                        <p class="text-muted small">Pilih periode pendaftaran balita (Opsional).</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-uppercase">Bulan</label>
                                <select name="bulan" class="form-select rounded-3">
                                    <option value="">-- Semua Bulan --</option>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-uppercase">Tahun</label>
                                <select name="tahun" class="form-select rounded-3">
                                    <option value="">-- Semua Tahun --</option>
                                    @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pb-4 px-4">
                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold">
                            <i class="fa-solid fa-download me-2"></i> Download PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Bar Oval & WA Broadcast -->
    <div class="row mb-4 mt-4 px-3">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <form action="{{ route('balita.index') }}" method="GET" class="m-0 flex-grow-1 search-wrapper">
                    <div class="input-group search-pill shadow-sm bg-white rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 py-2 text-sm form-control-search" placeholder="Cari NIK atau nama balita..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('balita.index') }}" class="btn bg-transparent border-0 text-muted px-2">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </a>
                        @endif
                        <button class="btn btn-primary px-3 fw-bold btn-cari" type="submit">Cari</button>
                    </div>
                </form>
                <button type="button" class="btn btn-success btn-pill shadow-sm px-4 py-2 btn-wa-massal" data-bs-toggle="modal" data-bs-target="#modalBroadcastWA">
                    <i class="fa-brands fa-whatsapp me-2"></i> Kirim WA Massal
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Broadcast WA -->
    <div class="modal fade" id="modalBroadcastWA" tabindex="-1" aria-labelledby="modalBroadcastWALabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="modalBroadcastWALabel">
                        <i class="fa-brands fa-whatsapp text-success me-2"></i> Broadcast Pengumuman via WA
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div id="broadcastInitialUI">
                        <div class="alert alert-info rounded-3 border-0 small mb-4">
                            <i class="fa-solid fa-circle-info me-2"></i>
                            Fitur ini akan membuka WhatsApp Web/Aplikasi untuk mengirim pesan ke nomor yang dipilih. Pastikan browser mengizinkan pop-up.
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Pilih Pengumuman untuk Dikirim:</label>
                            <select id="broadcastSelect" class="form-select rounded-3">
                                <option value="">-- Pilih Pengumuman --</option>
                                <option value="template_pengingat">📢 PENGINGAT JADWAL POSYANDU (Besok)</option>
                                @foreach($pengumumans as $p)
                                    <option value="{{ $p->judul }}: {{ $p->isi }}">{{ $p->judul }} ({{ \Carbon\Carbon::parse($p->tanggal_kegiatan)->format('d/m/Y') }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Isi Pesan Custom (Opsional):</label>
                            <textarea id="broadcastMessage" class="form-control rounded-4" rows="4" placeholder="Ketik pesan tambahan di sini..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-dark mb-0">Daftar Penerima ({{ count($balitas) }} Orang):</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAllBalita" checked>
                                <label class="form-check-label small fw-bold" for="checkAllBalita">Pilih Semua</label>
                            </div>
                        </div>
                        
                        <div class="border rounded-4 p-3 bg-light overflow-auto" style="max-height: 250px;">
                            <div class="row g-2">
                                @foreach($balitas as $b)
                                    <div class="col-md-6">
                                        <div class="card border-0 shadow-none rounded-3 mb-1">
                                            <div class="card-body py-2 px-3 d-flex align-items-center">
                                                <input class="form-check-input me-3 balita-checkbox" type="checkbox" value="{{ $b->no_hp_ortu }}" data-nama="{{ $b->nama_balita }}" checked>
                                                <div>
                                                    <div class="fw-bold small">{{ $b->nama_balita }}</div>
                                                    <div class="text-muted smaller">{{ $b->no_hp_ortu }} ({{ $b->nama_ortu }})</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- UI Antrean (Queue) -->
                    <div id="broadcastQueueUI" style="display: none;">
                        <div class="text-center py-4">
                            <div class="mb-4">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fa-brands fa-whatsapp fs-1"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-1">Antrean Pengiriman</h4>
                                <p class="text-muted" id="queueProgressText">Mengirim pesan ke: 0 dari 0</p>
                            </div>

                            <div class="progress rounded-pill mb-4" style="height: 10px;">
                                <div id="queueProgressBar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                            </div>

                            <div class="card border shadow-sm rounded-4 mb-4 bg-white">
                                <div class="card-body py-4">
                                    <p class="text-muted small mb-1">Penerima Saat Ini:</p>
                                    <h5 class="fw-bold text-dark mb-0" id="queueCurrentName">-</h5>
                                    <p class="text-success fw-bold small mb-0" id="queueCurrentPhone">-</p>
                                </div>
                            </div>

                            <button type="button" id="btnNextQueue" onclick="processNextQueue()" class="btn btn-success btn-pill w-100 py-3 fw-bold shadow">
                                <i class="fa-solid fa-paper-plane me-2"></i> Kirim & Lanjut
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4" id="modalFooterInitial">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" onclick="startBroadcast()" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="fa-solid fa-paper-plane me-2"></i> Mulai Antrean
                    </button>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4" id="modalFooterFinished" style="display: none;">
                    <button type="button" class="btn btn-primary w-100 rounded-pill py-2 fw-bold" data-bs-dismiss="modal">Selesai & Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-3 mb-5">
        <div class="row row-data-balita">
            @forelse($balitas as $balita)
                <div class="col-12 px-0 mb-3">
                    <div class="card card-balita border-0 shadow-sm rounded-4 overflow-hidden border-start {{ $balita->jenis_kelamin == 'L' ? 'border-primary' : 'border-danger' }} border-4">
                <div class="card-body p-0">
                    <div class="d-flex flex-column flex-md-row align-items-stretch">
                        <!-- Bagian Kiri (Gender/TTL) -->
                        <div class="bg-{{ $balita->jenis_kelamin == 'L' ? 'primary' : 'danger' }} bg-opacity-10 d-flex flex-row flex-md-column align-items-center justify-content-center px-3 py-3 py-md-0 text-{{ $balita->jenis_kelamin == 'L' ? 'primary' : 'danger' }} text-center" style="min-width: 95px;">
                            <div class="d-flex flex-md-column align-items-center gap-2 gap-md-0">
                                <div class="fw-bold fs-4" style="line-height: 1;">{{ \Carbon\Carbon::parse($balita->tgl_lahir)->format('d') }}</div>
                                <div class="small text-uppercase fw-bold" style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($balita->tgl_lahir)->translatedFormat('M') }}</div>
                                <div class="small fw-bold" style="font-size: 0.75rem; margin-top: -2px;">{{ \Carbon\Carbon::parse($balita->tgl_lahir)->format('Y') }}</div>
                            </div>
                            <i class="fa-solid fa-{{ $balita->jenis_kelamin == 'L' ? 'mars' : 'venus' }} ms-3 ms-md-0 mt-md-2 opacity-50"></i>
                        </div>
                        
                        <!-- Bagian Tengah (Identitas & Info) -->
                        <div class="p-3 flex-grow-1">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <h6 class="fw-bold mb-0">
                                        <a href="{{ route('balita.show', $balita->id) }}" class="text-dark text-decoration-none hover-primary">{{ $balita->nama_balita }}</a>
                                    </h6>
                                    <div class="text-muted small mb-1">NIK: {{ $balita->nik }}</div>
                                    <span class="badge bg-soft-info text-info small">{{ $balita->getUmurBulan() }} Bulan</span>
                                </div>
                                
                                <div class="col-md-4 mt-3 mt-md-0 border-start-md ps-md-4">
                                    <div class="fw-bold small text-dark"><i class="fa-solid fa-user-group me-1 opacity-50"></i> {{ $balita->nama_ortu }}</div>
                                    <div class="text-muted small"><i class="fa-solid fa-location-dot me-1 opacity-50"></i> RT {{ $balita->alamat_rt }}</div>
                                    <span class="badge {{ $balita->status_ekonomi == 'Gakin' ? 'bg-danger' : 'bg-success' }} px-3 rounded-pill mt-1" style="font-size: 0.7rem;">
                                        {{ $balita->status_ekonomi }}
                                    </span>
                                </div>
                                
                                <div class="col-md-3 text-md-end mt-3 mt-md-0">
                                    <div class="d-flex flex-wrap gap-1 justify-content-start justify-content-md-end">
                                        <a href="{{ route('balita.show', $balita->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Lihat Profil">
                                            <i class="fa-solid fa-eye text-info"></i>
                                        </a>
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $balita->no_hp_ortu);
                                            if (str_starts_with($cleanPhone, '0')) {
                                                $cleanPhone = '62' . substr($cleanPhone, 1);
                                            }
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="WhatsApp Orang Tua">
                                            <i class="fa-brands fa-whatsapp text-success"></i>
                                        </a>
                                        <a href="{{ route('balita.edit', $balita->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Ubah Data">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <form action="{{ route('balita.destroy', $balita->id) }}" method="POST" class="form-hapus d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Hapus Data">
                                                <i class="fa-solid fa-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted bg-white rounded-4 shadow-sm border">
                    <i class="fa-solid fa-baby-carriage fs-1 d-block mb-3 opacity-25"></i>
                    Belum ada data balita.
                </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
    <script>
        // Global variables for queue
        let broadcastQueue = [];
        let currentQueueIndex = 0;
        let broadcastMessageText = "";

        // Handle Broadcast Selection
        document.getElementById('broadcastSelect').addEventListener('change', function() {
            if (this.value === 'template_pengingat') {
                document.getElementById('broadcastMessage').value = "Assalamu'alaikum Bunda, sekadar mengingatkan bahwa BESOK akan dilaksanakan kegiatan Posyandu Cempaka II. Mohon kehadirannya dengan membawa serta balitanya dan Buku KIA/KMS ya Bun. Ditunggu kehadirannya! 😊";
            } else {
                document.getElementById('broadcastMessage').value = this.value;
            }
        });

        // Check All Balita
        document.getElementById('checkAllBalita').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.balita-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        function startBroadcast() {
            broadcastMessageText = document.getElementById('broadcastMessage').value;
            if (!broadcastMessageText) {
                alert('Silakan pilih pengumuman atau ketik pesan terlebih dahulu.');
                return;
            }

            broadcastQueue = Array.from(document.querySelectorAll('.balita-checkbox:checked')).map(cb => ({
                hp: cb.value,
                nama: cb.dataset.nama
            }));

            if (broadcastQueue.length === 0) {
                alert('Pilih setidaknya satu penerima.');
                return;
            }

            // Switch UI to Queue Mode
            document.getElementById('broadcastInitialUI').style.display = 'none';
            document.getElementById('modalFooterInitial').style.display = 'none';
            document.getElementById('broadcastQueueUI').style.display = 'block';
            
            currentQueueIndex = 0;
            updateQueueUI();
        }

        function updateQueueUI() {
            if (currentQueueIndex < broadcastQueue.length) {
                const target = broadcastQueue[currentQueueIndex];
                const progress = Math.round((currentQueueIndex / broadcastQueue.length) * 100);
                
                document.getElementById('queueProgressText').innerText = `Mengirim pesan ke: ${currentQueueIndex + 1} dari ${broadcastQueue.length}`;
                document.getElementById('queueProgressBar').style.width = `${progress}%`;
                document.getElementById('queueCurrentName').innerText = target.nama;
                document.getElementById('queueCurrentPhone').innerText = target.hp;
                document.getElementById('btnNextQueue').innerHTML = `<i class="fa-solid fa-paper-plane me-2"></i> Kirim ke ${target.nama} & Lanjut`;
            } else {
                // Finished
                document.getElementById('queueProgressText').innerText = `Selesai! ${broadcastQueue.length} pesan telah diproses.`;
                document.getElementById('queueProgressBar').style.width = `100%`;
                document.getElementById('queueProgressBar').classList.remove('progress-bar-animated');
                document.getElementById('queueCurrentName').innerText = "Semua Terkirim";
                document.getElementById('queueCurrentPhone').innerText = "Alhamdulillah";
                document.getElementById('btnNextQueue').style.display = 'none';
                document.getElementById('modalFooterFinished').style.display = 'block';
            }
        }

        function processNextQueue() {
            if (currentQueueIndex < broadcastQueue.length) {
                const target = broadcastQueue[currentQueueIndex];
                let cleanPhone = target.hp.replace(/[^0-9]/g, '');
                
                if (cleanPhone.startsWith('0')) {
                    cleanPhone = '62' + cleanPhone.substring(1);
                }

                // Menggunakan encodeURIComponent agar emoji dan karakter khusus (seperti enter) terbaca sempurna di WhatsApp
                const url = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(broadcastMessageText)}`;
                
                // Open WA link
                window.open(url, '_blank');
                
                currentQueueIndex++;
                updateQueueUI();
            }
        }
    </script>
    @endpush
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.form-hapus').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault(); 
                
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data balita ini akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Data!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'rounded-pill px-4',
                        cancelButton: 'rounded-pill px-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
