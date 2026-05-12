<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-secondary bg-opacity-10 text-secondary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-box-archive fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Arsip Data Pemeriksaan</h4>
                    <p class="text-gray-500 mb-0 small">Kumpulan data rekam medis yang telah ditutup buku (diarsipkan).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Tutup Buku -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light border-start border-primary border-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h5 class="fw-bold text-dark"><i class="fa-solid fa-calendar-check me-2 text-primary"></i> Eksekusi Tutup Buku Tahunan</h5>
                    <p class="text-muted small mb-lg-0">Proses ini akan memindahkan data pemeriksaan tahun terpilih ke dalam arsip dan men-generate file backup PDF. Data yang sudah diarsipkan tidak akan muncul di tabel harian.</p>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('admin.arsip.tutup-buku') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <select name="tahun" class="form-select rounded-pill border-0 shadow-sm px-4" required>
                            <option value="">-- Pilih Tahun --</option>
                            @for($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold flex-shrink-0" onclick="return confirm('Apakah Anda yakin ingin menutup buku tahun ini? Seluruh data aktif di tahun tersebut akan diarsipkan.')">
                            Tutup Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5 px-3 px-md-0">
        @forelse($arsip as $p)
            <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-secondary border-4">
                <div class="card-body p-0">
                    <div class="d-flex flex-column flex-md-row align-items-stretch">
                        <!-- Sisi Kiri (Waktu Periksa) -->
                        <div class="bg-secondary bg-opacity-10 d-flex flex-row flex-md-column align-items-center justify-content-center px-4 py-3 py-md-0 text-secondary text-center" style="min-width: 100px;">
                            <div class="d-flex flex-md-column align-items-center gap-2 gap-md-1">
                                <div class="fw-800 fs-4 mb-0 lh-1">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d') }}</div>
                                <div class="fw-bold small text-uppercase lh-1">{{ \Carbon\Carbon::parse($p->tgl_periksa)->translatedFormat('M') }}</div>
                                <div class="smaller opacity-50 fw-bold mt-1 d-none d-md-block">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('Y') }}</div>
                            </div>
                            <i class="fa-solid fa-box-archive ms-3 ms-md-0 mt-md-2 opacity-50"></i>
                        </div>

                        <!-- Sisi Tengah (Identitas & Status) -->
                        <div class="p-3 flex-grow-1">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $p->balita->nama_balita }}</h5>
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <span class="badge bg-soft-info text-info rounded-pill px-3" style="font-size: 0.7rem;">{{ $p->umur_bulan }} Bulan</span>
                                        <span class="badge bg-light text-muted border px-3 rounded-pill" style="font-size: 0.7rem;">BB/U: {{ $p->status_bb }}</span>
                                    </div>
                                </div>
                                <div class="text-md-end w-100 w-md-auto">
                                    <span class="badge bg-secondary bg-opacity-25 text-secondary px-4 py-2 rounded-pill fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">
                                        <i class="fa-solid fa-lock me-1"></i> ARCHIVED
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                <div class="card-body">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-folder-open fs-1 text-muted opacity-25"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Belum ada data yang diarsipkan.</h6>
                    <p class="text-muted small mb-0">Data akan muncul di sini setelah proses "Tutup Buku" dilakukan.</p>
                </div>
            </div>
        @endforelse

        @if($arsip->count() > 0)
            <div class="mt-4">
                {{ $arsip->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
