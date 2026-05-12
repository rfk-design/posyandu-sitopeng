<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-calendar-check fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Laporan Kegiatan</h4>
                    <p class="text-gray-500 mb-0 small">Data WUS, PUS, dan Petugas Posyandu.</p>
                </div>
            </div>
            <a href="{{ route('kegiatan.create') }}" class="btn btn-success btn-pill shadow-sm">
                <i class="fa-solid fa-plus me-2"></i> Tambah Kegiatan
            </a>
        </div>
    </div>



    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-0">
            <!-- Versi Desktop: Table -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Tanggal</th>
                            <th class="py-3">Jml WUS</th>
                            <th class="py-3">Jml PUS</th>
                            <th class="py-3">Petugas Hadir</th>
                            <th class="pe-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kegiatans as $k)
                            <tr>
                                <td class="ps-4 py-3 fw-bold">{{ $k->created_at->format('d/m/Y') }}</td>
                                <td class="py-3">{{ $k->jumlah_wus }}</td>
                                <td class="py-3">{{ $k->jumlah_pus }}</td>
                                <td class="py-3">{{ Str::limit($k->kehadiran_petugas, 30) }}</td>
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('kegiatan.edit', $k->id) }}" class="btn btn-sm btn-warning text-dark rounded-pill">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('kegiatan.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Versi Mobile: Card List -->
            <div class="d-flex flex-column gap-3 d-md-none p-3">
                @forelse($kegiatans as $k)
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm w-full">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-calendar-day text-success me-2"></i>{{ $k->created_at->format('d M Y') }}</h6>
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="bg-light p-2 rounded-3 text-center">
                                    <small class="text-muted d-block">Jml WUS</small>
                                    <span class="fw-bold">{{ $k->jumlah_wus }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-2 rounded-3 text-center">
                                    <small class="text-muted d-block">Jml PUS</small>
                                    <span class="fw-bold">{{ $k->jumlah_pus }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Petugas Hadir:</small>
                            <span class="text-sm text-dark">{{ $k->kehadiran_petugas }}</span>
                        </div>

                        <div class="d-flex gap-2 border-top pt-3">
                            <a href="{{ route('kegiatan.edit', $k->id) }}" class="btn btn-warning btn-sm flex-fill rounded-pill fw-bold">
                                <i class="fa-solid fa-pen me-1"></i> Edit
                            </a>
                            <form action="{{ route('kegiatan.destroy', $k->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">Belum ada data kegiatan.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
