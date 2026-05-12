<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan F1/GIZI</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: portrait;
            margin: 1cm;
        }

        body {
            font-family: Arial, Calibri, sans-serif;
            font-size: 11px;
            color: #000;
            background-color: #f8f9fa;
            line-height: 1.2;
        }
        
        .floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: bold;
        }

        .laporan-container {
            background-color: #fff;
            padding: 0;
            margin: 10px auto;
            max-width: 21cm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .table-cetak {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .table-cetak th, .table-cetak td {
            border: 1px solid #000 !important;
            padding: 3px 2px;
            vertical-align: middle;
            line-height: 1.1;
        }
        .table-cetak th {
            text-align: center;
            font-weight: bold;
        }

        .table-umum {
            width: 100%;
            margin-bottom: 5px;
        }
        .table-umum td {
            padding: 1px 2px;
            vertical-align: top;
        }
        
        .kotak-kader {
            border: 1.5px solid #000;
            padding: 3px;
            text-align: center;
            font-weight: bold;
            width: 180px;
            line-height: 1;
        }

        .section-title {
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 5px;
            margin-bottom: 2px;
            font-size: 11px;
        }

        .col-kiri {
            float: left;
            width: 49%;
        }

        .col-kanan {
            float: right;
            width: 49%;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        @media print {
            body {
                background-color: #fff;
                font-size: 11px !important;
            }
            .laporan-container {
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
            .floating-btn {
                display: none !important;
            }
            h4 {
                font-size: 14px !important;
                margin-bottom: 2px !important;
            }
            .table-umum td {
                padding: 1px 2px !important;
            }
            .mt-5, .pt-4 {
                margin-top: 5px !important;
                padding-top: 2px !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Tombol Cetak Melayang -->
    <button onclick="window.print()" class="btn btn-primary floating-btn d-print-none">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-printer-fill me-2" viewBox="0 0 16 16">
          <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/>
          <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
        </svg>
        Cetak Laporan
    </button>

    <div class="laporan-container">
        
        <!-- Header Kop Surat -->
        <table style="width: 100%; border: none; margin-bottom: 2px;">
            <tr>
                <td style="width: 15%; text-align: left; vertical-align: middle;">
                    <img src="{{ asset('images/logo-posyandu.png') }}" style="height: 75px;">
                </td>
                <td style="width: 70%; vertical-align: middle; text-align: center;">
                    <h4 class="fw-bold m-0" style="font-size: 16pt;">LAPORAN BULANAN POSYANDU</h4>
                    <h5 class="fw-bold m-0 text-uppercase">{{ $pengaturan->nama_posyandu }}</h5>
                    <p class="m-0" style="font-size: 10pt;">Bulan: {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</p>
                </td>
                <td style="width: 15%; text-align: right; vertical-align: top; padding-top: 5px; padding-right: 5px;">
                    <div class="fw-bold" style="font-size: 11px;">
                        F1/GIZI/{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->format('Y') }}
                    </div>
                </td>
            </tr>
        </table>

        <hr style="border-top: 2px solid #000; opacity: 1; margin: 5px 0;">

        <!-- I. UMUM -->
        <div class="section-title">I. UMUM</div>
        <table class="table-umum">
            <tr>
                <td width="15%">Nama Posyandu</td>
                <td width="2%">:</td>
                <td width="43%">{{ $pengaturan->nama_posyandu }}</td>
                <td width="40%" rowspan="3" align="right">
                    <div class="kotak-kader d-inline-block text-start">
                        <div class="text-center mb-4">Jumlah Kader Posyandu yang Bertugas:</div>
                        <div class="text-center">{{ $jumlah_kader }} Orang</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Kelurahan</td>
                <td>:</td>
                <td>{{ $pengaturan->kelurahan }}</td>
            </tr>
            <tr>
                <td>Petugas Pembina</td>
                <td>:</td>
                <td>{{ $pengaturan->petugas_pembina }}</td>
            </tr>
        </table>

        <!-- II. DATA BALITA -->
        <div class="section-title">II. DATA BALITA</div>
        <table class="table-cetak" style="font-size: 8.5pt; table-layout: fixed;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 3%;">No</th>
                    <th rowspan="2" style="width: 45%; text-align: left; padding-left: 8px;">Uraian Indikator</th>
                    <th colspan="2" style="width: 9.2%;">0-12 Bulan</th>
                    <th colspan="2" style="width: 9.2%;">13-24 Bulan</th>
                    <th colspan="2" style="width: 9.2%;">25-36 Bulan</th>
                    <th colspan="2" style="width: 9.2%;">37-59 Bulan</th>
                    <th rowspan="2" style="width: 6%;">Jumlah (L+P)</th>
                </tr>
                <tr>
                    <th style="width: 4.6%;">L</th>
                    <th style="width: 4.6%;">P</th>
                    <th style="width: 4.6%;">L</th>
                    <th style="width: 4.6%;">P</th>
                    <th style="width: 4.6%;">L</th>
                    <th style="width: 4.6%;">P</th>
                    <th style="width: 4.6%;">L</th>
                    <th style="width: 4.6%;">P</th>
                </tr>
            </thead>
            <tbody>
                @foreach($labels as $index => $label)
                    @php
                        // Baris 8 (S:36) dan Baris 9 (L:36) - Index 7 dan 8
                        $isS36OrL36 = ($index === 7 || $index === 8);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td style="text-align: left; padding-left: 8px; line-height: 1.4;">{{ $label }}</td>
                        
                        {{-- Render kolom umur L & P --}}
                        @foreach(['0_12', '13_24', '25_36', '37_59'] as $groupKey)
                            @php
                                $isIrrelevant = $isS36OrL36 && $groupKey !== '25_36';
                                $cellStyle = $isIrrelevant ? 'background-color: #000;' : '';
                            @endphp
                            <td class="text-center" style="{{ $cellStyle }}">
                                {{ $isIrrelevant ? '' : $rekap[$groupKey]['L'][$index] }}
                            </td>
                            <td class="text-center" style="{{ $cellStyle }}">
                                {{ $isIrrelevant ? '' : $rekap[$groupKey]['P'][$index] }}
                            </td>
                        @endforeach

                        <td class="text-center fw-bold">{{ $grandTotal[$index] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tabel Terpisah untuk Indikator Khusus 18-24 --}}
        <table class="table-cetak" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="60%">Uraian Indikator Khusus</th>
                    <th width="12%">L</th>
                    <th width="12%">P</th>
                    <th width="12%">L+P</th>
                </tr>
            </thead>
            <tbody>
                @foreach($labelsKhusus as $indexKhusus => $labelKhusus)
                    @php
                        $data = array_values($khusus)[$indexKhusus];
                    @endphp
                    <tr>
                        <td class="text-center">{{ $indexKhusus + 18 }}</td>
                        <td style="text-align: left; padding-left: 8px;">{{ $labelKhusus }}</td>
                        <td class="text-center">{{ $data['L'] }}</td>
                        <td class="text-center">{{ $data['P'] }}</td>
                        <td class="text-center fw-bold">{{ $data['L'] + $data['P'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Bagian Bawah: Persediaan, Keterangan Lain, dan Tanda Tangan -->
        <div style="page-break-inside: avoid; break-inside: avoid;">
            <div class="clearfix" style="margin-top: 10px;">
                <!-- III. PERSEDIAAN -->
                <div class="col-kiri">
                    <div class="section-title">III. PERSEDIAAN BARANG GIZI</div>
                    <table class="table-cetak" style="font-size: 10px;">
                        <thead>
                            <tr>
                                <th width="40%">Nama Barang</th>
                                <th>Sisa</th>
                                <th>Terima</th>
                                <th>Keluar</th>
                                <th>Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangGizis as $barang)
                                <tr>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td class="text-center">{{ $barang->sisa_bulan_lalu }}</td>
                                    <td class="text-center">{{ $barang->diterima_bulan_ini }}</td>
                                    <td class="text-center">{{ $barang->dikeluarkan_bulan_ini }}</td>
                                    <td class="text-center fw-bold">{{ $barang->sisa_bulan_ini }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="height: 40px;"></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- IV. KETERANGAN BGM -->
                <div class="col-kanan">
                    <div class="section-title">IV. KETERANGAN LAIN (DATA BGM)</div>
                    <table class="table-cetak" style="font-size: 10px;">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Balita</th>
                                <th>L/P</th>
                                <th>Umur</th>
                                <th>Gakin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bgmList as $i => $p)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $p->balita->nama_balita }}</td>
                                    <td class="text-center">{{ $p->balita->jenis_kelamin }}</td>
                                    <td class="text-center">{{ $p->umur_bulan }}</td>
                                    <td class="text-center">{{ $p->balita->status_ekonomi == 'Gakin' ? 'Ya' : 'T' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="height: 40px;"></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer / Tanda Tangan -->
            <div class="clearfix" style="margin-top: 15px;">
                <div class="col-kiri"></div>
                <div class="col-kanan text-center">
                    <p class="mb-0">{{ $pengaturan->kelurahan }}, ....................... 20...</p>
                    <p class="fw-bold">Ketua Posyandu,</p>
                    <br><br><br>
                    <p class="fw-bold text-decoration-underline mb-0">( {{ $pengaturan->ketua_posyandu }} )</p>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
