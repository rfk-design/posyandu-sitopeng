<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Kesehatan - {{ $balita->nama_balita }}</title>
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/logo-posyandu.png') }}?v=123" type="image/x-icon">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #059669; padding-bottom: 10px; }
        .header h2 { color: #059669; margin: 0; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background-color: #f3f4f6; color: #374151; padding: 10px; text-align: left; border: 1px solid #e5e7eb; font-size: 11px; }
        .data-table td { padding: 8px 10px; border: 1px solid #e5e7eb; vertical-align: top; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Kartu Menuju Sehat (KMS) Digital</h2>
        <p>Posyandu Cempaka II, Kelurahan Kalijaga, Kota Cirebon</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>Nama Balita</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $balita->nama_balita }}</td>
            <td width="15%"><strong>Nomor KMS</strong></td>
            <td width="2%">:</td>
            <td width="33%">{{ $balita->no_kms }}</td>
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
            <td>{{ $balita->status_ekonomi == 'Gakin' ? 'Ya' : 'Tidak' }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>Tgl Periksa</th>
                <th>Umur</th>
                <th>BB (kg)</th>
                <th>TB (cm)</th>
                <th>LK (cm)</th>
                <th>Status BB</th>
                <th>Status Gizi</th>
                <th>Stunting</th>
            </tr>
        </thead>
        <tbody>
            @foreach($balita->pemeriksaans as $p)
            <tr>
                <td>{{ \Carbon\Carbon::parse($p->tgl_periksa)->translatedFormat('d/m/Y') }}</td>
                <td>{{ $p->umur_bulan }} Bulan</td>
                <td>{{ $p->bb }}</td>
                <td>{{ $p->tb }}</td>
                <td>{{ $p->lk }}</td>
                <td>{{ $p->status_bb == 'T' ? 'Turun/Tetap (T)' : ($p->status_bb == 'N' ? 'Naik (N)' : ($p->status_bb == 'B' ? 'Baru (B)' : ($p->status_bb == '2T' ? '2T (Bahaya)' : 'Lompat (O)'))) }}</td>
                <td>{{ $p->status_gizi }}</td>
                <td style="{{ $p->status_stunting == 'Stunting' ? 'color: red; font-weight: bold;' : '' }}">{{ $p->status_stunting }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(isset($chart_image) && $chart_image)
    <div style="margin-top: 30px; text-align: center; page-break-inside: avoid;">
        <h4 style="color: #059669; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px;">Kurva Pertumbuhan KMS</h4>
        <img src="{{ $chart_image }}" style="width: 100%; border: 1px solid #eee; border-radius: 8px;">
    </div>
    @endif

    <div style="margin-top: 50px; width: 100%; border-top: 1px solid #eee; padding-top: 20px;">
        <div style="float: right; width: 250px; text-align: center;">
            <p>Cirebon, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Kader Posyandu Cempaka II,</p>
            <br><br><br><br>
            <p><strong>( ................................... )</strong></p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
        <p>Dokumen ini adalah salinan digital resmi dari sistem Posyandu Cempaka II.</p>
    </div>
</body>
</html>
