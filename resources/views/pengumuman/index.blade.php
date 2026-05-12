<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-bullhorn fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Pengumuman Posyandu</h4>
                    <p class="text-gray-500 mb-0 small">Kelola papan informasi untuk dibaca warga.</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('pengumuman.create') }}" class="btn btn-primary btn-pill shadow-sm btn-tambah-info">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Informasi
                </a>
            </div>
        </div>
    </div>



    <div class="mt-4">
        @forelse($pengumumans as $p)
            <div class="card card-data border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-primary border-4">
                <div class="card-body p-0">
                    <div class="d-flex flex-column flex-md-row align-items-stretch">
                        <!-- Sisi Kiri (Tanggal) -->
                        <div class="bg-primary bg-opacity-10 d-flex flex-row flex-md-column align-items-center justify-content-center px-4 py-3 py-md-0 text-primary" style="min-width: 100px;">
                            <div class="d-flex flex-md-column align-items-center gap-2 gap-md-1 text-center">
                                <div class="fw-800 fs-3 mb-0 lh-1">{{ \Carbon\Carbon::parse($p->tanggal_kegiatan)->format('d') }}</div>
                                <div class="fw-bold small text-uppercase lh-1">{{ \Carbon\Carbon::parse($p->tanggal_kegiatan)->translatedFormat('M') }}</div>
                                <div class="smaller opacity-50 fw-bold d-none d-md-block">{{ \Carbon\Carbon::parse($p->tanggal_kegiatan)->format('Y') }}</div>
                            </div>
                        </div>

                        <!-- Sisi Tengah (Info) -->
                        <div class="p-3 flex-grow-1 d-flex flex-column justify-content-center">
                            <h6 class="fw-bold text-dark mb-1">{{ $p->judul }}</h6>
                            <p class="text-muted small mb-0 line-clamp-2">{{ $p->isi }}</p>
                        </div>

                        <!-- Sisi Kanan (Aksi) -->
                        <div class="p-3 d-flex align-items-center border-top border-md-top-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('pengumuman.edit', $p->id) }}" class="btn btn-warning text-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('pengumuman.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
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
                    <i class="fa-solid fa-bullhorn fs-1 text-light mb-3 d-block"></i>
                    Belum ada pengumuman yang tersedia.
                </div>
            </div>
        @endforelse
    </div>


</x-app-layout>
