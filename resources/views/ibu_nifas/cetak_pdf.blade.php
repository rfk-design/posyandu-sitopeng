<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pemeriksaan Ibu Nifas</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMERIKSAAN NIFAS & VITAMIN A</h2>
        <p>Posyandu Sitopeng - Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Periksa</th>
                <th>Nama Ibu</th>
                <th>Status Nifas</th>
                <th>Vit A 1</th>
                <th>Vit A 2</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nifas as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tgl_periksa)->format('d/m/Y') }}</td>
                    <td>{{ $item->nama_ibu ?? $item->ibu->nama_ibu }}</td>
                    <td>{{ $item->status_nifas ? 'Ya' : 'Tidak' }}</td>
                    <td>{{ $item->tgl_vit_a_1 ? \Carbon\Carbon::parse($item->tgl_vit_a_1)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $item->tgl_vit_a_2 ? \Carbon\Carbon::parse($item->tgl_vit_a_2)->format('d/m/Y') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
