<!DOCTYPE html>
<html>
<head>
    <title>Laporan Master Data Ibu</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>MASTER DATA IBU</h2>
        <p>Wilayah Posyandu - Laporan Tanggal: {{ date('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Ibu</th>
                <th>Nama Suami</th>
                <th>Umur</th>
                <th>RT</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ibus as $index => $ibu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ibu->nik }}</td>
                    <td>{{ $ibu->nama_ibu }}</td>
                    <td>{{ $ibu->nama_suami }}</td>
                    <td>{{ $ibu->umur }} Th</td>
                    <td>{{ $ibu->rt }}</td>
                    <td>{{ $ibu->alamat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
