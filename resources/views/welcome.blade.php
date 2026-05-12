<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu Cempaka II - Beranda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }
        /* Brute-force: Menghilangkan scrollbar secara global */
        html, body {
            -ms-overflow-style: none !important; /* IE and Edge */
            scrollbar-width: none !important; /* Firefox */
        }

        html::-webkit-scrollbar, 
        body::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            background: transparent !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .hero-section {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
            padding: 80px 0 60px 0;
            position: relative;
            z-index: 1;
        }
        .floating-anim {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .kms-card {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.04) !important;
            border-radius: 32px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08) !important;
        }
        .form-label-clean {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b; /* Slate gray */
            font-weight: 700;
        }
        .input-group-clean {
            background-color: #f8f9fa;
            border-radius: 12px !important;
            transition: all 0.2s ease-in-out;
            border: 1px solid transparent;
        }
        .input-group-clean:focus-within {
            background-color: #ffffff;
            border-color: rgba(16, 185, 129, 0.4);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
        .input-group-clean .input-group-text {
            background-color: transparent;
            border: none;
            padding-left: 20px;
            color: #94a3b8;
            transition: color 0.2s ease-in-out;
        }
        .input-group-clean .form-control-clean {
            background-color: transparent !important;
            border: none !important;
            padding-left: 10px;
        }
        .input-group-clean:focus-within .input-group-text {
            color: #10b981;
        }
        .btn-clean-gradient {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 12px !important;
            box-shadow: 0 8px 15px rgba(16, 185, 129, 0.3);
            color: white;
            padding: 16px 20px;
            font-weight: 700;
            transition: all 0.3s;
        }
        .btn-clean-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(16, 185, 129, 0.4);
            color: white;
        }
        .card-pengumuman {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 20px !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
            background: rgba(255, 255, 255, 0.7) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            overflow: hidden;
            margin-bottom: 25px;
        }
        .card-pengumuman:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .section-pengumuman-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding-bottom: 120px !important;
        }
        .icon-box-announcement {
            width: 60px;
            height: 60px;
            min-width: 60px;
            background-color: #d1fae5;
            color: #047857;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.5rem;
        }
        .badge-announcement {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            display: inline-block;
        }
        .hover-white:hover {
            color: #ffffff !important;
            transition: color 0.2s ease;
        }
    </style>
</head>
<body>
    <main style="flex: 1; display: flex; flex-direction: column;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-2">
        <div class="container-fluid px-3 px-md-4">
            <a class="navbar-brand fw-bold text-success d-flex align-items-center" href="/">
                <img src="{{ asset('images/logo-posyandu.png') }}" alt="Logo" class="me-2" style="height: 64px; width: auto;">
                <span>Posyandu Cempaka II</span>
            </a>
            <div class="d-flex">
                {{-- Tombol Login Kader disembunyikan (Hidden Path) sesuai instruksi --}}
            </div>
        </div>
    </nav>

    <!-- Hero Section (Split Layout) -->
    <section class="hero-section w-100 py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Kolom Kiri: Teks -->
                <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                    <h1 class="display-3 fw-800 mb-4" style="color: #064e3b !important; line-height: 1.2; font-weight: 800;">
                        Selamat Datang di <span class="text-success">Posyandu</span> Cempaka II
                    </h1>
                    <p class="lead mb-4 text-secondary fw-medium">
                        Layanan kesehatan ibu dan anak terpadu, mudah, dan transparan untuk masa depan balita yang lebih cerah.
                    </p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                        <a href="#section-login-warga" class="btn btn-success px-4 py-2 shadow-sm fw-bold">Cek KMS Sekarang</a>
                        <a href="#section-pengumuman" class="btn btn-outline-success px-4 py-2 fw-bold">Lihat Pengumuman</a>
                    </div>
                </div>
                <!-- Kolom Kanan: Ilustrasi -->
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('images/bg-ilustrasi.jpg') }}" alt="Ilustrasi Posyandu" class="img-fluid floating-anim" style="max-height: 450px; background: transparent; border: none; box-shadow: none;">
                </div>
            </div>
        </div>
    </section>

    <!-- Pembungkus Besar (Bawah) -->
    <section id="section-kms" class="py-5" style="background: linear-gradient(rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.95)), url('{{ asset('images/bg-info.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; padding-bottom: 80px;">
        
        <!-- Cek KMS Section (Floating) -->
        <section id="section-login-warga" class="container" style="padding-top: 40px; position: relative; z-index: 10;">
            <div class="row justify-content-center">
                <div id="area-login-warga" class="col-md-8 col-lg-6">
                    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5" style="background: rgba(255, 255, 255, 0.9) !important; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5) !important;">
                        <!-- Ikon & Teks Header -->
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3" style="width: 70px; height: 70px;">
                                <i class="fas fa-chart-line fa-2x"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-1">KMS Digital Terintegrasi</h4>
                            <p class="text-muted small px-3">Pantau riwayat penimbangan, imunisasi, dan grafik KMS buah hati Anda cukup melalui smartphone.</p>
                        </div>

                        <!-- Form Login -->
                        <form action="{{ route('warga.login.submit') }}" method="POST">
                            @csrf
                            
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            @if(session('error'))
                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Login Gagal',
                                        html: '{!! session('error') !!}',
                                        confirmButtonColor: '#198754'
                                    });
                                </script>
                            @endif

                            <!-- Input Nomor KMS -->
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">NOMOR KMS</label>
                                <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-id-card"></i></span>
                                    <input type="text" name="no_kms" class="form-control border-start-0 ps-0 fs-6 shadow-none" placeholder="Contoh: KMS-2026-XXXX" required>
                                </div>
                            </div>

                            <!-- Input PIN -->
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">PIN KEAMANAN (6 DIGIT)</label>
                                <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-key"></i></span>
                                    <input type="password" name="pin" class="form-control border-start-0 ps-0 fs-6 shadow-none" placeholder="Masukkan 6 digit angka" maxlength="6" inputmode="numeric" required>
                                </div>
                            </div>

                            <!-- Tombol Login -->
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold rounded-pill shadow-sm py-3" style="letter-spacing: 0.5px;">
                                Masuk ke KMS Sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <!-- Bantuan -->
                            <div class="text-center mt-4">
                                <p class="text-muted" style="font-size: 13px;">Belum punya PIN? <a href="#" class="text-success text-decoration-none fw-bold">Hubungi Kader Posyandu</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pengumuman Section -->
        <section id="section-pengumuman" class="section-pengumuman-wrapper py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Pengumuman Terbaru</h2>
                <p class="text-muted">Informasi penting terkait jadwal dan kegiatan posyandu.</p>
            </div>

            <div class="row g-4">
                @forelse ($pengumumans as $pengumuman)
                    <div class="col-lg-6">
                        <div class="card card-pengumuman h-100 shadow-sm border-0 border-top border-4 border-success mb-0">
                            <div class="card-body p-4 d-flex align-items-start gap-4">
                                <!-- Ikon Bergaya Soft UI -->
                                <div class="icon-box-announcement shadow-sm">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                
                                <!-- Konten Teks -->
                                <div class="flex-grow-1 d-flex flex-column h-100">
                                    <h5 class="fw-bold text-dark mb-1">{{ $pengumuman->judul }}</h5>
                                    <div class="small text-muted d-flex align-items-center mb-3">
                                        <i class="fa-regular fa-calendar-days me-2"></i>
                                        {{ \Carbon\Carbon::parse($pengumuman->tanggal_kegiatan)->translatedFormat('d F Y') }}
                                    </div>
                                    <p class="text-secondary mb-3 lh-lg flex-grow-1" style="font-size: 0.95rem;">{{ $pengumuman->isi }}</p>
                                    
                                    <!-- Kategori Badge -->
                                    <div class="mt-auto">
                                        <div class="badge-announcement d-inline-block">
                                            <i class="fa-solid fa-tag me-1 small"></i> Informasi Umum
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted opacity-50">
                            <i class="fa-regular fa-folder-open fa-3x mb-3"></i>
                            <h5>Belum ada pengumuman saat ini.</h5>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="text-white py-5 mt-auto" style="background-color: #1b4332;">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <!-- Kolom 1: Branding -->
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3 d-flex align-items-center justify-content-center justify-content-md-start">
                        <i class="fa-solid fa-house-medical me-2 text-success"></i> Posyandu Cempaka II
                    </h5>
                    <p class="small text-white-50 lh-lg">
                        Mewujudkan generasi sehat dan cerdas melalui pelayanan terpadu. Kami berkomitmen memberikan pemantauan tumbuh kembang terbaik bagi buah hati Anda.
                    </p>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white">Beranda</a></li>
                        <li class="mb-2"><a href="#area-login-warga" class="text-white-50 text-decoration-none hover-white">Cek KMS</a></li>
                        <li class="mb-2"><a href="#section-pengumuman" class="text-white-50 text-decoration-none hover-white">Jadwal Posyandu</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak -->
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Kontak Kami</h5>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2 d-flex align-items-start justify-content-center justify-content-md-start">
                            <i class="fa-solid fa-location-dot me-3 mt-1"></i>
                            Posyandu Cempaka II, Kelurahan Kalijaga, Kota Cirebon.
                        </li>
                        <li class="mb-2 d-flex align-items-center justify-content-center justify-content-md-start">
                            <i class="fa-brands fa-whatsapp me-3"></i>
                            +62 812-3456-XXXX
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 border-white opacity-10">

            <div class="text-center small text-white-50">
                <p class="mb-0">&copy; {{ date('Y') }} Posyandu Cempaka II. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
