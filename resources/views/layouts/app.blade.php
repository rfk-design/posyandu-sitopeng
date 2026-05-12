<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Posyandu') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            width: 100vw;
            overflow-x: hidden;
        }

        /* Mobile-Only Overrides (STRICT SEPARATION) */
        @media (max-width: 768px) {
            html, body {
                width: 100vw !important;
                overflow-x: hidden !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .navbar {
                width: 100vw !important;
                border-radius: 0 !important;
                padding-left: 1.5rem !important;
                padding-right: 1.5rem !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            
            /* Alignment Fix for Data Cards */
            .row-data-balita {
                padding-left: 0 !important;
                padding-right: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            .card-balita, .card-data {
                width: 92% !important;
                margin-left: auto !important;
                margin-right: auto !important;
                float: none !important;
                position: relative !important;
                left: 0 !important;
                right: 0 !important;
            }
            .container, .container-fluid {
                padding-left: 7px !important;
                padding-right: 7px !important;
            }

            /* Responsive Buttons Fix */
            .button-wrapper {
                display: flex !important;
                justify-content: center !important;
                gap: 8px !important;
                width: 100% !important;
                margin-top: 5px;
            }
            .btn-cetak, .btn-tambah {
                flex: 1 !important;
                padding: 8px 5px !important;
                font-size: 11px !important;
                min-height: auto !important;
                border-radius: 10px !important;
                white-space: nowrap !important;
                max-width: 150px !important;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .btn-cetak i, .btn-tambah i {
                font-size: 12px !important;
                margin-right: 3px !important;
            }

            /* Compact Search & WA Massal */
            .search-wrapper, .btn-wa-massal {
                width: 100% !important;
                margin-bottom: 5px !important;
            }
            .form-control-search, .btn-cari, .btn-wa-massal {
                height: 42px !important;
                font-size: 13px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .btn-wa-massal {
                border-radius: 50px !important;
                padding: 0 !important;
            }

            /* Full Width Button for Info/Add - Slim Version */
            .btn-tambah-info {
                width: 100% !important;
                margin-top: 15px !important;
                margin-bottom: 5px !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                padding: 8px 0 !important;
                font-size: 13px !important;
                border-radius: 10px !important;
            }
            .btn-tambah-info i {
                font-size: 14px !important;
                margin-right: 5px !important;
            }

            /* Anti-Potong Logic for Stock Cards */
            .stock-detail-text {
                font-size: 11px !important;
                white-space: nowrap;
            }
            .stock-icon-box {
                min-width: 70px !important;
                padding: 0 10px !important;
            }

            /* Audit Trail Text Fix */
            .audit-activity-text {
                word-break: break-word !important;
                font-size: 12px !important;
            }

            /* Inventory Page Mobile Fixes */
            .btn-tambah-stok {
                flex: 1 !important;
                font-size: 11px !important;
                padding: 8px 2px !important;
                white-space: nowrap !important;
            }
            .card-inventory {
                width: 92% !important;
                margin: 10px auto !important;
                overflow: hidden !important;
                border-radius: 15px !important;
            }
            .inventory-icon-section {
                width: 60px !important;
                min-width: 60px !important;
                padding: 0 !important;
            }
            .inventory-icon-section div {
                width: 35px !important;
                height: 35px !important;
            }
            .inventory-icon-section i {
                font-size: 1.1rem !important;
            }
            .inventory-details {
                font-size: 11px !important;
                padding-right: 10px !important;
            }
            .inventory-details h6 {
                font-size: 14px !important;
            }

            /* Bottom Nav Visibility (Mobile Only) */
            .bottom-nav, .navbar.fixed-bottom {
                display: flex !important;
            }
        }

        /* Desktop Navbar Grid System */
        .navbar-desktop-container {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            width: 100%;
            padding: 5px 25px;
            background: #fff;
        }

        .desktop-menu {
            grid-column: 2;
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .desktop-menu .nav-link {
            flex-direction: row !important;
            font-weight: 600;
            font-size: 17px !important;
            color: #475569 !important;
            padding: 10px 22px !important;
            border-radius: 12px !important;
            gap: 10px !important;
            transition: all 0.3s ease;
        }

        .desktop-menu .nav-link:hover {
            background-color: #f1f5f9;
            color: #198754 !important;
            transform: translateY(-2px);
        }

        .desktop-menu .nav-link.active {
            color: #198754 !important;
            background-color: #e8f5e9 !important;
        }

        .desktop-menu .nav-link .ikon-wrapper {
            display: none !important; 
        }

        .desktop-menu .nav-link i {
            font-size: 20px !important;
        }

        .nav-user-box {
            justify-self: end;
        }

        @media (max-width: 768px) {
            .navbar-desktop-container {
                display: flex;
                justify-content: space-between;
                padding: 10px 15px;
            }
            .desktop-menu {
                display: none !important;
            }
            .nav-user-box {
                display: none !important;
            }
        }

        /* Brute-force: Menghilangkan scrollbar secara global */
        html, body, .modal, .modal-body, .offcanvas, .offcanvas-body, .no-scrollbar {
            scrollbar-width: none !important; /* Firefox */
            -ms-overflow-style: none !important; /* IE dan Edge */
        }

        html::-webkit-scrollbar, 
        body::-webkit-scrollbar,
        .modal::-webkit-scrollbar,
        .modal-body::-webkit-scrollbar,
        .offcanvas::-webkit-scrollbar,
        .offcanvas-body::-webkit-scrollbar,
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
            background: transparent !important;
        }

        /* Spesifik untuk Bootstrap Modal & Offcanvas agar tidak bergeser */
        body.modal-open, body.offcanvas-open {
            padding-right: 0 !important;
            overflow: hidden !important;
        }

        .modal, .offcanvas {
            overflow-y: auto !important;
        }
        
        body {
            background: linear-gradient(rgba(248, 250, 252, 0.4), rgba(248, 250, 252, 0.8)), url('/images/bg-posyandu.jpg') !important;
            background-size: cover !important;
            background-position: center !important;
            background-attachment: fixed !important;
            font-family: 'Inter', sans-serif;
            padding: 0;
            margin: 0;
            padding-bottom: 80px;
            min-height: 100vh;
        }
        /* Global Glassmorphism for Cards */
        .card {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 2px solid rgba(255, 255, 255, 1) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
            transition: all 0.3s ease;
        }

        /* Skeleton Loading Animation */
        .skeleton {
            background: #f1f5f9;
            background: linear-gradient(110deg, #f1f5f9 8%, #f8fafc 18%, #f1f5f9 33%);
            border-radius: 5px;
            background-size: 200% 100%;
            animation: 1.5s shine linear infinite;
        }

        @keyframes shine {
            to {
                background-position-x: -200%;
            }
        }

        /* Modern Clean Table Styling */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 0;
            width: 100%;
        }
        .table-modern thead th {
            background-color: rgba(248, 250, 252, 0.5) !important;
            border-bottom: 2px solid #f1f5f9 !important;
            color: #64748b !important;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            padding: 15px 12px;
        }
        .table-modern tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.2s;
        }
        .table-modern tbody tr:last-child {
            border-bottom: none;
        }
        .table-modern tbody td {
            padding: 16px 12px;
            vertical-align: middle;
        }
        .table-modern tbody tr:hover {
            background-color: rgba(248, 250, 252, 0.8) !important;
        }

        /* Validation Animation */
        .invalid-feedback {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Pastel Badges */
        .badge-pill {
            padding: 6px 12px;
            font-weight: 600;
            border-radius: 50px;
            font-size: 0.75rem;
        }
        .badge-soft-info { background-color: #e0f2fe; color: #0369a1; }
        .badge-soft-success { background-color: #dcfce7; color: #15803d; }
        .badge-soft-danger { background-color: #fee2e2; color: #b91c1c; }
        .badge-soft-warning { background-color: #fef3c7; color: #a16207; }
        .badge-soft-primary { background-color: #e0e7ff; color: #4338ca; }
        .badge-soft-secondary { background-color: #f1f5f9; color: #475569; }
        .badge-soft-teal { background-color: #f0fdfa; color: #0d9488; }
        
        /* New Aesthetic Utilities */
        .header-glass {
            background: rgba(255, 255, 255, 0.7) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .search-pill {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 9999px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .search-pill:focus-within {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15) !important;
            transform: translateY(-1px);
        }

        .btn-pill {
            border-radius: 9999px !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
            font-weight: 700 !important;
            transition: all 0.2s ease;
        }

        .btn-pill:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: #0d6efd !important;
        }
        /* Penyesuaian Bottom Nav Modern & Interactive */
        .bottom-nav, .navbar.fixed-bottom {
            height: 75px !important;
            background: #ffffff !important;
            border-top: 1px solid #eeeeee;
            display: none; /* Sembunyikan secara default di Desktop */
            align-items: center;
            padding: 0 !important;
            z-index: 9999 !important;
        }

        .bottom-nav-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            width: 100%;
            height: 100%;
        }

        .nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #9e9e9e;
            transition: all 0.3s ease;
            flex: 1;
            text-align: center;
        }

        /* Wrapper Ikon Universal */
        .nav-link .ikon-wrapper {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin: 0 auto 5px;
            transition: all 0.3s ease;
            background-color: transparent;
        }

        .nav-link i {
            font-size: 1.3rem;
        }

        .nav-link span {
            font-size: 11px;
            font-weight: 600;
            display: block;
        }

        /* State: AKTIF (Hijau) */
        .nav-link.active, .nav-link.active-modal {
            color: #198754 !important;
        }

        .nav-link.active .ikon-wrapper, 
        .nav-link.active-modal .ikon-wrapper {
            background-color: #e8f5e9 !important;
            color: #198754 !important;
            transform: translateY(-3px);
        }

        .nav-link.active span, .nav-link.active-modal span {
            font-weight: 800;
        }

        /* Interaktivitas Global untuk Semua Menu Bottom Nav */
        .nav-link:hover .ikon-wrapper {
            background-color: rgba(25, 135, 84, 0.08) !important;
            transform: translateY(-3px) scale(1.05);
            color: #198754 !important;
        }

        .nav-link-lainnya {
            cursor: pointer !important;
            user-select: none;
        }

        /* Suntik Jarak Ekstra di Konten Utama agar tidak tertutup nav */
        main.container-fluid, .main-content, .main-wrapper {
            padding-bottom: 150px !important;
        }

        .nav-glass {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border-top: 1px solid rgba(0,0,0,0.05) !important;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.04);
        }
        /* Offcanvas Modern Style */
        .offcanvas-modern {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
        }
        .menu-grid-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 15px;
            text-decoration: none;
            color: #334155;
            background: #fff;
            border-radius: 16px;
            transition: all 0.2s ease;
            height: 100%;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .menu-grid-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            color: #198754;
        }
        .menu-grid-card span {
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 10px;
        }
        .icon-soft-box {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
        .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
        .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
        .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); color: #6c757d; }
        .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm sticky-top w-100 m-0 p-0 border-0 rounded-0">
        <div class="navbar-desktop-container">
            <!-- Brand (Left) -->
            <div class="nav-brand-box">
                <a class="navbar-brand m-0 p-0 d-flex align-items-center bg-transparent border-0 shadow-none" href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/logo-posyandu.png') }}" alt="Logo" class="h-12 w-auto bg-transparent shadow-none" style="height: 48px;">
                    <span class="ms-1">Posyandu</span>
                </a>
            </div>

            <!-- Desktop Navigation Menu (Center) -->
            <div class="desktop-menu">
                <a href="{{ route('dashboard') }}" class="nav-link {{ (request()->routeIs('dashboard') || request()->is('/')) ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('balita.index') }}" class="nav-link {{ request()->is('balita*') ? 'active' : '' }}">
                    <i class="fa-solid fa-baby"></i>
                    <span>Balita</span>
                </a>
                <a href="{{ route('pemeriksaan.index') }}" class="nav-link {{ request()->is('pemeriksaan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-stethoscope"></i>
                    <span>Periksa</span>
                </a>
                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalLainnya" class="nav-link">
                    <i class="fa-solid fa-bars-staggered"></i>
                    <span>Lainnya</span>
                </a>
            </div>

            <!-- User Profile (Right) -->
            <div class="nav-user-box">
                <span class="navbar-text fw-bold text-dark m-0 p-0">
                    {{ Auth::user()->nama_lengkap ?? 'Kader' }}
                </span>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="container-fluid p-3 p-md-4">
        {{ $slot }}
    </main>

    <!-- Bottom Navigation Bar for Mobile -->
    <nav class="navbar fixed-bottom bottom-nav p-0">
        <div class="container-fluid px-0 h-100">
            <div class="bottom-nav-container">
                <!-- Menu Dashboard -->
                <a href="{{ route('dashboard') }}" class="nav-link {{ (request()->routeIs('dashboard') || request()->routeIs('warga.dashboard') || request()->is('/')) ? 'active' : '' }}">
                    <div class="ikon-wrapper">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <span>Beranda</span>
                </a>
                <!-- Menu Data Balita -->
                <a href="{{ route('balita.index') }}" class="nav-link {{ request()->is('balita*') ? 'active' : '' }}">
                    <div class="ikon-wrapper">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <span>Balita</span>
                </a>
                <!-- Menu Pemeriksaan -->
                <a href="{{ route('pemeriksaan.index') }}" class="nav-link {{ (request()->is('pemeriksaan*') && !request()->routeIs('dashboard') && !request()->routeIs('warga.dashboard')) ? 'active' : '' }}">
                    <div class="ikon-wrapper">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>
                    <span>Periksa</span>
                </a>
                <!-- Menu Lainnya (Offcanvas Trigger) -->
                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalLainnya" class="nav-link text-secondary nav-link-lainnya">
                    <div class="ikon-wrapper">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </div>
                    <span>Lainnya</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Modal for Lainnya Menu (Ultra Wide & Glass) -->
    <div class="modal fade no-scrollbar" id="modalLainnya" tabindex="-1" aria-labelledby="modalLainnyaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 95% !important; margin: 1.75rem auto;">
            <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden" style="background: rgba(255, 255, 255, 0.7) !important; backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.4) !important;">
                <div class="modal-header border-0 pt-4 px-4 px-md-5">
                    <h5 class="modal-title fw-800 text-dark" id="modalLainnyaLabel"><i class="fa-solid fa-layer-group me-2 text-success"></i> Menu Tambahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 p-md-5 pb-5 mb-5 no-scrollbar" style="overflow-y: auto; max-height: 80vh; -ms-overflow-style: none; scrollbar-width: none;">
                    <div class="row g-4 justify-content-center text-center">
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('ibu.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('ibu.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-success">
                                    <i class="fa-solid fa-id-card"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Master Ibu</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('pelayanan-kb.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('pelayanan-kb.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-primary">
                                    <i class="fa-solid fa-pills"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Pelayanan KB</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('ibu-nifas.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('ibu-nifas.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-danger">
                                    <i class="fa-solid fa-heart-pulse"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Nifas & Vit A</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('pus-wus.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('pus-wus.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-warning">
                                    <i class="fa-solid fa-venus-mars"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Data PUS/WUS</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('barang-gizi.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('barang-gizi.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-warning">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Barang Gizi</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('laporan.cetakF1') }}" target="_blank" class="menu-grid-card shadow-sm">
                                <div class="icon-soft-box bg-soft-info">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Laporan F1</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('pengumuman.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-primary">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Pengumuman</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('buku-administrasi.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('buku-administrasi.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-info">
                                    <i class="fa-solid fa-book-medical"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Administrasi</span>
                            </a>
                        </div>
                        @if(Auth::user()->role === 'admin')
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('admin.arsip.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('admin.arsip.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-dark">
                                    <i class="fa-solid fa-box-archive"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Arsip Data</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('admin.audit-trail') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('admin.audit-trail') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-danger">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Audit Trail</span>
                            </a>
                        </div>
                        @endif
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('pengaturan.index') }}" class="menu-grid-card shadow-sm {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                                <div class="icon-soft-box bg-soft-secondary">
                                    <i class="fa-solid fa-gear"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2">Pengaturan</span>
                            </a>
                        </div>

                        <!-- Menu Logout -->
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="#" onclick="event.preventDefault(); confirmLogoutKader();" class="menu-grid-card shadow-sm border border-danger border-opacity-10">
                                <div class="icon-soft-box bg-soft-danger text-danger">
                                    <i class="fa-solid fa-right-from-bracket text-danger"></i>
                                </div>
                                <span class="small fw-bold d-block mt-2 text-danger">Keluar</span>
                            </a>
                        </div>

                        <!-- Spacer agar menu tidak menempel ke Bottom Nav -->
                        <div class="col-12" style="height: 80px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4 pt-3 border-top d-none">
        <form id="logout-form-kader" method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
        </form>
    </div>
            
            <script>
                function confirmLogoutKader() {
                    Swal.fire({
                        title: 'Yakin ingin keluar?',
                        text: "Sesi Anda akan diakhiri dan kembali ke halaman utama.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#dc3545',
                        confirmButtonText: 'Ya, Logout',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('logout-form-kader').submit();
                        }
                    });
                }
            </script>
        </div>
    </div>

    <!-- JavaScript Libraries (Cloudflare CDN - More Stable) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.1/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global SweetAlert2 Notifications -->
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `{!! session('success') !!}`,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-4'
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Opps!',
                html: `{!! session('error') !!}`,
                confirmButtonColor: '#dc3545',
                customClass: {
                    popup: 'rounded-4'
                }
            });
        @endif

        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                html: `{!! session('warning') !!}`,
                confirmButtonColor: '#ffc107',
                customClass: {
                    popup: 'rounded-4'
                }
            });
        @endif

        @if($errors->has('msg'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: `{!! $errors->first('msg') !!}`,
                confirmButtonColor: '#dc3545',
                customClass: {
                    popup: 'rounded-4'
                }
            });
        @endif
    </script>

    <!-- Page Specific Scripts -->
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalMenu = document.getElementById('modalLainnya');
            const btnLainnya = document.querySelector('.nav-link-lainnya');
            const navLinks = document.querySelectorAll('.nav-link'); // Semua link navigasi

            if (modalMenu && btnLainnya) {
                // Saat modal mulai dibuka
                modalMenu.addEventListener('show.bs.modal', function () {
                    // 1. Matikan paksa warna hijau di semua menu navigasi lain
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        link.classList.add('text-secondary');
                    });

                    // 2. Nyalakan hijau hanya untuk 'Lainnya'
                    btnLainnya.classList.add('active-modal');
                    btnLainnya.classList.remove('text-secondary');
                });

                // Saat modal mulai ditutup
                modalMenu.addEventListener('hide.bs.modal', function () {
                    // Refresh halaman untuk mengembalikan status aktif Blade yang asli
                    location.reload();
                });
            }
        });
    </script>
</body>
</html>
