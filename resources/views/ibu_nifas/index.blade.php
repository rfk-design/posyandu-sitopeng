<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 text-danger rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-heart-pulse fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Ibu Nifas & Vitamin A</h4>
                    <p class="text-gray-500 mb-0 small">Pemantauan masa nifas dan pemberian kapsul Vit A.</p>
                </div>
            </div>
            <div class="d-flex gap-2 button-wrapper">
                <button type="button" class="btn btn-outline-danger btn-pill btn-cetak" data-bs-toggle="modal" data-bs-target="#modalCetakNifas">
                    <i class="fa-solid fa-file-pdf me-2"></i> Cetak Laporan
                </button>
                <a href="{{ route('ibu-nifas.create') }}" class="btn btn-danger btn-pill shadow-sm py-2 btn-tambah">
                    <i class="fa-solid fa-plus me-2"></i> Catat Nifas
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Cetak Nifas -->
    <div class="modal fade" id="modalCetakNifas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('ibu-nifas.cetakPdf') }}" method="GET" target="_blank">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Filter Laporan Nifas</h5>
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

    <div class="mb-5 mt-4">
        @forelse($nifas as $item)
            <div class="card card-data border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-danger border-4">
                <div class="card-body p-0">
                    <div class="d-flex align-items-stretch">
                        <!-- Sisi Kiri (Tanggal) -->
                        <div class="bg-danger bg-opacity-10 d-flex flex-column align-items-center justify-content-center px-3 text-danger" style="min-width: 80px;">
                            <div class="fw-bold fs-4">{{ \Carbon\Carbon::parse($item->tgl_periksa)->format('d') }}</div>
                            <div class="small text-uppercase fw-bold">{{ \Carbon\Carbon::parse($item->tgl_periksa)->translatedFormat('M') }}</div>
                            <div class="smaller opacity-50">{{ \Carbon\Carbon::parse($item->tgl_periksa)->format('Y') }}</div>
                        </div>
                        
                        <!-- Sisi Tengah (Info) -->
                        <div class="p-3 flex-grow-1">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-0 text-dark">{{ $item->nama_ibu ?? ($item->ibu->nama_ibu ?? 'Nama tidak tersedia') }}</h6>
                                    <span class="badge {{ $item->status_nifas ? 'bg-soft-success text-success' : 'bg-soft-secondary text-secondary' }} mt-1">
                                        Nifas: {{ $item->status_nifas ? 'Ya' : 'Tidak' }}
                                    </span>
                                </div>
                                
                                <div class="col-md-5 mt-3 mt-md-0 border-start-md ps-md-4">
                                    <div class="d-flex gap-2">
                                        <div>
                                            <small class="text-muted d-block">Vit A (1)</small>
                                            <span class="fw-bold small">{{ $item->tgl_vit_a_1 ? \Carbon\Carbon::parse($item->tgl_vit_a_1)->format('d/m/Y') : '-' }}</span>
                                        </div>
                                        <div class="border-start ps-2">
                                            <small class="text-muted d-block">Vit A (2)</small>
                                            <span class="fw-bold small">{{ $item->tgl_vit_a_2 ? \Carbon\Carbon::parse($item->tgl_vit_a_2)->format('d/m/Y') : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 text-md-end mt-3 mt-md-0">
                                    <div class="d-flex gap-1 justify-content-md-end">
                                        <a href="{{ route('ibu-nifas.edit', $item->id) }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border" title="Ubah Data">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <form action="{{ route('ibu-nifas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan nifas ini?')">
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
                <i class="fa-solid fa-heart-crack fs-1 d-block mb-3 opacity-25"></i>
                Belum ada catatan pemeriksaan nifas.
            </div>
        @endforelse
    </div>
</x-app-layout>
