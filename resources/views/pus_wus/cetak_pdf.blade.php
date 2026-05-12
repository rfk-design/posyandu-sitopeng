<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data PUS / WUS</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>REKAPITULASI DATA PUS / WUS</h2>
        <p>Posyandu Sitopeng - Tanggal Cetak: {{ date('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Pendataan</th>
                <th>Jumlah PUS</th>
                <th>Jumlah WUS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tgl_data)->format('d/m/Y') }}</td>
                    <td>{{ $item->jumlah_pus }}</td>
                    <td>{{ $item->jumlah_wus }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
