<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pemeriksaan Balita</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <style>
        body { font-family: sans-serif; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f0f0f0; }
        .header { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h3>REKAPITULASI PEMERIKSAAN & PENIMBANGAN</h3>
        <p>Posyandu Sitopeng - Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Periksa</th>
                <th>Nama Balita</th>
                <th>Umur</th>
                <th>BB (kg)</th>
                <th>TB (cm)</th>
                <th>Status BB</th>
                <th>Vit A</th>
                <th>ASI Eks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemeriksaans as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d/m/Y') }}</td>
                    <td>{{ $p->balita->nama_balita }}</td>
                    <td>{{ $p->umur_bulan }} Bulan</td>
                    <td>{{ $p->bb }}</td>
                    <td>{{ $p->tb }}</td>
                    <td>{{ $p->status_bb }}</td>
                    <td>{{ $p->vit_a }}</td>
                    <td>{{ $p->asi_eksklusif ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
