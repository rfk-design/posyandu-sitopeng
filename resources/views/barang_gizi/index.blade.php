<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-box-archive fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Persediaan Barang Gizi</h4>
                    <p class="text-gray-500 mb-0 small">Kelola stok KMS, vitamin, oralit, dan tablet darah.</p>
                </div>
            </div>
            <div class="d-flex gap-2 button-wrapper header-button-wrapper">
                <button type="button" class="btn btn-outline-danger btn-pill shadow-sm btn-cetak" data-bs-toggle="modal" data-bs-target="#modalCetakBarangGizi">
                    <i class="fa-solid fa-file-pdf me-2"></i> Cetak Laporan
                </button>
                <a href="{{ route('barang-gizi.create') }}" class="btn btn-primary btn-pill shadow-sm btn-tambah btn-tambah-stok">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Stok Barang
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Cetak Barang Gizi -->
    <div class="modal fade" id="modalCetakBarangGizi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('barang-gizi.cetakPdf') }}" method="GET" target="_blank">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Filter Laporan Inventaris</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4">
                        <p class="text-muted small">Pilih periode laporan untuk diunduh.</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-uppercase">Bulan</label>
                                <select name="bulan" class="form-select rounded-3" required>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-uppercase">Tahun</label>
                                <select name="tahun" class="form-select rounded-3" required>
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



    <div class="mt-4">
        @forelse($barangGizis as $barang)
            <div class="card card-inventory card-data border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-primary border-4">
                <div class="card-body p-0">
                    <div class="d-flex align-items-stretch">
                        <!-- Sisi Kiri (Ikon) -->
                        <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center px-4 text-primary inventory-icon-section stock-icon-box" style="min-width: 90px;">
                            <div class="bg-white bg-opacity-50 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fa-solid fa-box-open fs-4"></i>
                            </div>
                        </div>

                        <!-- Sisi Tengah (Info Barang) -->
                        <div class="p-3 flex-grow-1 inventory-details">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="fw-bold text-dark mb-0 fs-5">{{ $barang->nama_barang }}</h6>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3">
                                    Stok: {{ $barang->sisa_bulan_ini }}
                                </span>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="text-muted small mb-1 stock-detail-text">
                                        <i class="fa-solid fa-circle-arrow-down text-success me-1"></i> Masuk: {{ $barang->diterima_bulan_ini }}
                                    </div>
                                    <div class="text-muted small stock-detail-text">
                                        <i class="fa-solid fa-circle-arrow-up text-danger me-1"></i> Keluar: {{ $barang->dikeluarkan_bulan_ini }}
                                    </div>
                                </div>
                                <div class="col-md-6 border-start-md ps-md-3">
                                    <div class="text-muted small mb-1 stock-detail-text">
                                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Sisa Bln Lalu: {{ $barang->sisa_bulan_lalu }}
                                    </div>
                                    @if($barang->keterangan)
                                        <div class="text-muted small">
                                            <i class="fa-solid fa-info-circle me-1"></i> {{ Str::limit($barang->keterangan, 30) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Sisi Kanan (Aksi) -->
                        <div class="p-3 d-flex align-items-center">
                            <div class="d-flex flex-column flex-md-row gap-2">
                                <a href="{{ route('barang-gizi.edit', $barang->id) }}" class="btn btn-warning text-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('barang-gizi.destroy', $barang->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data barang gizi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center py-5 text-muted">
                    <i class="fa-solid fa-box-open fs-1 text-light mb-3 d-block"></i>
                    Belum ada data barang gizi yang tersedia.
                </div>
            </div>
        @endforelse
    </div>
</x-app-layout>
