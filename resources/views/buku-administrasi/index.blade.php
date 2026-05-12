<x-app-layout>
    <style>
        .table-sticky-wrapper {
            max-height: 70vh;
            overflow: auto;
        }
        .table-administrasi thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f1f5f9 !important;
            white-space: nowrap;
        }
        .sticky-col-no {
            position: sticky;
            left: 0;
            z-index: 11;
            background-color: #ffffff !important;
            border-right: 2px solid #e2e8f0 !important;
        }
        .sticky-col-nama {
            position: sticky;
            left: 50px;
            z-index: 11;
            background-color: #ffffff !important;
            border-right: 2px solid #e2e8f0 !important;
            min-width: 200px;
        }
        /* Sticky Column Aksi (Right) */
        .sticky-col-aksi {
            position: sticky;
            right: 0;
            z-index: 11;
            background-color: #ffffff !important;
            border-left: 2px solid #e2e8f0 !important;
            box-shadow: -2px 0 5px rgba(0,0,0,0.05);
        }
        thead th.sticky-col-no, thead th.sticky-col-nama, thead th.sticky-col-aksi {
            z-index: 12;
        }
        .table-administrasi td {
            white-space: nowrap;
        }
    </style>

    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-info bg-opacity-10 text-info rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-book-medical fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Buku Administrasi Posyandu</h4>
                    <p class="text-gray-500 mb-0 small">Register Imunisasi Bayi & Anak Desa Cempaka II.</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('buku-administrasi.cetak') }}" target="_blank" class="btn btn-outline-secondary btn-pill py-2">
                    <i class="fa-solid fa-print me-2"></i>Cetak
                </a>
                <a href="{{ route('buku-administrasi.create') }}" class="btn btn-success btn-pill shadow-sm py-2">
                    <i class="fa-solid fa-plus me-2"></i>Tambah Data
                </a>
            </div>
        </div>
    </div>



    <div class="card border-0 shadow-lg mb-5">
        <div class="card-body p-0">
            <!-- Versi Desktop: Table -->
            <div class="table-responsive table-sticky-wrapper d-none d-md-block">
                <table class="table table-modern table-borderless table-administrasi align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="sticky-col-no text-center" style="width: 50px;">NO</th>
                            <th class="sticky-col-nama">NAMA BAYI</th>
                            <th>NAMA ORTU</th>
                            <th>NIK</th>
                            <th>TGL LAHIR</th>
                            <th>L/P</th>
                            <th>ALAMAT</th>
                            <th class="text-center bg-soft-info">Hb0</th>
                            <th class="text-center bg-soft-info">BCG</th>
                            <th class="text-center bg-soft-primary">DPT 1</th>
                            <th class="text-center bg-soft-primary">DPT 2</th>
                            <th class="text-center bg-soft-primary">DPT 3</th>
                            <th class="text-center bg-soft-warning">POLIO 1</th>
                            <th class="text-center bg-soft-warning">POLIO 2</th>
                            <th class="text-center bg-soft-warning">POLIO 3</th>
                            <th class="text-center bg-soft-warning">POLIO 4</th>
                            <th class="text-center bg-soft-info">PCV 1</th>
                            <th class="text-center bg-soft-info">PCV 2</th>
                            <th class="text-center bg-soft-info">PCV 3</th>
                            <th class="text-center bg-soft-teal">IPV 1</th>
                            <th class="text-center bg-soft-teal">IPV 2</th>
                            <th class="text-center bg-soft-success">RV 1</th>
                            <th class="text-center bg-soft-success">RV 2</th>
                            <th class="text-center bg-soft-success">RV 3</th>
                            <th class="text-center bg-soft-danger">MR 1</th>
                            <th class="text-center bg-soft-danger">MR 2</th>
                            <th class="text-center">SERTIFIKAT</th>
                            <th class="text-center">KETERANGAN</th>
                            <th class="sticky-col-aksi text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $d)
                        <tr>
                            <td class="sticky-col-no text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="sticky-col-nama fw-bold text-dark">{{ $d->nama_bayi }}</td>
                            <td>{{ $d->nama_ortu }}</td>
                            <td><small class="text-muted">{{ $d->nik }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($d->tgl_lahir)->format('d/m/Y') }}</td>
                            <td><span class="badge-pill {{ $d->lp == 'L' ? 'badge-soft-primary' : 'badge-soft-danger' }}">{{ $d->lp }}</span></td>
                            <td>{{ $d->alamat }}</td>
                            <td class="text-center small">{{ $d->hb0 ? \Carbon\Carbon::parse($d->hb0)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->bcg ? \Carbon\Carbon::parse($d->bcg)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->dpt1 ? \Carbon\Carbon::parse($d->dpt1)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->dpt2 ? \Carbon\Carbon::parse($d->dpt2)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->dpt3 ? \Carbon\Carbon::parse($d->dpt3)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->polio1 ? \Carbon\Carbon::parse($d->polio1)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->polio2 ? \Carbon\Carbon::parse($d->polio2)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->polio3 ? \Carbon\Carbon::parse($d->polio3)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->polio4 ? \Carbon\Carbon::parse($d->polio4)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->pcv1 ? \Carbon\Carbon::parse($d->pcv1)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->pcv2 ? \Carbon\Carbon::parse($d->pcv2)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->pcv3 ? \Carbon\Carbon::parse($d->pcv3)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->ipv1 ? \Carbon\Carbon::parse($d->ipv1)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->ipv2 ? \Carbon\Carbon::parse($d->ipv2)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->rv1 ? \Carbon\Carbon::parse($d->rv1)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->rv2 ? \Carbon\Carbon::parse($d->rv2)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->rv3 ? \Carbon\Carbon::parse($d->rv3)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->mr1 ? \Carbon\Carbon::parse($d->mr1)->format('d/m/y') : '-' }}</td>
                            <td class="text-center small">{{ $d->mr2 ? \Carbon\Carbon::parse($d->mr2)->format('d/m/y') : '-' }}</td>
                            <td class="text-center"><span class="badge-pill {{ $d->sertifikat ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $d->sertifikat ?? '-' }}</span></td>
                            <td class="text-center"><small>{{ $d->keterangan }}</small></td>
                            <td class="sticky-col-aksi text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('buku-administrasi.edit', $d->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa-solid fa-pen" style="font-size: 0.8rem;"></i>
                                    </a>
                                    <form action="{{ route('buku-administrasi.destroy', $d->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-trash" style="font-size: 0.8rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="29" class="text-center py-5 text-muted">Belum ada data administrasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Versi Mobile: Card List -->
            <div class="d-flex flex-column gap-3 d-md-none p-3">
                @forelse($data as $index => $d)
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm w-full">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <small class="text-success fw-bold d-block mb-1">#{{ $index + 1 }} - Administrasi</small>
                                <h6 class="fw-bold text-dark mb-0">{{ $d->nama_bayi }}</h6>
                                <p class="text-muted small mb-0">Ortu: {{ $d->nama_ortu }}</p>
                            </div>
                            <span class="badge {{ $d->lp == 'L' ? 'bg-primary' : 'bg-danger' }} rounded-pill">
                                {{ $d->lp }}
                            </span>
                        </div>
                        
                        <div class="row g-2 border-top pt-2 mb-2">
                            <div class="col-6">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">NIK</small>
                                <span class="small fw-bold">{{ $d->nik }}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Tgl Lahir</small>
                                <span class="small fw-bold">{{ \Carbon\Carbon::parse($d->tgl_lahir)->format('d/m/Y') }}</span>
                            </div>
                        </div>

                        <div class="bg-light p-2 rounded-3 mb-3">
                            <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">Status Imunisasi Utama:</small>
                            <div class="d-flex flex-wrap gap-1">
                                @if($d->hb0) <span class="badge bg-info text-dark smaller" style="font-size: 0.6rem;">Hb0</span> @endif
                                @if($d->bcg) <span class="badge bg-info text-dark smaller" style="font-size: 0.6rem;">BCG</span> @endif
                                @if($d->dpt1) <span class="badge bg-primary smaller" style="font-size: 0.6rem;">DPT1</span> @endif
                                @if($d->polio1) <span class="badge bg-warning text-dark smaller" style="font-size: 0.6rem;">Polio1</span> @endif
                                @if($d->mr1) <span class="badge bg-danger smaller" style="font-size: 0.6rem;">MR1</span> @endif
                            </div>
                        </div>

                        <div class="d-flex gap-2 border-top pt-3">
                            <a href="{{ route('buku-administrasi.edit', $d->id) }}" class="btn btn-warning btn-sm flex-fill rounded-pill fw-bold">
                                <i class="fa-solid fa-pen me-1"></i> Edit
                            </a>
                            <form action="{{ route('buku-administrasi.destroy', $d->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">Belum ada data administrasi.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
