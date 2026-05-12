<x-app-layout>
    <style>
        .display-num {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }
        .icon-minimal {
            color: #059669;
            font-size: 1.8rem;
            transition: transform 0.3s ease;
        }
        .card-stats {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border-radius: 24px !important;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .card-stats:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
            border-color: #10b981 !important;
        }
        .card-stats:hover .icon-minimal {
            transform: scale(1.2);
        }
        .btn-aesthetic {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            border: none;
            padding: 18px 50px;
            font-weight: 700;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.4);
            transition: all 0.3s ease;
            animation: pulse-green 2s infinite;
        }
        @keyframes pulse-green {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.7); }
            70% { transform: scale(1.03); box-shadow: 0 0 0 15px rgba(5, 150, 105, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(5, 150, 105, 0); }
        }
        .btn-aesthetic:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(5, 150, 105, 0.5);
            animation: none;
        }
        .stat-label {
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.7rem;
        }
        .glass-card {
            border-radius: 28px;
            padding: 40px 30px;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
        }
    </style>

    <div class="container-fluid px-4 px-lg-5 py-2">
        <!-- Hero Section -->
        <div class="card glass-card shadow-lg border-0">
            <div class="row align-items-center">
                <div class="col-12 text-center text-md-start">
                    <h1 class="fw-bold text-dark mb-2">Selamat Datang, Kader Posyandu! 👋</h1>
                    <p class="text-muted mb-0 fs-5">Ayo pantau tumbuh kembang balita hari ini dengan penuh kasih sayang.</p>
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-4">
            <div class="col">
                <div class="card card-stats shadow-sm h-100">
                    <div class="card-body text-center text-md-start">
                        <i class="fa-solid fa-baby icon-minimal mb-3"></i>
                        <div class="stat-label mb-1">Total Balita</div>
                        <div class="display-num text-truncate">{{ $totalBalita ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card card-stats shadow-sm h-100">
                    <div class="card-body text-center text-md-start">
                        <i class="fa-solid fa-person-breastfeeding icon-minimal mb-3 text-primary"></i>
                        <div class="stat-label mb-1">Total Ibu</div>
                        <div class="display-num text-truncate">{{ $totalIbu ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card card-stats shadow-sm h-100">
                    <div class="card-body text-center text-md-start">
                        <i class="fa-solid fa-stethoscope icon-minimal mb-3 text-warning"></i>
                        <div class="stat-label mb-1">Periksa (Bln Ini)</div>
                        <div class="display-num text-truncate">{{ $totalPemeriksaan ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card card-stats shadow-sm h-100">
                    <div class="card-body text-center text-md-start">
                        <i class="fa-solid fa-arrow-trend-up icon-minimal mb-3 text-success"></i>
                        <div class="stat-label mb-1">Naik BB</div>
                        <div class="display-num text-truncate text-success">{{ $naik_bb ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col">
                <a href="{{ route('balita.index', ['filter' => 'perhatian']) }}" class="text-decoration-none h-100 d-block">
                    <div class="card card-stats shadow-sm h-100 bg-danger-subtle bg-opacity-25" style="border: 1px solid rgba(220, 38, 38, 0.2) !important;">
                        <div class="card-body text-center text-md-start">
                            <i class="fa-solid fa-triangle-exclamation icon-minimal mb-3 text-danger"></i>
                            <div class="stat-label mb-1 text-danger">Perlu Perhatian</div>
                            <div class="display-num text-truncate text-danger">{{ $perlu_perhatian ?? 0 }}</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col">
                <div class="card card-stats shadow-sm h-100">
                    <div class="card-body text-center text-md-start">
                        <i class="fa-solid fa-user-plus icon-minimal mb-3 text-info"></i>
                        <div class="stat-label mb-1">Balita Baru (Bln Ini)</div>
                        <div class="display-num text-truncate text-info">{{ $balitaBaru ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <!-- Grafik Tren Pemeriksaan -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 24px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-dark m-0">Tren Pemeriksaan Balita (6 Bulan Terakhir)</h5>
                            <span class="badge-pill badge-soft-success">Sangat Bagus</span>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="chartPemeriksaan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemantauan Kondisi Khusus -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 24px; border: 1px solid rgba(220, 38, 38, 0.1) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-danger m-0">Kondisi Khusus</h5>
                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Prioritas</span>
                        </div>
                        
                        <div class="list-group list-group-flush">
                            @forelse($balitaBerisiko as $risk)
                                <div class="list-group-item bg-transparent px-0 py-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold text-dark">{{ $risk->balita->nama_balita }}</div>
                                            <small class="text-muted d-block">Terakhir: {{ \Carbon\Carbon::parse($risk->tgl_periksa)->format('d/m/Y') }}</small>
                                        </div>
                                        @php
                                            $badgeClass = 'bg-success';
                                            $badgeStyle = '';
                                            if (in_array($risk->status_gizi, ['Obesitas', 'Gizi Buruk / BGM', 'Gizi Buruk']) || in_array($risk->status_stunting, ['Stunting', 'Pendek', 'Sangat Pendek'])) {
                                                $badgeClass = 'bg-danger';
                                            } elseif ($risk->status_gizi == 'Gizi Lebih') {
                                                $badgeClass = '';
                                                $badgeStyle = 'background-color: #ffe5ec; color: #ff0054; border: 1px solid #ffb3c6;';
                                            } elseif (in_array($risk->status_gizi, ['Risiko Gizi Lebih', 'Gizi Kurang'])) {
                                                $badgeClass = 'bg-warning text-dark';
                                            }
                                        @endphp
                                        <span class="badge {{ $badgeClass }} small" style="{{ $badgeStyle }}">
                                            {{ $risk->status_gizi == 'Gizi Baik' ? $risk->status_stunting : $risk->status_gizi }}
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('pemeriksaan.show', $risk->id) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-bold" style="font-size: 0.7rem;">
                                            <i class="fa-solid fa-chart-line me-1"></i> Lihat KMS
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fa-solid fa-circle-check text-success fs-1 mb-2 opacity-25"></i>
                                    <p class="text-muted small">Semua balita dalam kondisi terpantau normal.</p>
                                </div>
                            @endforelse
                        </div>

                        @if($balitaBerisiko->count() > 0)
                            <div class="mt-3 text-center">
                                <a href="{{ route('balita.index', ['filter' => 'perhatian']) }}" class="text-danger small fw-bold text-decoration-none">
                                    Lihat Semua Daftar <i class="fa-solid fa-chevron-right ms-1"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Centered Action Button -->
        <div class="text-center mt-2 mb-10 pb-10">
            <a href="{{ route('pemeriksaan.create') }}" class="btn btn-aesthetic rounded-pill d-inline-flex align-items-center">
                <i class="fa-solid fa-plus me-2"></i>
                Input Pemeriksaan Baru
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartPemeriksaan').getContext('2d');
            
            // Dummy Data (Siap diganti dengan data dari Controller)
            const labels = {!! json_encode($pemeriksaan_labels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!};
            const dataPemeriksaan = {!! json_encode($pemeriksaan_data ?? [45, 52, 48, 65, 58, 72]) !!};
            // Create Gradient
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
            gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Pemeriksaan',
                        data: dataPemeriksaan,
                        borderColor: '#10b981',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#10b981',
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#10b981',
                        pointHoverBorderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { weight: '600' } }
                        },
                        y: {
                            grid: { display: false },
                            beginAtZero: true,
                            ticks: { font: { weight: '600' } }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
