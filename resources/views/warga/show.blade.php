<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KMS Digital - {{ $balita->nama_balita }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 50px;
        }
        .header-bg {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            padding: 40px 0 60px 0;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .profile-card {
            margin-top: -40px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .chart-container {
            position: relative;
            height: 350px;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="header-bg text-center">
        <div class="container">
            <a href="{{ url('/') }}" class="text-white text-decoration-none d-block mb-3 text-start">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
            <h3 class="fw-bold mb-0">Grafik KMS Digital</h3>
            <p class="mb-0 text-white-50">Pantau pertumbuhan anak tercinta.</p>
        </div>
    </div>

    <div class="container">
        <!-- Profile Card -->
        <div class="card profile-card bg-white p-4 mb-4">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-baby fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $balita->nama_balita }}</h5>
                    <div class="text-muted small">
                        <i class="fa-solid fa-calendar-days me-1"></i> {{ \Carbon\Carbon::parse($balita->tgl_lahir)->format('d M Y') }}
                        <span class="mx-2">|</span>
                        <i class="fa-solid fa-person-breastfeeding me-1"></i> {{ $balita->nama_ortu }}
                    </div>
                </div>
            </div>
            <hr class="my-3 text-muted">
            <div class="row text-center">
                <div class="col-6 border-end">
                    <small class="text-muted d-block">BB Lahir</small>
                    <span class="fw-bold">{{ $balita->bb_lahir }} kg</span>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">PB Lahir</small>
                    <span class="fw-bold">{{ $balita->pb_lahir }} cm</span>
                </div>
            </div>
        </div>

        <!-- Chart Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 text-center">Grafik Berat Badan terhadap Umur</h6>
                <div class="chart-container">
                    <canvas id="kmsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-0">
                <div class="p-4 border-bottom">
                    <h6 class="fw-bold mb-0">Riwayat Penimbangan</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small">Tanggal</th>
                                <th class="py-3 text-muted small">Umur</th>
                                <th class="py-3 text-muted small">BB (kg)</th>
                                <th class="py-3 text-muted small">TB (cm)</th>
                                <th class="py-3 text-muted small">LK (cm)</th>
                                <th class="pe-4 py-3 text-muted small text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($balita->pemeriksaans as $p)
                                <tr>
                                    <td class="ps-4 py-3">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d/m/Y') }}</td>
                                    <td class="py-3 text-dark small">{{ $balita->formatUmur($p->tgl_periksa) }}</td>
                                    <td class="py-3 fw-bold">{{ $p->bb }}</td>
                                    <td class="py-3">{{ $p->tb }}</td>
                                    <td class="py-3">{{ $p->lk }}</td>
                                    <td class="pe-4 py-3 text-end">
                                        @if($p->status_stunting == 'Stunting')
                                            <span class="badge bg-danger rounded-pill px-2 py-1">Stunting</span>
                                        @else
                                            <span class="badge {{ in_array($p->status_bb, ['N', 'B']) ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-2 py-1">
                                                {{ $p->status_bb }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data pemeriksaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Configuration -->
    <script>
        const ctx = document.getElementById('kmsChart').getContext('2d');
        
        // Data dari backend (dengan format umur)
        const pemeriksaans = @json($balita->pemeriksaans->map(function($p) use ($balita) {
            $p->formatted_umur = $balita->formatUmur($p->tgl_periksa, false);
            $p->short_umur = $balita->formatUmur($p->tgl_periksa, true);
            return $p;
        }));
        
        // Ekstraksi data X dan Y
        const labels = pemeriksaans.map(p => p.short_umur);
        const dataBB = pemeriksaans.map(p => p.bb);
        const dataTB = pemeriksaans.map(p => p.tb);
        const dataStatus = pemeriksaans.map(p => p.status_bb);
        const dataFullUmur = pemeriksaans.map(p => p.formatted_umur);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Berat Badan Anak (kg)',
                        data: dataBB,
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#198754',
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        fill: true,
                        tension: 0.3 // Curved line
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: '#000',
                        bodyColor: '#333',
                        borderColor: '#198754',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y + ' kg';
                                
                                // Tambahkan info TB dan Status di tooltip
                                const idx = context.dataIndex;
                                const tb = dataTB[idx];
                                const st = dataStatus[idx];
                                const umur = dataFullUmur[idx];
                                return [label, `Umur: ${umur}`, `Tinggi: ${tb} cm`, `Status: ${st}`];
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Umur (Bulan)'
                        }
                    },
                    y: {
                        grid: {
                            color: '#f0f0f0'
                        },
                        title: {
                            display: true,
                            text: 'Berat Badan (kg)'
                        },
                        min: 0
                    }
                }
            }
        });
    </script>
</body>
</html>
