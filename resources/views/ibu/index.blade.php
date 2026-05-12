<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-id-card fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Master Data Ibu</h4>
                    <p class="text-gray-500 mb-0 small">Biodata statis ibu di wilayah Posyandu.</p>
                </div>
            </div>
            <div class="d-flex gap-2 button-wrapper">
                <button type="button" class="btn btn-outline-danger btn-pill btn-cetak" data-bs-toggle="modal" data-bs-target="#modalCetakIbu">
                    <i class="fa-solid fa-file-pdf me-2"></i> Cetak Laporan
                </button>
                <a href="{{ route('ibu.create') }}" class="btn btn-primary btn-pill shadow-sm py-2 btn-tambah">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Ibu
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Cetak Ibu -->
    <div class="modal fade" id="modalCetakIbu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('ibu.cetakPdf') }}" method="GET" target="_blank">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Filter Laporan Master Ibu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4">
                        <p class="text-muted small">Pilih periode pendaftaran laporan (Opsional).</p>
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

    <div class="mb-5 mt-4">
        @forelse($ibus as $ibu)
            <div class="card card-data border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-primary border-4">
                <div class="card-body p-0">
                    <div class="d-flex align-items-stretch">
                        <!-- Sisi Kiri (Icon) -->
                        <div class="bg-primary bg-opacity-10 d-flex flex-column align-items-center justify-content-center px-3 text-primary" style="min-width: 80px;">
                            <i class="fa-solid fa-person-breastfeeding fs-2 opacity-50"></i>
                            <span class="fw-bold small mt-1">{{ $ibu->umur }} Th</span>
                        </div>
                        
                        <!-- Sisi Tengah (Info) -->
                        <div class="p-3 flex-grow-1">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <h6 class="fw-bold mb-0 text-dark">{{ $ibu->nama_ibu }}</h6>
                                    <div class="text-muted small">NIK: {{ $ibu->nik }}</div>
                                    <span class="badge bg-soft-info text-info mt-1">{{ $ibu->status ?? 'Umum' }}</span>
                                </div>
                                
                                <div class="col-md-4 mt-3 mt-md-0 border-start-md ps-md-4">
                                    <div class="fw-bold small text-dark"><i class="fa-solid fa-user-tie me-1 opacity-50"></i> {{ $ibu->nama_suami ?? '-' }}</div>
                                    <div class="text-muted small"><i class="fa-solid fa-location-dot me-1 opacity-50"></i> {{ $ibu->alamat ?? '-' }} (RT {{ $ibu->rt }})</div>
                                </div>
                                
                                <div class="col-md-3 text-md-end mt-3 mt-md-0">
                                    <div class="d-flex gap-1 justify-content-md-end">
                                        <a href="{{ route('ibu.edit', $ibu->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Ubah Data">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <form action="{{ route('ibu.destroy', $ibu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus master data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Hapus Data">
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
        @empty
            <div class="text-center py-5 text-muted bg-white rounded-4 shadow-sm border">
                <i class="fa-solid fa-id-card fs-1 d-block mb-3 opacity-25"></i>
                Belum ada data ibu yang terdaftar.
            </div>
        @endforelse
    </div>
</x-app-layout>
