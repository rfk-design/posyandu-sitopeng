<!DOCTYPE html>
<html>
<head>
    <title>Laporan Barang Gizi</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <style>
        body { font-family: sans-serif; font-size: 11pt; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .footer { margin-top: 50px; }
        .footer table { border: none; }
        .footer td { border: none; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Persediaan Barang Gizi</h2>
        <h2>{{ $pengaturan->nama_posyandu ?? 'Posyandu' }}</h2>
        <p>{{ $pengaturan->kelurahan ?? '' }} - Periode: {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</p>
    </div>

    <div class="info">
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Barang</th>
                <th width="15%">Sisa Bln Lalu</th>
                <th width="15%">Masuk</th>
                <th width="15%">Keluar</th>
                <th width="15%">Sisa Bln Ini</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangGizis as $index => $b)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td class="text-center">{{ $b->sisa_bulan_lalu }}</td>
                    <td class="text-center">{{ $b->diterima_bulan_ini }}</td>
                    <td class="text-center">{{ $b->dikeluarkan_bulan_ini }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $b->sisa_bulan_ini }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <table width="100%">
            <tr>
                <td width="60%"></td>
                <td class="text-center">
                    <p>{{ $pengaturan->kelurahan ?? 'Desa' }}, {{ date('d F Y') }}</p>
                    <p>Ketua Posyandu,</p>
                    <br><br><br>
                    <p><strong>{{ $pengaturan->ketua_posyandu ?? '....................' }}</strong></p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
