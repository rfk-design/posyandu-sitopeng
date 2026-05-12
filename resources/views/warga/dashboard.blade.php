<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga - Posyandu Cempaka II</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #f3e8ff 100%) !important;
            background-attachment: fixed !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            width: 100vw;
        }

        @media (max-width: 767.98px) {
            html, body {
                width: 100vw !important;
                overflow-x: hidden !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .navbar-warga {
                width: 100vw !important;
                border-radius: 0 !important;
                padding-left: 1.5rem !important;
                padding-right: 1.5rem !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            /* Suntik Jarak Ekstra di Konten Utama agar tidak tertutup nav */
            .container-fluid {
                padding-bottom: 150px !important;
            }
        }

        .navbar-warga {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 2px solid rgba(255, 255, 255, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }
        .card, .card-kms {
            border-radius: 20px;
            border: 2px solid rgba(255, 255, 255, 1) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .stat-card {
            border-radius: 20px;
            padding: 24px;
            border: 2px solid rgba(255, 255, 255, 1);
            height: 100%;
            transition: all 0.4s ease;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        .stat-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 1) !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }
        /* Vibrant Tints for Stats */
        .bg-soft-rose { background: rgba(255, 228, 230, 0.6) !important; color: #be123c; }
        .bg-soft-blue { background: rgba(224, 242, 254, 0.6) !important; color: #0369a1; }
        .bg-soft-purple { background: rgba(243, 232, 255, 0.6) !important; color: #7e22ce; }
        .bg-soft-emerald { background: rgba(209, 250, 229, 0.6) !important; color: #047857; }
        
        .chart-container {
            position: relative;
            height: 320px;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .text-poetic {
            letter-spacing: -0.03em;
            line-height: 1.2;
            color: #0f172a;
            font-weight: 800;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 1) !important;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        .alert {
            border: 2px solid rgba(255, 255, 255, 1) !important;
            border-radius: 20px;
            backdrop-filter: blur(5px);
            background: rgba(255, 255, 255, 0.7) !important;
        }
        .text-muted-dark {
            color: #475569;
            font-weight: 500;
        }
        .metric-value {
            color: #0f172a;
            font-weight: 800;
        }

        /* Global Scrollbar Hide */
        html, body, .no-scrollbar {
            -ms-overflow-style: none !important;  /* IE and Edge */
            scrollbar-width: none !important;  /* Firefox */
        }

        html::-webkit-scrollbar, 
        body::-webkit-scrollbar, 
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
        }
    </style>
</head>
<body>
    <!-- Flattened Header & Hero Section -->
    <div class="container-fluid px-4 px-lg-5 pt-4 pb-0 overflow-hidden">
        <!-- Branding Row -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <img src="{{ asset('images/logo-posyandu.png') }}" alt="Logo" style="height: 38px; width: auto;">
                <div class="lh-1">
                    <h5 class="fw-800 text-dark mb-0" style="font-size: 1.1rem; letter-spacing: -0.5px;">Posyandu</h5>
                    <small class="fw-bold opacity-75" style="color: #2d3436; font-size: 0.75rem;">Cempaka II</small>
                </div>
            </div>

            <form id="logout-form-warga" action="{{ route('warga.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="button" onclick="confirmLogoutWarga()" class="btn btn-light rounded-pill px-3 px-md-4 py-2 fw-800 shadow-sm border-0 small d-flex align-items-center">
                    <i class="fa-solid fa-xmark me-0 me-sm-2 text-danger fs-6"></i> <span class="d-none d-sm-inline">Keluar</span>
                </button>
            </form>

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                function confirmLogoutWarga() {
                    Swal.fire({
                        title: 'Istirahat sejenak?',
                        text: "Catatan kasih sayang Anda tersimpan dengan aman.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#fb7185',
                        cancelButtonColor: '#94a3b8',
                        confirmButtonText: 'Ya, Selesai',
                        cancelButtonText: 'Kembali',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-5 border-0 shadow-lg'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('logout-form-warga').submit();
                        }
                    });
                }
            </script>
        </div>

        <!-- Hero Content Row -->
        <div class="row align-items-start mb-4">
            <div class="col-md-7 mb-4 mb-md-0">
                <h1 class="fw-800 text-dark mb-2 text-poetic fs-3 fs-md-2 fs-lg-1">Merawat Tumbuh,<br>Menyulam Harapan.</h1>
                <p class="text-muted-dark mb-4 fs-6" style="max-width: 500px;">Pantau setiap langkah kecil tumbuh kembang buah hati Anda. Karena setiap catatan adalah jejak kasih sayang yang tak ternilai.</p>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle shadow-sm p-1" style="width: 60px; height: 60px; border: 3px solid rgba(255,255,255,0.6); background: rgba(255,255,255,0.2); backdrop-filter: blur(5px);">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($balita->nama_balita) }}&background=fecdd3&color=e11d48&bold=true" class="rounded-circle w-100 h-100" alt="Avatar">
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0">Ananda {{ $balita->nama_balita }}</h4>
                        <span class="small text-rose-500 fw-bold" style="color: #e11d48;"><i class="fa-regular fa-id-badge me-1"></i> {{ $balita->no_kms }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card border-0 glass-panel shadow-sm p-4 border-top border-rose border-4">
                    <h6 class="fw-bold small text-muted mb-3 d-flex align-items-center">
                        <i class="fa-regular fa-address-card me-2 opacity-50"></i> Informasi Profil
                    </h6>
                    <div class="row g-2 small">
                        <div class="col-5 text-muted">Orang Tua</div>
                        <div class="col-7 fw-bold text-dark">: {{ $balita->nama_ortu }}</div>
                        
                        <div class="col-5 text-muted">Hari Lahir</div>
                        <div class="col-7 fw-bold text-dark">: {{ \Carbon\Carbon::parse($balita->tgl_lahir)->translatedFormat('d F Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Row -->
        <div class="row g-3 mt-4 mb-5">
            <!-- Atas (3 Item) -->
            <div class="col-12 col-md-4 col-lg mb-3 mb-md-0">
                <div class="stat-card bg-soft-rose shadow-sm">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="d-block opacity-75 mb-1 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Berat Terakhir</small>
                            <h3 class="metric-value mb-0">{{ $balita->pemeriksaans->last()->bb ?? '-' }} <small class="fs-6 fw-normal">kg</small></h3>
                        </div>
                        <i class="fa-regular fa-star opacity-25 fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 col-lg mb-3 mb-md-0">
                <div class="stat-card bg-soft-blue shadow-sm">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="d-block opacity-75 mb-1 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Tinggi Terakhir</small>
                            <h3 class="metric-value mb-0">{{ $balita->pemeriksaans->last()->tb ?? '-' }} <small class="fs-6 fw-normal">cm</small></h3>
                        </div>
                        <i class="fa-regular fa-compass opacity-25 fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 col-lg mb-3 mb-md-0">
                <div class="stat-card bg-soft-purple shadow-sm">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="d-block opacity-75 mb-1 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Umur Saat Ini</small>
                            <h3 class="metric-value mb-0">{{ $balita->formatUmur() }}</h3>
                        </div>
                        <i class="fa-regular fa-hourglass opacity-25 fs-4"></i>
                    </div>
                </div>
            </div>

            <!-- Bawah (2 Item) -->
            <div class="col-12 col-md-6 col-lg mb-3 mb-md-0">
                <div class="stat-card {{ ($isStunting ?? false) ? 'bg-soft-rose text-danger' : 'bg-soft-emerald text-success' }} shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="d-block opacity-75 mb-1 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Status Stunting</small>
                            <h5 class="metric-value mb-0">
                                @if($isStunting ?? false)
                                    <i class="fa-regular fa-face-frown me-1"></i> Terdeteksi
                                @else
                                    <i class="fa-regular fa-face-smile-beam me-1"></i> Normal
                                @endif
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg mb-3 mb-md-0">
                <div class="stat-card bg-soft-blue text-primary shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="d-block opacity-75 mb-1 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Status Gizi</small>
                            <h5 class="metric-value mb-0">
                                <i class="fa-regular fa-heart me-1"></i> {{ $status_gizi ?? 'Baik' }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Alerts & Status -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-10 col-lg-8">
                @if(($isStunting ?? false) || ($isRisikoGizi ?? false) || ($isPerluPantauan ?? false))
                    @isset($isStunting)
                        @if($isStunting)
                            <div class="alert alert-danger border-0 bg-soft-rose shadow-sm mb-4 d-flex align-items-start p-4 rounded-4">
                                <i class="fa-regular fa-bell fs-3 me-3 text-danger mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1 text-danger">Catatan Tumbuh Kembang</h6>
                                    <p class="small mb-0 text-dark opacity-75">Tinggi badan Ananda memerlukan perhatian lebih. Mari diskusikan pola asuh dan nutrisi bersama kami.</p>
                                </div>
                            </div>
                        @endif
                    @endisset

                    @isset($isRisikoGizi)
                        @if($isRisikoGizi)
                            <div class="alert alert-danger border-0 bg-soft-rose shadow-sm mb-4 d-flex align-items-start p-4 rounded-4">
                                <i class="fa-regular fa-circle-exclamation fs-3 me-3 text-danger mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1 text-danger">Perlu Perhatian Segera</h6>
                                    <p class="small mb-0 text-dark opacity-75">Berat badan Ananda tidak naik atau masuk kategori BGM. Segera hubungi Kader untuk dukungan nutrisi.</p>
                                </div>
                            </div>
                        @endif
                    @endisset

                    @isset($isPerluPantauan)
                        @if($isPerluPantauan)
                            <div class="alert alert-primary border-0 bg-soft-purple shadow-sm mb-4 d-flex align-items-start p-4 rounded-4">
                                <i class="fa-regular fa-lightbulb fs-3 me-3 text-primary mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1 text-primary">Mari Pantau Lebih Dekat</h6>
                                    <p class="small mb-0 text-dark opacity-75">Kenaikan berat badan Ananda bulan ini belum mencapai target. Pastikan asupan nutrisi tetap terjaga ya Bunda.</p>
                                </div>
                            </div>
                        @endif
                    @endisset
                @elseif(($evaluasiBB['status'] ?? '') == 'N')
                    <div class="alert alert-success border-0 bg-soft-emerald shadow-sm d-flex align-items-start p-4 rounded-4">
                        <i class="fa-regular fa-face-smile-wink fs-3 me-3 text-success mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1 text-success">Kabar Bahagia Hari Ini</h6>
                            <p class="small mb-0 text-dark opacity-75">{{ $evaluasiBB['pesan'] }} (Naik {{ $evaluasiBB['delta'] }}gr). Pertahankan ya Bunda!</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- KMS Chart Card -->
        <div class="card card-kms mb-5 border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-5">
                    <div class="w-100">
                        <h5 class="fw-bold mb-1 text-dark"><i class="fa-regular fa-chart-bar text-rose-500 me-2" style="color: #fb7185;"></i> Grafik Cinta Bunda</h5>
                        <p class="text-muted small mb-0">Visualisasi perjalanan tumbuh kembang Ananda.</p>
                    </div>
                    <span class="badge bg-white bg-opacity-50 text-muted border-0 rounded-pill px-3 py-2 small fw-normal whitespace-nowrap">Update: {{ \Carbon\Carbon::parse($balita->pemeriksaans->last()->tgl_periksa ?? now())->translatedFormat('d F Y') }}</span>
                </div>
                
                <div class="chart-container">
                    <canvas id="kmsChart"></canvas>
                </div>

                <div class="mt-5 p-4 rounded-4" style="background: rgba(255, 241, 242, 0.4); border: 1px solid rgba(255, 228, 230, 0.6); backdrop-filter: blur(5px);">
                    <h6 class="fw-bold small mb-2 text-rose-600" style="color: #e11d48;"><i class="fa-regular fa-comment-dots me-2"></i> Surat Kecil untuk Bunda:</h6>
                    <p class="small text-muted mb-0 lh-base">
                        @php
                            $lastExam = $balita->pemeriksaans->last();
                            $umur = $lastExam->umur_bulan ?? 0;
                            $isPoorGrowth = $isStunting || in_array($status_gizi, ['Gizi Kurang', 'Gizi Buruk', 'Gizi Buruk / BGM', 'Risiko Gizi Buruk (Turun/Tetap)']);
                        @endphp

                        @if($umur <= 6)
                            Berikan ASI Eksklusif sesering mungkin tanpa tambahan makanan lain. ASI adalah harta karun terbaik untuk kekebalan tubuh Ananda di awal langkahnya.
                        @elseif($umur > 6 && $umur <= 24)
                            Lanjutkan MP-ASI bergizi seimbang. Tambahkan protein hewani (telur/ikan) untuk menyulam kekuatan tubuhnya, dan tetap berikan pelukan hangat ASI hingga usia 2 tahun.
                        @else
                            Ananda kini sudah bisa menikmati menu keluarga. Pastikan piringnya penuh dengan warna sayur dan protein hewani, agar ia tumbuh menjadi pribadi yang tangguh.
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- History Table (Mobile-friendly) -->
        <div class="card card-kms border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fa-regular fa-calendar-check text-primary me-2"></i> Jejak Penimbangan</h5>
                        <p class="text-muted small mb-0">Catatan rekam medis Ananda dari waktu ke waktu.</p>
                    </div>
                    <a href="{{ route('warga.cetakPdf', $balita->id) }}" target="_blank" class="btn btn-rose rounded-pill px-4 shadow-sm fw-bold border-0 text-white" style="background-color: #fb7185;">
                        <i class="fa-regular fa-file-pdf me-1"></i> Unduh PDF
                    </a>
                </div>
                <!-- Desktop Table View -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle border-0">
                        <thead class="bg-light bg-opacity-50">
                            <tr>
                                <th class="border-0 ps-3 py-3 text-muted small text-uppercase fw-bold">Bulan</th>
                                <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Umur</th>
                                <th class="border-0 py-3 text-muted small text-uppercase fw-bold">BB (kg)</th>
                                <th class="border-0 py-3 text-muted small text-uppercase fw-bold">TB (cm)</th>
                                <th class="border-0 py-3 text-muted small text-uppercase fw-bold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($balita->pemeriksaans as $pemeriksaan)
                            <tr class="border-bottom border-light">
                                <td class="ps-3 py-4 fw-bold text-dark">{{ \Carbon\Carbon::parse($pemeriksaan->tgl_periksa)->translatedFormat('M Y') }}</td>
                                <td class="py-4">{{ $pemeriksaan->umur_bulan }} bln</td>
                                <td class="py-4 fw-bold text-rose-600" style="color: #e11d48;">{{ $pemeriksaan->bb }}</td>
                                <td class="py-4">{{ $pemeriksaan->tb }}</td>
                                <td class="py-4">
                                    @if($pemeriksaan->status_bb == '2T')
                                        <span class="badge bg-soft-rose text-danger rounded-pill px-3 py-2">
                                            <i class="fa-regular fa-circle-xmark me-1"></i> 2T
                                        </span>
                                    @elseif($pemeriksaan->status_bb == 'T')
                                        <span class="badge bg-soft-purple text-primary rounded-pill px-3 py-2">
                                            <i class="fa-regular fa-circle-down me-1"></i> Tidak Naik
                                        </span>
                                    @elseif($pemeriksaan->status_bb == 'N')
                                        <span class="badge bg-soft-emerald text-success rounded-pill px-3 py-2">
                                            <i class="fa-regular fa-circle-check me-1"></i> Naik (N)
                                        </span>
                                    @elseif($pemeriksaan->status_bb == 'B')
                                        <span class="badge bg-soft-blue text-primary rounded-pill px-3 py-2">Baru (B)</span>
                                    @else
                                        <span class="badge bg-light text-muted rounded-pill px-3 py-2">Lompat</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fa-regular fa-folder-open fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <span class="text-muted small">Belum ada riwayat penimbangan.</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List View -->
                <div class="d-md-none no-scrollbar" style="overflow-x: hidden;">
                    @forelse($balita->pemeriksaans->reverse() as $pemeriksaan)
                    <div class="p-4 rounded-4 bg-white shadow-sm border mb-3" style="border: 1px solid rgba(0,0,0,0.05) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-800 mb-0 text-dark">{{ \Carbon\Carbon::parse($pemeriksaan->tgl_periksa)->translatedFormat('F Y') }}</h6>
                            @if($pemeriksaan->status_bb == 'N')
                                <span class="badge bg-soft-emerald text-success rounded-pill px-3">Naik</span>
                            @elseif($pemeriksaan->status_bb == 'T' || $pemeriksaan->status_bb == '2T')
                                <span class="badge bg-soft-rose text-danger rounded-pill px-3">Pantau</span>
                            @else
                                <span class="badge bg-light text-muted rounded-pill px-3">Data</span>
                            @endif
                        </div>
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <small class="text-muted d-block small">Umur</small>
                                <span class="fw-bold">{{ $pemeriksaan->umur_bulan }} bln</span>
                            </div>
                            <div class="col-4 border-start border-end">
                                <small class="text-muted d-block small">Berat</small>
                                <span class="fw-bold text-rose-500">{{ $pemeriksaan->bb }} kg</span>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block small">Tinggi</small>
                                <span class="fw-bold">{{ $pemeriksaan->tb }} cm</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <span class="text-muted small">Belum ada riwayat penimbangan.</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Script for Chart.js -->
    <script>
        const ctx = document.getElementById('kmsChart').getContext('2d');
        
        // Data dari PHP
        const labels = {!! json_encode($balita->pemeriksaans->pluck('umur_bulan')->map(function($u) { return $u . ' bln'; })) !!};
        const dataBB = {!! json_encode($balita->pemeriksaans->pluck('bb')) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Berat Badan (kg)',
                    data: dataBB,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
