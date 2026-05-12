<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Balita</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #eee; }
        .header { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h3>REKAPITULASI DATA BALITA</h3>
        <p>Posyandu Sitopeng - Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Balita</th>
                <th>L/P</th>
                <th>Tgl Lahir</th>
                <th>Nama Ortu</th>
                <th>RT</th>
                <th>Status Ekonomi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($balitas as $index => $balita)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $balita->nik }}</td>
                    <td>{{ $balita->nama_balita }}</td>
                    <td>{{ $balita->jenis_kelamin }}</td>
                    <td>{{ \Carbon\Carbon::parse($balita->tgl_lahir)->format('d/m/Y') }}</td>
                    <td>{{ $balita->nama_ortu }}</td>
                    <td>{{ $balita->alamat_rt }}</td>
                    <td>{{ $balita->is_gakin ? 'Gakin' : 'Non-Gakin' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
