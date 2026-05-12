<x-app-layout>
    <style>
        @media (max-width: 767.98px) {
            body, .container, .container-fluid, .row-mobile-fix {
                padding-left: 0 !important;
                padding-right: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden;
            }
            .mobile-card-edge {
                width: calc(100% - 32px) !important;
                margin-left: 16px !important;
                margin-right: 16px !important;
                border-radius: 20px !important;
                border: none !important;
                margin-bottom: 1rem !important;
            }
            .header-glass-mobile {
                width: calc(100% - 32px) !important;
                margin-left: 16px !important;
                margin-right: 16px !important;
                border-radius: 20px !important;
                padding: 20px 15px !important;
                margin-bottom: 1rem !important;
            }
            .navbar {
                width: 100% !important;
                border-radius: 0 !important;
            }
        }

        /* KMS Specific Aesthetic */
        .card-kms {
            border-radius: 20px !important;
            overflow: hidden !important;
            border: none !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        }

        .kms-header {
            border-radius: 20px !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
        }
    </style>
    <div class="container-fluid px-0 px-md-4 py-0 py-md-3 overflow-x-hidden mobile-full-width-container">
        <div class="bg-white bg-opacity-80 backdrop-blur-md kms-header shadow-sm p-3 p-md-4 mb-4 d-flex flex-column flex-md-row align-items-center gap-3 header-glass-mobile" style="background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: none;">
            <div class="d-flex align-items-center w-100 w-md-auto gap-3">
                <a href="{{ route('pemeriksaan.index') }}" class="btn btn-light rounded-circle shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                    <i class="fa-solid fa-chart-line fs-5"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-4">Grafik KMS Balita</h5>
                    <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Nama: <span class="fw-bold text-primary">{{ $pemeriksaan->balita->nama_balita }}</span></p>
                </div>
            </div>
            <div class="w-100 w-md-auto ms-0 ms-md-auto">
                <a href="{{ route('warga.cetakPdf', $pemeriksaan->balita_id) }}" target="_blank" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold w-100 mt-2 mt-md-0">
                    <i class="fa-solid fa-file-pdf me-2"></i> Download KMS (PDF)
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4 mx-0 mx-md-n2 row-mobile-fix">
            <div class="col-12 col-md-6 px-0 px-md-2">
                <div class="card border-0 shadow-sm card-kms h-100 mobile-card-edge">
                    <div class="card-body p-4">
                        <small class="text-muted d-block mb-2 fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Status Stunting (TB/U)</small>
                        <span class="badge {{ in_array($pemeriksaan->status_stunting, ['Stunting', 'Pendek', 'Sangat Pendek']) ? 'bg-danger' : 'bg-success' }} bg-opacity-10 {{ in_array($pemeriksaan->status_stunting, ['Stunting', 'Pendek', 'Sangat Pendek']) ? 'text-danger' : 'text-success' }} w-100 py-3 rounded-3 fs-6">
                            <i class="fa-solid fa-person-arrow-up-to-line me-2"></i> {{ $pemeriksaan->status_stunting == 'Stunting' ? 'Pendek' : ($pemeriksaan->status_stunting ?? 'Normal') }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 px-0 px-md-2">
                <div class="card border-0 shadow-sm card-kms h-100 mobile-card-edge">
                    <div class="card-body p-4">
                        <small class="text-muted d-block mb-2 fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Status Berat Badan (BB/U)</small>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center bg-primary bg-opacity-10 p-2 rounded-3 text-primary px-3">
                                <span class="small fw-bold">Tren Pertumbuhan</span>
                                <span class="fw-bold">
                                    @if($pemeriksaan->status_bb == 'N') 
                                        <span class="badge bg-success px-3">Naik (N)</span>
                                    @elseif($pemeriksaan->status_bb == 'T') 
                                        <span class="badge bg-warning px-3 text-dark">Turun/Tetap (T)</span>
                                    @elseif($pemeriksaan->status_bb == '2T') 
                                        <span class="badge bg-warning px-3 text-dark">2T (Bahaya)</span>
                                    @elseif($pemeriksaan->status_bb == 'O') 
                                        <span class="badge bg-danger px-3">Kosong (O)</span>
                                    @else 
                                        <span class="badge bg-info px-3">Baru (B)</span>
                                    @endif
                                </span>
                            </div>
                            @php
                                $giziClass = 'bg-success bg-opacity-10 text-success';
                                $giziStyle = '';
                                
                                if (in_array($pemeriksaan->status_gizi, ['Obesitas', 'Gizi Buruk / BGM', 'Gizi Buruk'])) {
                                    $giziClass = 'bg-danger bg-opacity-10 text-danger';
                                } elseif ($pemeriksaan->status_gizi == 'Gizi Lebih') {
                                    $giziClass = '';
                                    $giziStyle = 'background-color: #ffe5ec; color: #ff0054;';
                                } elseif (in_array($pemeriksaan->status_gizi, ['Risiko Gizi Lebih', 'Gizi Kurang'])) {
                                    $giziClass = 'bg-warning bg-opacity-10 text-warning';
                                }
                            @endphp
                            <div class="d-flex justify-content-between align-items-center {{ $giziClass }} p-2 rounded-3 px-3" style="{{ $giziStyle }}">
                                <span class="small fw-bold">Klasifikasi Gizi</span>
                                <span class="fw-bold">{{ $pemeriksaan->status_gizi ?? 'Gizi Baik' }}</span>
                            </div>
                            @if($pemeriksaan->vit_a !== 'Tidak' && !empty($pemeriksaan->vit_a))
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-3 px-3 mt-2" style="{{ $pemeriksaan->vit_a == 'Biru' ? 'background-color: #e0f2fe; color: #0369a1;' : 'background-color: #ffe4e6; color: #be123c;' }}">
                                <span class="small fw-bold">Pemberian Vitamin A</span>
                                <span class="fw-bold"><i class="fa-solid fa-capsules me-1"></i> {{ $pemeriksaan->vit_a }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm card-kms mb-5 overflow-hidden chart-card-mobile mobile-card-edge">
            <div class="card-body p-2 p-md-4 px-0 px-md-4">
                <h6 class="fw-bold mb-4 text-center small md:fs-6 px-3">Kurva Pertumbuhan Berat Badan terhadap Umur (KMS)</h6>
                
                <div class="chart-wrapper no-scrollbar" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <div style="min-width: 700px; position: relative; height: 400px; md:height: 500px;">
                        <canvas id="kmsChart"></canvas>
                    </div>
                </div>

                <div class="text-center mt-3 mb-4 d-md-none">
                    <div class="d-inline-flex align-items-center bg-light px-3 py-1 rounded-pill">
                        <i class="fa-solid fa-arrows-left-right text-muted me-2 small"></i>
                        <small class="text-muted fw-bold" style="font-size: 0.7rem;">Geser ke samping untuk melihat grafik lengkap</small>
                    </div>
                </div>

                <!-- Custom HTML Legend (2 Columns on Mobile) -->
                <div class="mt-4 px-3">
                    <div class="row row-cols-2 row-cols-md-4 g-2 justify-content-center">
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #ef4444; display: inline-block;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Obesitas (+3 SD)</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #f59e0b; display: inline-block;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Risiko Lebih (+2 SD)</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #10b981; display: inline-block;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Normal (Gizi Baik)</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle border border-dark" style="width: 10px; height: 10px; background: transparent; display: inline-block; border: 2px dashed #059669 !important;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Garis Median</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #10b981; opacity: 0.5; display: inline-block;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Bawah Normal (-2 SD)</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #f59e0b; opacity: 0.5; display: inline-block;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Zona Waspada (-3 SD)</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #ef4444; opacity: 0.5; display: inline-block;"></span>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">Zona BGM</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle" style="width: 10px; height: 10px; background: #000000; display: inline-block;"></span>
                                <span class="text-dark fw-bold" style="font-size: 0.65rem;">Data Pertumbuhan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 d-md-none border-top pt-3">
                    <small class="text-muted fw-bold" style="font-size: 0.7rem;"><i class="fa-solid fa-magnifying-glass-plus me-1"></i>Gunakan dua jari untuk zoom grafik</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Chart.js & Zoom Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/hammerjs@2.0.8"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1/dist/chartjs-plugin-zoom.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('kmsChart').getContext('2d');

            const dataRiwayat = @json($riwayat);
            const kmsStandard = @json($kmsData);

            const titikAnak = dataRiwayat.map(item => ({
                x: item.umur_bulan,
                y: parseFloat(item.bb)
            }));

            // Sumbu X: 0 - 60
            const labels = Array.from({length: 61}, (_, i) => i);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Batas Obesitas (+3 SD)',
                            data: kmsStandard.sd3p,
                            borderColor: '#ef4444',
                            borderWidth: 1.5,
                            pointRadius: 0,
                            fill: false,
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Zona Risiko BB Lebih (+2 SD)',
                            data: kmsStandard.sd2p,
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            borderColor: '#f59e0b',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: '-1',
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Zona Normal (Gizi Baik)',
                            data: kmsStandard.sd1p,
                            backgroundColor: 'rgba(251, 191, 36, 0.1)',
                            borderColor: '#10b981',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: '-1',
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Garis Median',
                            data: kmsStandard.median,
                            borderColor: '#059669',
                            borderWidth: 2.5,
                            borderDash: [5, 5],
                            pointRadius: 0,
                            fill: false,
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Batas Bawah Normal (-2 SD)',
                            data: kmsStandard.sd2m,
                            backgroundColor: 'rgba(16, 185, 129, 0.15)',
                            borderColor: '#10b981',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: 2, // Fill ke sd1p (Dataset index 2)
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Zona Waspada (-3 SD)',
                            data: kmsStandard.sd3m,
                            backgroundColor: 'rgba(251, 191, 36, 0.15)',
                            borderColor: '#f59e0b',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: '-1',
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Zona BGM (Bawah Garis Merah)',
                            data: kmsStandard.sd3m.map(p => ({x: p.x, y: 0})),
                            backgroundColor: 'rgba(239, 68, 68, 0.15)',
                            borderColor: '#ef4444',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: '-1',
                            tension: 0.4,
                            cubicInterpolationMode: 'monotone'
                        },
                        {
                            label: 'Data Pertumbuhan Anak',
                            data: titikAnak,
                            borderColor: '#1e293b',
                            backgroundColor: '#1e293b',
                            borderWidth: 3,
                            pointRadius: 6,
                            pointBackgroundColor: dataRiwayat.map(item => {
                                if (item.status_gizi === 'Obesitas' && item.status_stunting === 'Stunting') {
                                    return '#9333ea'; 
                                }
                                return '#1e293b';
                            }),
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 8,
                            fill: false,
                            tension: 0.35,
                            showLine: true,
                            order: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            type: 'linear',
                            title: { display: true, text: 'Umur (Bulan)', font: { weight: 'bold' } },
                            min: 0, max: 60, ticks: { stepSize: 6 }
                        },
                        y: {
                            title: { display: true, text: 'Berat Badan (kg)', font: { weight: 'bold' } },
                            min: 0, max: 25, ticks: { stepSize: 5 }
                        }
                    },
                    plugins: {
                        zoom: {
                            pan: { enabled: true, mode: 'x' },
                            zoom: { wheel: { enabled: true }, pinch: { enabled: true }, mode: 'x' }
                        },
                        legend: {
                            display: false // Use custom HTML legend instead
                        },
                        tooltip: {
                            callbacks: {
                                title: (context) => 'Umur: ' + context[0].parsed.x + ' Bulan',
                                label: (context) => {
                                    if (context.dataset.label === 'Data Pertumbuhan Anak') {
                                        return 'BB: ' + context.parsed.y + ' kg';
                                    }
                                    return context.dataset.label + ': ' + context.parsed.y.toFixed(1) + ' kg';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
