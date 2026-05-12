<x-app-layout>
    <style>
        .table-sticky-wrapper {
            max-height: 70vh;
            overflow: auto;
        }
        .table-administrasi thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f1f5f9 !important;
            white-space: nowrap;
        }
        /* Sticky columns for NO and NAMA BAYI */
        .sticky-col-no {
            position: sticky;
            left: 0;
            z-index: 11;
            background-color: #ffffff !important;
            border-right: 2px solid #e2e8f0 !important;
        }
        .sticky-col-nama {
            position: sticky;
            left: 50px; /* Adjust based on NO column width */
            z-index: 11;
            background-color: #ffffff !important;
            border-right: 2px solid #e2e8f0 !important;
            min-width: 200px;
        }
        /* Ensure headers for sticky columns stay above */
        thead th.sticky-col-no, thead th.sticky-col-nama {
            z-index: 12;
        }
        
        .table-administrasi td {
            white-space: nowrap;
        }
    </style>

    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-0">Buku Administrasi Posyandu</h4>
            <p class="text-muted mb-0">Register Imunisasi Bayi & Anak Desa Cempaka II.</p>
        </div>
    </div>

    <div class="card border-0 shadow-lg mb-5">
        <div class="card-body p-0">
            <div class="table-responsive table-sticky-wrapper">
                <table class="table table-modern table-borderless table-administrasi align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="sticky-col-no text-center" style="width: 50px;">NO</th>
                            <th class="sticky-col-nama">NAMA BAYI</th>
                            <th>NAMA ORTU</th>
                            <th>NIK</th>
                            <th>TGL LAHIR</th>
                            <th>L/P</th>
                            <th>ALAMAT</th>
                            <th class="text-center bg-soft-info">Hb0</th>
                            <th class="text-center bg-soft-info">BCG</th>
                            <th class="text-center bg-soft-primary">DPT 1</th>
                            <th class="text-center bg-soft-primary">DPT 2</th>
                            <th class="text-center bg-soft-primary">DPT 3</th>
                            <th class="text-center bg-soft-warning">POLIO 1</th>
                            <th class="text-center bg-soft-warning">POLIO 2</th>
                            <th class="text-center bg-soft-warning">POLIO 3</th>
                            <th class="text-center bg-soft-warning">POLIO 4</th>
                            <th class="text-center bg-soft-info">PCV 1</th>
                            <th class="text-center bg-soft-info">PCV 2</th>
                            <th class="text-center bg-soft-info">PCV 3</th>
                            <th class="text-center bg-soft-teal">IPV 1</th>
                            <th class="text-center bg-soft-teal">IPV 2</th>
                            <th class="text-center bg-soft-success">RV 1</th>
                            <th class="text-center bg-soft-success">RV 2</th>
                            <th class="text-center bg-soft-success">RV 3</th>
                            <th class="text-center bg-soft-danger">MR 1</th>
                            <th class="text-center bg-soft-danger">MR 2</th>
                            <th class="text-center">SERTIFIKAT</th>
                            <th class="text-center">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr>
                            <td class="sticky-col-no text-center fw-bold">{{ $d['no'] }}</td>
                            <td class="sticky-col-nama fw-bold text-dark">{{ $d['nama_bayi'] }}</td>
                            <td>{{ $d['nama_ortu'] }}</td>
                            <td><small class="text-muted">{{ $d['nik'] }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($d['tgl_lahir'])->format('d/m/Y') }}</td>
                            <td><span class="badge-pill {{ $d['lp'] == 'L' ? 'badge-soft-primary' : 'badge-soft-danger' }}">{{ $d['lp'] }}</span></td>
                            <td>{{ $d['alamat'] }}</td>
                            <td class="text-center small">{{ $d['hb0'] }}</td>
                            <td class="text-center small">{{ $d['bcg'] }}</td>
                            <td class="text-center small">{{ $d['dpt1'] }}</td>
                            <td class="text-center small">{{ $d['dpt2'] }}</td>
                            <td class="text-center small">{{ $d['dpt3'] }}</td>
                            <td class="text-center small">{{ $d['polio1'] }}</td>
                            <td class="text-center small">{{ $d['polio2'] }}</td>
                            <td class="text-center small">{{ $d['polio3'] }}</td>
                            <td class="text-center small">{{ $d['polio4'] }}</td>
                            <td class="text-center small">{{ $d['pcv1'] }}</td>
                            <td class="text-center small">{{ $d['pcv2'] }}</td>
                            <td class="text-center small">{{ $d['pcv3'] }}</td>
                            <td class="text-center small">{{ $d['ipv1'] }}</td>
                            <td class="text-center small">{{ $d['ipv2'] }}</td>
                            <td class="text-center small">{{ $d['rv1'] }}</td>
                            <td class="text-center small">{{ $d['rv2'] }}</td>
                            <td class="text-center small">{{ $d['rv3'] }}</td>
                            <td class="text-center small">{{ $d['mr1'] }}</td>
                            <td class="text-center small">{{ $d['mr2'] }}</td>
                            <td class="text-center"><span class="badge-pill badge-soft-success">{{ $d['sertifikat'] }}</span></td>
                            <td class="text-center"><small>{{ $d['keterangan'] }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
