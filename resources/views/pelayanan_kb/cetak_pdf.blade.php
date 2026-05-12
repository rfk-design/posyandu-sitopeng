<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pelayanan KB</title>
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
        <h2>LAPORAN PELAYANAN KB</h2>
        <p>Posyandu Sitopeng - Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Ibu</th>
                <th>NIK</th>
                <th>Jenis KB</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kbs as $index => $kb)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($kb->tgl_kunjungan)->format('d/m/Y') }}</td>
                    <td>{{ $kb->ibu->nama_ibu }}</td>
                    <td>{{ $kb->ibu->nik }}</td>
                    <td>{{ $kb->jenis_kb }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
