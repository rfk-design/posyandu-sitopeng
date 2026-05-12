<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak KMS - {{ $balita->nama_balita }}</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background-color: #fff; color: #000; }
        .print-container { max-width: 210mm; margin: 0 auto; padding: 15px; }
        .kop-surat { border-bottom: 2px double #000; padding-bottom: 5px; margin-bottom: 15px; text-align: center; }
        .kop-surat h2 { margin: 0; font-size: 1.4rem; font-weight: bold; text-transform: uppercase; color: #059669; }
        .info-table td { padding: 2px 8px; border: none !important; font-size: 12px; }
        .data-table th { background-color: #f8fafc !important; border: 1px solid #000 !important; font-size: 10px; padding: 3px !important; }
        .data-table td { border: 1px solid #000 !important; font-size: 10px; padding: 3px !important; }
        
        .chart-wrapper { width: 100%; height: 350px; margin-top: 15px; border: 1px solid #eee; padding: 5px; border-radius: 8px; }
        
        @media print {
            @page { size: A4 portrait; margin: 0.8cm; }
            .no-print { display: none !important; }
            body { background-color: #fff; zoom: 0.92; }
            .print-container { width: 100%; max-width: none; padding: 0; }
            .chart-wrapper { height: 260px !important; margin-top: 10px !important; }
            canvas { max-width: 100% !important; height: 100% !important; }
            .mb-4 { margin-bottom: 0.5rem !important; }
            .mt-5 { margin-top: 1.5rem !important; }
        }
        
        .btn-print-float { position: fixed; bottom: 30px; right: 30px; z-index: 9999; }
    </style>
</head>
<body>

    <div class="btn-print-float no-print">
        <button onclick="window.print()" class="btn btn-success btn-lg shadow-lg rounded-pill px-4">
            <i class="fas fa-print me-2"></i> Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-light btn-lg shadow-lg rounded-circle ms-2" title="Tutup">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="print-container">
        <!-- KOP SURAT -->
        <div class="kop-surat">
            <h2>Kartu Menuju Sehat (KMS) Digital</h2>
            <p class="mb-0">Posyandu Cempaka II, Kelurahan Kalijaga, Kota Cirebon</p>
            <small>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</small>
        </div>

        <!-- INFO BALITA -->
        <table class="table info-table mb-4">
            <tr>
                <td width="20%"><strong>Nama Balita</strong></td>
                <td width="2%">:</td>
                <td width="28%">{{ $balita->nama_balita }}</td>
                <td width="20%"><strong>Nomor KMS</strong></td>
                <td width="2%">:</td>
                <td width="28%">{{ $balita->no_kms }}</td>
            </tr>
            <tr>
                <td><strong>Jenis Kelamin</strong></td>
                <td>:</td>
                <td>{{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td><strong>Tanggal Lahir</strong></td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($balita->tgl_lahir)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td><strong>Nama Orang Tua</strong></td>
                <td>:</td>
                <td>{{ $balita->nama_ortu }}</td>
                <td><strong>Gakin</strong></td>
                <td>:</td>
                <td>{{ $balita->is_gakin ? 'Ya' : 'Tidak' }}</td>
            </tr>
        </table>

        <!-- TABEL DATA -->
        <h6 class="fw-bold mb-2">Riwayat Pemeriksaan</h6>
        <table class="table table-bordered data-table mb-4">
            <thead>
                <tr class="text-center">
                    <th>Bulan/Thn</th>
                    <th>Umur</th>
                    <th>BB (kg)</th>
                    <th>TB (cm)</th>
                    <th>LK (cm)</th>
                    <th>Status BB</th>
                    <th>Status Gizi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($balita->pemeriksaans as $p)
                <tr class="text-center">
                    <td>{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('m/Y') }}</td>
                    <td>{{ $p->umur_bulan }} Bulan</td>
                    <td>{{ $p->bb }}</td>
                    <td>{{ $p->tb }}</td>
                    <td>{{ $p->lk }}</td>
                    <td>
                        @php
                            $labels = ['N' => 'Naik', 'T' => 'Turun/Tetap', '2T' => '2T (Bahaya)', 'B' => 'Baru', 'O' => 'Lompat'];
                        @endphp
                        {{ $labels[$p->status_bb] ?? $p->status_bb }}
                    </td>
                    <td>{{ $p->status_gizi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- GRAFIK KMS -->
        <div class="chart-wrapper">
            <h6 class="text-center fw-bold mb-3">Kurva Pertumbuhan Berat Badan terhadap Umur</h6>
            <canvas id="kmsChart"></canvas>
        </div>

        <!-- TANDA TANGAN -->
        <div style="page-break-inside: avoid; break-inside: avoid; margin-top: 40px;">
            <div class="row">
                <div class="col-8"></div>
                <div class="col-4 text-center">
                    <p>Cirebon, {{ now()->translatedFormat('d F Y') }}</p>
                    <p>Kader Posyandu Cempaka II,</p>
                    <br><br><br>
                    <p class="fw-bold">( ................................... )</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('kmsChart').getContext('2d');
            const dataRiwayat = @json($balita->pemeriksaans);
            const titikAnak = dataRiwayat.map(item => ({
                x: item.umur_bulan,
                y: parseFloat(item.bb)
            }));

            const labels = [];
            const sd3P = []; const sd2P = []; const sd2M = []; const sd3M = []; const zero = []; const ceiling = [];

            for (let i = 0; i <= 60; i++) {
                labels.push(i);
                const median = 3.3 + (i * 0.28) - (i * i * 0.001); 
                sd3P.push(median + (median * 0.45));
                sd2P.push(median + (median * 0.3));
                sd2M.push(median - (median * 0.22));
                sd3M.push(median - (median * 0.32));
                zero.push(0); ceiling.push(25);
            }

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Data Anak', data: titikAnak, borderColor: '#000', backgroundColor: '#000', borderWidth: 2, pointRadius: 3, fill: false, tension: 0.1, order: 0 },
                        { label: 'Obesitas', data: sd3P, backgroundColor: 'rgba(239, 68, 68, 0.15)', borderColor: 'transparent', fill: 1, pointRadius: 0, tension: 0.4, order: 5 },
                        { label: 'Waspada Atas', data: sd2P, backgroundColor: 'rgba(251, 191, 36, 0.15)', borderColor: 'transparent', fill: 2, pointRadius: 0, tension: 0.4, order: 4 },
                        { label: 'Aman', data: sd2M, backgroundColor: 'rgba(34, 197, 94, 0.15)', borderColor: 'transparent', fill: 3, pointRadius: 0, tension: 0.4, order: 3 },
                        { label: 'Waspada Bawah', data: sd3M, backgroundColor: 'rgba(251, 191, 36, 0.15)', borderColor: 'transparent', fill: 4, pointRadius: 0, tension: 0.4, order: 2 },
                        { label: 'BGM', data: zero, backgroundColor: 'rgba(239, 68, 68, 0.15)', borderColor: 'transparent', fill: 5, pointRadius: 0, tension: 0.4, order: 1 },
                        {
                            label: 'Data Pertumbuhan Anak',
                            data: titikAnak,
                            borderColor: '#000000',
                            backgroundColor: '#000000',
                            borderWidth: 3,
                            pointRadius: 6,
                            pointBackgroundColor: dataRiwayat.map(item => {
                                if (item.status_gizi === 'Obesitas' && item.status_stunting === 'Stunting') {
                                    return '#A855F7'; 
                                }
                                return '#000000';
                            }),
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            fill: false,
                            tension: 0.3,
                            order: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false, // Matikan animasi agar langsung siap diprint
                    scales: {
                        x: { type: 'linear', min: 0, max: 60, ticks: { stepSize: 6 } },
                        y: { min: 0, max: 25 }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Auto Print setelah chart selesai render
            setTimeout(() => {
                window.print();
            }, 1000);
        });
    </script>
</body>
</html>
