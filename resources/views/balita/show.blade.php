<x-app-layout>
    <div class="max-w-5xl mx-auto w-full px-2 md:px-4 py-3">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 d-flex align-items-center">
                <a href="{{ route('balita.index') }}" class="btn btn-light rounded-circle shadow-sm me-4" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold text-dark mb-0">Detail Profil Balita</h4>
                    <p class="text-muted mb-0 small">Informasi lengkap data balita terdaftar.</p>
                </div>
            </div>
        </div>

        @php
            $latestPemeriksaan = $balita->pemeriksaans()->orderBy('tgl_periksa', 'desc')->first();
            $isStunting = $latestPemeriksaan && $latestPemeriksaan->status_stunting == 'Stunting';
        @endphp

        <div class="flex flex-col gap-3 mb-4">
            @if($is2T)
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-0 d-flex align-items-center p-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-4 shadow-sm" style="width: 60px; height: 60px; min-width: 60px;">
                    <i class="fa-solid fa-triangle-exclamation text-danger fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Peringatan: Kondisi 2T Terdeteksi!</h5>
                    <p class="mb-0 text-dark opacity-75">Berat badan Balita ini **tidak naik 2 kali berturut-turut**. Segera laporkan ke Bidan Desa atau Petugas Gizi Puskesmas untuk penanganan lebih lanjut!</p>
                </div>
            </div>
            @endif

            @if($isStunting)
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-0 d-flex align-items-center p-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-4 shadow-sm" style="width: 60px; height: 60px; min-width: 60px;">
                    <i class="fa-solid fa-person-arrow-down-to-line text-warning fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Peringatan: Indikasi Stunting!</h5>
                    <p class="mb-0 text-dark opacity-75">Tinggi badan balita ini berada di bawah standar usianya (Indikasi Stunting). Segera koordinasikan dengan petugas kesehatan untuk audit gizi.</p>
                </div>
            </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4 w-full mx-auto">
            <div class="card-body p-5 md:p-8">
                <div class="d-flex align-items-center border-bottom pb-4 mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px;">
                        <i class="fa-solid fa-baby fs-1"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">{{ $balita->nama_balita }}</h4>
                        <span class="badge bg-info text-dark rounded-pill px-3">{{ $balita->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</span>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="text-muted fw-bold mb-3"><i class="fa-regular fa-id-card me-2"></i> Data Identitas</h6>
                        <div class="mb-3">
                            <small class="text-muted d-block">Nomor Induk Kependudukan (NIK)</small>
                            <span class="fw-bold text-dark fs-6">{{ $balita->nik }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Tanggal Lahir</small>
                            <span class="fw-bold text-dark fs-6">{{ \Carbon\Carbon::parse($balita->tgl_lahir)->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Umur Saat Ini</small>
                            <span class="fw-bold text-primary fs-6">{{ $balita->formatUmur() }}</span>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Berat Badan Lahir</small>
                                <span class="fw-bold text-dark fs-6">{{ $balita->bb_lahir }} kg</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Panjang Badan Lahir</small>
                                <span class="fw-bold text-dark fs-6">{{ $balita->pb_lahir }} cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-muted fw-bold mb-3"><i class="fa-solid fa-people-roof me-2"></i> Data Keluarga</h6>
                        <div class="mb-3">
                            <small class="text-muted d-block">Nama Orang Tua</small>
                            <span class="fw-bold text-dark fs-6">{{ $balita->nama_ortu }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">No. HP Orang Tua</small>
                            <span class="fw-bold text-dark fs-6">{{ $balita->no_hp_ortu }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Alamat RT</small>
                            <span class="fw-bold text-dark fs-6">{{ $balita->alamat_rt }}</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Status Ekonomi</small>
                            <span class="badge {{ $balita->status_ekonomi == 'Gakin' ? 'bg-danger' : 'bg-success' }} rounded-pill px-3">
                                {{ $balita->status_ekonomi }}
                            </span>
                        </div>

                        <hr class="my-4 opacity-25">

                        <h6 class="text-muted fw-bold mb-3"><i class="fa-solid fa-key me-2"></i> Akses Web Warga</h6>
                        <div class="mb-3">
                            <small class="text-muted d-block">Nomor KMS</small>
                            <span class="fw-bold text-success fs-6">{{ $balita->no_kms ?? 'Belum di-generate' }}</span>
                        </div>
                        <div class="mb-3">
                            <form id="formResetPin-{{ $balita->id }}" action="{{ route('balita.reset_pin', $balita->id) }}" method="POST">
                                @csrf
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3" onclick="confirmReset({{ $balita->id }})">
                                    <i class="fas fa-sync-alt me-1"></i> Generate / Reset PIN Baru
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-top d-flex justify-content-end gap-2">
                    <a href="{{ route('balita.edit', $balita->id) }}" class="btn btn-warning text-dark rounded-pill shadow-sm px-4 fw-bold">
                        <i class="fa-solid fa-pen-to-square me-2"></i> Ubah Data
                    </a>
                </div>
            </div>
        </div>

        <!-- KMS History Section -->
        <div class="card border-0 shadow-sm rounded-4 mb-5">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-chart-line text-success me-2"></i> Riwayat KMS & Antropometri</h5>
                
                <!-- Versi Desktop: Table -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4">Tgl Periksa</th>
                                <th class="py-3">Umur</th>
                                <th class="py-3">BB (kg)</th>
                                <th class="py-3">Status BB</th>
                                <th class="py-3">TB (cm)</th>
                                <th class="py-3">Status Stunting</th>
                                <th class="py-3">Status Gizi (BB/U)</th>
                                <th class="py-3 text-end px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $item)
                            @php $p = $item['data']; @endphp
                            <tr>
                                <td class="px-4 fw-bold">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d M Y') }}</td>
                                <td>{{ $p->umur_bulan }} Bulan</td>
                                <td>
                                    <span class="fw-bold">{{ $p->bb }}</span>
                                    @if($item['delta'] > 0)
                                        <small class="text-success ms-1">(+{{ $item['delta'] }})</small>
                                    @elseif($item['delta'] < 0)
                                        <small class="text-danger ms-1">({{ $item['delta'] }})</small>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status_bb == '2T')
                                        <span class="badge bg-danger rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Weight Faltering (2T)
                                        </span>
                                    @elseif($p->status_bb == 'T')
                                        <span class="badge bg-warning text-dark rounded-pill px-3">
                                            <i class="fa-solid fa-arrow-trend-down me-1"></i> Tidak Naik (T)
                                        </span>
                                    @elseif($p->status_bb == 'N')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                            <i class="fa-solid fa-arrow-trend-up me-1"></i> Naik (N)
                                        </span>
                                    @elseif($p->status_bb == 'B')
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">Baru (B)</span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">Lompat (O)</span>
                                    @endif
                                </td>
                                <td>{{ $p->tb }}</td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        @php
                                        $isStunting = in_array($p->status_stunting, ['Stunting', 'Pendek', 'Sangat Pendek']);
                                        @endphp
                                        <span class="badge {{ $isStunting ? 'bg-danger' : 'bg-success' }} bg-opacity-10 {{ $isStunting ? 'text-danger' : 'text-success' }}">
                                            {{ $p->status_stunting ?? 'Normal' }}
                                        </span>
                                        @if($p->status_bgm)
                                            <span class="badge bg-danger text-white rounded-pill px-3" style="font-size: 0.65rem;">
                                                <i class="fas fa-circle-exclamation me-1"></i> BGM (Bawah Garis Merah)
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $giziStatus = $p->status_gizi ?? 'Gizi Baik';
                                        $giziClass = 'bg-success text-success';
                                        if (in_array($giziStatus, ['Obesitas', 'Gizi Buruk / BGM', 'Gizi Buruk'])) {
                                            $giziClass = 'bg-danger text-danger';
                                        } elseif (in_array($giziStatus, ['Risiko Gizi Lebih', 'Gizi Lebih', 'Gizi Kurang'])) {
                                            $giziClass = 'bg-warning text-warning';
                                        }
                                    @endphp
                                    <span class="badge {{ $giziClass }} bg-opacity-10 rounded-pill px-3 py-2">
                                        {{ $giziStatus }}
                                    </span>
                                </td>
                                <td class="text-end px-4">
                                    <a href="{{ route('pemeriksaan.show', $p->id) }}" class="btn btn-sm btn-outline-success rounded-circle" title="Lihat Grafik KMS">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada riwayat pemeriksaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Versi Mobile: Card List -->
                <div class="d-flex flex-column gap-3 d-md-none">
                    @forelse($history as $item)
                        @php $p = $item['data']; @endphp
                        <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm w-full">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-dark mb-0">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d M Y') }}</h6>
                                <span class="badge bg-light text-dark">{{ $p->umur_bulan }} Bulan</span>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">BB (kg)</small>
                                    <span class="fw-bold">{{ $p->bb }}</span>
                                    @if($item['delta'] > 0) <small class="text-success">(+{{ $item['delta'] }})</small> @endif
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">TB (cm)</small>
                                    <span class="fw-bold">{{ $p->tb }}</span>
                                </div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">Status Pertumbuhan:</small>
                                @if($p->status_bb == '2T')
                                    <span class="badge bg-danger w-full text-center py-2">Weight Faltering (2T)</span>
                                @elseif($p->status_bb == 'T')
                                    <span class="badge bg-warning text-dark w-full text-center">Tidak Naik (T)</span>
                                @else
                                    <span class="badge bg-success w-full text-center">Naik (N)</span>
                                @endif
                            </div>
                            <div class="d-flex gap-2 border-top pt-3 mt-2">
                                <a href="{{ route('pemeriksaan.show', $p->id) }}" class="btn btn-success btn-sm flex-fill rounded-pill fw-bold">
                                    <i class="fa-solid fa-chart-line me-1"></i> Grafik KMS
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Belum ada riwayat pemeriksaan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmReset(id) {
            Swal.fire({
                title: 'Reset PIN Warga?',
                text: "PIN lama akan hangus dan diganti dengan PIN baru secara acak.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754', 
                cancelButtonColor: '#d33',     
                confirmButtonText: 'Ya, Reset Sekarang!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('formResetPin-' + id).submit();
                }
            })
        }
    </script>

    @if(session('pin_baru'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '<span style="font-weight: 900; letter-spacing: 1px;">AKSES LOGIN WARGA</span>',
                icon: 'success',
                html: `
                    <div class="text-center p-2">
                        <p class="text-muted mb-1" style="font-size: 0.85rem;">Nomor KMS Digital:</p>
                        <h4 class="fw-bold text-primary mb-4" style="letter-spacing: 1px;">{{ session('no_kms') }}</h4>
                        
                        <div class="rounded-4 shadow-sm mb-4 d-flex flex-column align-items-center justify-content-center" style="background: #1e293b; border: 1px solid rgba(255,255,255,0.1); padding: 1.5rem 1rem;">
                            <p class="text-white-50 mb-2 small text-uppercase fw-bold" style="letter-spacing: 2px; font-size: 0.65rem;">PIN Keamanan (6 Digit)</p>
                            <h2 class="fw-bold text-white mb-0" style="letter-spacing: 8px; font-family: 'Courier New', Courier, monospace; font-size: 2.5rem; white-space: nowrap;">{{ session('pin_baru') }}</h2>
                        </div>

                        <div class="alert alert-warning border-0 rounded-3 py-2 px-3 mb-0" style="background-color: #fff9db;">
                            <p class="mb-0 text-dark" style="font-size: 0.75rem; line-height: 1.4;">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i> <strong>PENTING:</strong> Harap catat atau foto PIN di atas sekarang.<br>
                                PIN ini tidak akan ditampilkan lagi demi keamanan.
                            </p>
                        </div>
                    </div>
                `,
                confirmButtonText: 'SAYA SUDAH MENCATAT PIN',
                confirmButtonColor: '#198754',
                allowOutsideClick: false,
                allowEscapeKey: false,
                width: '450px',
                padding: '2rem',
                customClass: {
                    title: 'pt-4',
                    confirmButton: 'rounded-pill px-5 py-2 fw-bold text-uppercase'
                }
            });
        });
    </script>
    @endif
</x-app-layout>
