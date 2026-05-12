<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-venus-mars fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Data PUS / WUS</h4>
                    <p class="text-gray-500 mb-0 small">Pasangan Usia Subur & Wanita Usia Subur.</p>
                </div>
            </div>
            <div class="d-flex gap-2 button-wrapper">
                <button type="button" class="btn btn-outline-danger btn-pill btn-cetak" data-bs-toggle="modal" data-bs-target="#modalCetakPusWus">
                    <i class="fa-solid fa-file-pdf me-2"></i> Cetak Laporan
                </button>
                <a href="{{ route('pus-wus.create') }}" class="btn btn-warning btn-pill shadow-sm text-dark py-2 btn-tambah">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Data
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Cetak PUS/WUS -->
    <div class="modal fade" id="modalCetakPusWus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('pus-wus.cetakPdf') }}" method="GET" target="_blank">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Filter Laporan PUS/WUS</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4">
                        <p class="text-muted small">Pilih periode laporan untuk diunduh.</p>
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

    <div class="mb-5 mt-4">
        @forelse($data as $item)
            <div class="card card-data border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-warning border-4">
                <div class="card-body p-0">
                    <div class="d-flex align-items-stretch">
                        <!-- Sisi Kiri (Tanggal) -->
                        <div class="bg-warning bg-opacity-10 d-flex flex-column align-items-center justify-content-center px-3 text-warning" style="min-width: 80px;">
                            <div class="fw-bold fs-4">{{ \Carbon\Carbon::parse($item->tgl_data)->format('d') }}</div>
                            <div class="small text-uppercase fw-bold">{{ \Carbon\Carbon::parse($item->tgl_data)->translatedFormat('M') }}</div>
                            <div class="smaller opacity-50">{{ \Carbon\Carbon::parse($item->tgl_data)->format('Y') }}</div>
                        </div>
                        
                        <!-- Sisi Tengah (Info) -->
                        <div class="p-3 flex-grow-1">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h6 class="fw-bold mb-1 text-dark">Data Rekapitulasi Pasangan</h6>
                                    <p class="text-muted small mb-0">Statistik cakupan wilayah pada periode laporan ini.</p>
                                </div>
                                
                                <div class="col-md-3 mt-3 mt-md-0 border-start-md ps-md-4">
                                    <div class="d-flex gap-3">
                                        <div>
                                            <div class="fw-bold text-primary fs-5">{{ $item->jumlah_pus }}</div>
                                            <small class="text-muted uppercase smaller fw-bold">PUS</small>
                                        </div>
                                        <div class="border-start ps-3">
                                            <div class="fw-bold text-success fs-5">{{ $item->jumlah_wus }}</div>
                                            <small class="text-muted uppercase smaller fw-bold">WUS</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 text-md-end mt-3 mt-md-0">
                                    <div class="d-flex gap-1 justify-content-md-end">
                                        <a href="{{ route('pus-wus.edit', $item->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Ubah Data">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <form action="{{ route('pus-wus.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data PUS/WUS ini?')">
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
                <i class="fa-solid fa-users-slash fs-1 d-block mb-3 opacity-25"></i>
                Belum ada data PUS/WUS yang tercatat.
            </div>
        @endforelse
    </div>
</x-app-layout>
