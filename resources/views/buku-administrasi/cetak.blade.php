<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Register Imunisasi (2 Halaman) - Posyandu Cempaka II</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
        }
        .container {
            padding: 10mm;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .header h2 { 
            margin: 0; 
            text-transform: uppercase;
            font-size: 16px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 10px;
        }
        th, td { 
            border: 1px solid #000; 
            padding: 6px 4px; 
            text-align: center; 
            font-size: 11px;
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold; 
            text-transform: uppercase;
        }
        .text-left { text-align: left; padding-left: 8px; }
        
        .page-break {
            page-break-after: always;
            clear: both;
        }

        @media print {
            @page { 
                size: landscape; 
                margin: 0; /* Margin handled by .container */
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <!-- HALAMAN 1 -->
    <div class="container">
        <div class="header">
            <h2>BUKU ADMINISTRASI POSYANDU (REGISTER IMUNISASI) - HALAMAN 1</h2>
            <p>Desa Cempaka II - Dicetak pada: {{ date('d/m/Y') }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">NO</th>
                    <th>NAMA BAYI</th>
                    <th>ORTU</th>
                    <th>NIK</th>
                    <th>TGL LAHIR</th>
                    <th style="width: 30px;">L/P</th>
                    <th>Hb0</th>
                    <th>BCG</th>
                    <th>DPT 1</th>
                    <th>DPT 2</th>
                    <th>DPT 3</th>
                    <th>POL 1</th>
                    <th>POL 2</th>
                    <th>POL 3</th>
                    <th>POL 4</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left"><strong>{{ $d->nama_bayi }}</strong></td>
                    <td class="text-left">{{ $d->nama_ortu }}</td>
                    <td>{{ $d->nik }}</td>
                    <td>{{ \Carbon\Carbon::parse($d->tgl_lahir)->format('d/m/y') }}</td>
                    <td>{{ $d->lp }}</td>
                    <td>{{ $d->hb0 ? \Carbon\Carbon::parse($d->hb0)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->bcg ? \Carbon\Carbon::parse($d->bcg)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->dpt1 ? \Carbon\Carbon::parse($d->dpt1)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->dpt2 ? \Carbon\Carbon::parse($d->dpt2)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->dpt3 ? \Carbon\Carbon::parse($d->dpt3)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->polio1 ? \Carbon\Carbon::parse($d->polio1)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->polio2 ? \Carbon\Carbon::parse($d->polio2)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->polio3 ? \Carbon\Carbon::parse($d->polio3)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->polio4 ? \Carbon\Carbon::parse($d->polio4)->format('d/m/y') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- PEMISAH HALAMAN -->
    <div class="page-break"></div>

    <!-- HALAMAN 2 -->
    <div class="container">
        <div class="header">
            <h2>BUKU ADMINISTRASI POSYANDU (REGISTER IMUNISASI) - HALAMAN 2</h2>
            <p>Desa Cempaka II - Lanjutan Riwayat Imunisasi</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">NO</th>
                    <th>NAMA BAYI</th>
                    <th>PCV 1</th>
                    <th>PCV 2</th>
                    <th>PCV 3</th>
                    <th>IPV 1</th>
                    <th>IPV 2</th>
                    <th>RV 1</th>
                    <th>RV 2</th>
                    <th>RV 3</th>
                    <th>MR 1</th>
                    <th>MR 2</th>
                    <th>SERTIFIKAT</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left"><strong>{{ $d->nama_bayi }}</strong></td>
                    <td>{{ $d->pcv1 ? \Carbon\Carbon::parse($d->pcv1)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->pcv2 ? \Carbon\Carbon::parse($d->pcv2)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->pcv3 ? \Carbon\Carbon::parse($d->pcv3)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->ipv1 ? \Carbon\Carbon::parse($d->ipv1)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->ipv2 ? \Carbon\Carbon::parse($d->ipv2)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->rv1 ? \Carbon\Carbon::parse($d->rv1)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->rv2 ? \Carbon\Carbon::parse($d->rv2)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->rv3 ? \Carbon\Carbon::parse($d->rv3)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->mr1 ? \Carbon\Carbon::parse($d->mr1)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->mr2 ? \Carbon\Carbon::parse($d->mr2)->format('d/m/y') : '-' }}</td>
                    <td>{{ $d->sertifikat ?? '-' }}</td>
                    <td>{{ $d->keterangan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>
