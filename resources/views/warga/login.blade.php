<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek KMS Digital - Posyandu Cempaka II</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #e8f5e9 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1.5px solid #e2e8f0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            border-color: #10b981;
        }
    </style>
</head>
<body>

    <div class="login-card shadow-lg">
        <div class="login-header">
            <div class="mb-3">
                <img src="{{ asset('images/logo-posyandu.png') }}" alt="Logo" class="img-fluid" style="height: 70px; width: auto;">
            </div>
            <h4 class="fw-bold mb-1">KMS Digital Warga</h4>
            <p class="small mb-0 opacity-75">Silakan masuk untuk memantau tumbuh kembang anak.</p>
        </div>
        
        <div class="p-4 p-md-5 bg-white">
            <form action="{{ route('warga.login.submit') }}" method="POST">
                @csrf
                
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                @if(session('error'))
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Akses Ditolak',
                            html: '{!! session('error') !!}',
                            confirmButtonColor: '#10b981',
                            timer: 4000,
                            timerProgressBar: true
                        });
                    </script>
                @endif

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Nomor KMS</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-id-card"></i></span>
                        <input type="text" name="no_kms" class="form-control border-start-0 ps-0" placeholder="Contoh: KMS-001" value="{{ old('no_kms') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">PIN Keamanan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-key"></i></span>
                        <input type="password" name="pin" class="form-control border-start-0 ps-0" placeholder="6 Digit PIN" maxlength="6" inputmode="numeric" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow-sm mb-3">
                    Buka KMS Sekarang <i class="fas fa-arrow-right ms-2"></i>
                </button>

                <div class="text-center">
                    <a href="/" class="text-decoration-none small text-muted hover-success">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
