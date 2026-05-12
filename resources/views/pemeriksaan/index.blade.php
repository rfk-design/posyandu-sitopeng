<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-stethoscope fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Riwayat Pemeriksaan</h4>
                    <p class="text-gray-500 mb-0 small">Daftar pemeriksaan terbaru balita Posyandu.</p>
                </div>
            </div>
            <div class="d-flex gap-2 button-wrapper">
                <button type="button" class="btn btn-outline-danger btn-pill btn-cetak" data-bs-toggle="modal" data-bs-target="#modalCetakPemeriksaan">
                    <i class="fa-solid fa-file-pdf me-2"></i> Cetak Laporan
                </button>
                <a href="{{ route('pemeriksaan.create') }}" class="btn btn-primary btn-pill shadow-sm py-2 btn-tambah">
                    <i class="fa-solid fa-plus me-2"></i> Input Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Cetak Pemeriksaan -->
    <div class="modal fade" id="modalCetakPemeriksaan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('pemeriksaan.cetakPdf') }}" method="GET" target="_blank">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Filter Laporan Pemeriksaan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4">
                        <p class="text-muted small">Pilih periode pemeriksaan untuk diunduh.</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-uppercase">Bulan</label>
                                <select name="bulan" class="form-select rounded-3">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-uppercase">Tahun</label>
                                <select name="tahun" class="form-select rounded-3">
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

    <!-- Filter & Search Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 mt-4 overflow-hidden">
        <div class="card-body p-3 bg-light">
            <form action="{{ route('pemeriksaan.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted ps-2">Pilih Bulan</label>
                    <select name="bulan" class="form-select rounded-pill border-0 shadow-sm px-3">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted ps-2">Tahun</label>
                    <select name="tahun" class="form-select rounded-pill border-0 shadow-sm px-3">
                        @for($i = date('Y'); $i >= 2024; $i--)
                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted ps-2">Cari Balita</label>
                    <div class="input-group search-pill shadow-sm bg-white rounded-pill overflow-hidden">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="fa-solid fa-magnifying-glass text-muted small"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 py-2 text-sm" placeholder="Nama..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2 mt-3 mt-md-0">
                    <button class="btn btn-primary rounded-pill px-4 fw-bold flex-grow-1 shadow-sm" type="submit">
                        <i class="fa-solid fa-filter me-1"></i> Tampilkan
                    </button>
                    @if(request()->anyFilled(['bulan', 'tahun', 'search']))
                        <a href="{{ route('pemeriksaan.index') }}" class="btn btn-light rounded-pill px-3 shadow-sm" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left text-muted"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="mb-5">
        @forelse($pemeriksaans as $p)
            <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-primary border-4">
                <div class="card-body p-0">
                    <div class="d-flex flex-column flex-md-row align-items-stretch">
                        <div class="bg-primary bg-opacity-10 d-flex flex-row flex-md-column align-items-center justify-content-center px-3 py-2 py-md-0 text-primary" style="min-width: 80px;">
                            <div class="d-flex flex-md-column align-items-center gap-2 gap-md-0">
                                <div class="fw-bold fs-4">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d') }}</div>
                                <div class="small text-uppercase fw-bold">{{ \Carbon\Carbon::parse($p->tgl_periksa)->translatedFormat('M') }}</div>
                            </div>
                        </div>
                        <div class="p-3 flex-grow-1">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-2 gap-2">
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $p->balita->nama_balita }}</h6>
                                    <span class="badge bg-soft-info text-info small">{{ $p->umur_bulan }} Bulan</span>
                                </div>
                                <div class="text-md-end">
                                    <div class="fw-bold text-dark text-wrap" style="font-size: 0.9rem;">BB: {{ $p->bb }} kg / TB: {{ $p->tb }} cm / LK: {{ $p->lk ?? '-' }} cm</div>
                                    <div class="small text-muted">BB/U: 
                                        <span class="badge {{ $p->status_bb == 'N' ? 'bg-success' : (in_array($p->status_bb, ['T', '2T']) ? 'bg-warning' : ($p->status_bb == 'O' ? 'bg-danger' : 'bg-info')) }} fw-bold">
                                            {{ $p->status_bb }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 pt-2 border-top border-light gap-2">
                                <div class="d-flex flex-wrap gap-2">
                                    @if($p->vit_a == 'Biru')
                                        <span class="badge small" style="background-color: #e0f2fe; color: #0369a1;"><i class="fa-solid fa-capsules me-1"></i> Vit A Biru</span>
                                    @elseif($p->vit_a == 'Merah')
                                        <span class="badge small" style="background-color: #ffe4e6; color: #be123c;"><i class="fa-solid fa-capsules me-1"></i> Vit A Merah</span>
                                    @endif
                                    @if($p->asi_eksklusif)
                                        <span class="badge bg-soft-success text-success small"><i class="fa-solid fa-baby-carriage me-1"></i> ASI Eks</span>
                                    @endif
                                </div>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('pemeriksaan.show', $p->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Lihat Grafik KMS">
                                        <i class="fa-solid fa-chart-line text-success"></i>
                                    </a>
                                    <a href="{{ route('pemeriksaan.edit', $p->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border">
                                        <i class="fa-solid fa-edit text-warning"></i>
                                    </a>
                                    <form action="{{ route('pemeriksaan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pemeriksaan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted bg-white rounded-4 shadow-sm border">
                <i class="fa-solid fa-calendar-xmark fs-1 d-block mb-3 opacity-25"></i>
                Tidak ada data pemeriksaan di bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}.
            </div>
        @endforelse
        
        <div class="mt-4">
            {{ $pemeriksaans->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
