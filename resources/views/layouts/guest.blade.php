<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Posyandu') }} - Login</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">
        <link rel="shortcut icon" href="{{ asset('images/logo-posyandu.png') }}?v={{ time() }}">

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            html, body {
                height: 100%;
                overflow: hidden;
                margin: 0;
                padding: 0;
                background: linear-gradient(135deg, rgba(1, 98, 150, 0.7) 0%, rgba(16, 185, 129, 0.6) 100%), 
                            url('images/bg-login.jpg');
                background-size: cover;
                background-position: center;
            }
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                color: #1e293b;
                display: flex;
                align-items: center;
                justify-content: center;
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
            body::-webkit-scrollbar {
                display: none;
            }
            .vh-100 {
                height: 100vh !important;
            }
            .text-gradient {
                background: linear-gradient(135deg, #064e3b 0%, #10b981 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                display: inline-block;
            }
            .auth-container {
                width: 100%;
                height: 100%;
                display: flex;
            }
            .login-image-side {
                flex: 1.2;
                display: flex;
                align-items: end;
                padding: 60px;
            }
            .login-form-side {
                flex: 0.8;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 40px;
                position: relative;
                z-index: 2;
            }
            @media (max-width: 991.98px) {
                .login-image-side { 
                    display: none; 
                }
                .login-form-side { 
                    width: 100%; 
                    flex: 1;
                    padding: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 100vh;
                }
                .login-form-side-container {
                    padding: 25px 20px !important; 
                    border-radius: 2rem !important;
                    margin: auto;
                    width: 94% !important;
                    max-width: none !important;
                    height: auto !important;
                    position: relative;
                }
                .text-gradient {
                    font-size: 1.25rem !important;
                }
                .form-control {
                    font-size: 0.8125rem !important;
                    padding: 8px 12px !important;
                    border-radius: 12px !important;
                }
                .input-group-text {
                    padding: 8px 12px !important;
                    border-radius: 12px 0 0 12px !important;
                }
                .form-label {
                    font-size: 0.75rem !important;
                    margin-bottom: 2px !important;
                }
                .btn-login {
                    padding: 12px !important;
                    font-size: 0.875rem !important;
                    border-radius: 12px !important;
                }
                .mb-4 { margin-bottom: 0.75rem !important; }
                .mb-3 { margin-bottom: 0.5rem !important; }
                .mb-2 { margin-bottom: 0.35rem !important; }
                .mt-5 { margin-top: 1.25rem !important; }
            }
            .login-form-side-container {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 3rem;
                padding: 50px;
                width: 100%;
                max-width: 480px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                border: 1px solid rgba(255, 255, 255, 0.3);
                animation: floatIn 0.8s ease-out;
            }
            @keyframes floatIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .form-container {
                width: 100%;
            }
            .form-control {
                border-radius: 14px;
                padding: 14px 18px;
                border: 1.5px solid #e2e8f0;
                background: #ffffff;
                font-weight: 500;
                color: #1e293b;
                transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .form-control:focus {
                background: #ffffff;
                border-color: #10b981;
                box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
                outline: none;
            }
            .btn-login {
                background: linear-gradient(135deg, #059669 0%, #10b981 100%);
                border: none;
                border-radius: 14px;
                padding: 16px;
                font-weight: 700;
                color: white;
                letter-spacing: 0.5px;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            }
            .btn-login:hover {
                transform: translateY(-4px);
                box-shadow: 0 15px 25px -5px rgba(5, 150, 105, 0.4);
                filter: brightness(1.05);
            }
            .btn-login:active {
                transform: translateY(-1px);
            }
            .input-group-text {
                border-radius: 14px 0 0 14px;
                background: #ffffff;
                border: 1.5px solid #e2e8f0;
                border-right: none;
                color: #94a3b8;
                padding-left: 20px;
                padding-right: 10px;
            }
            .input-group .form-control {
                border-radius: 0 14px 14px 0;
                border-left: none;
            }
            .input-group:focus-within .input-group-text {
                border-color: #10b981;
                color: #10b981;
            }
            @media (max-width: 991.98px) {
                .login-image-side {
                    display: none !important;
                }
                .login-form-side {
                    padding: 30px;
                }
            }
        </style>
    </head>
    <body class="antialiased position-relative">
        <!-- Global Branding Logo (Top Left) -->
        <div class="position-absolute z-50" style="top: 3rem; left: 3rem;">
            <img src="{{ asset('images/logo-posyandu.png') }}" alt="Logo" class="w-auto bg-transparent shadow-none" style="height: 220px; filter: drop-shadow(0 20px 13px rgba(0, 0, 0, 0.03)) drop-shadow(0 8px 5px rgba(0, 0, 0, 0.08));">
        </div>

        {{ $slot }}

        <!-- Bootstrap Bundle JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- SweetAlert2 -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.1/sweetalert2.all.min.js"></script>
        
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            @if(session('success'))
                Toast.fire({
                    icon: 'success',
                    title: '{{ session('success') }}'
                });
            @endif

            @if(session('error'))
                Toast.fire({
                    icon: 'error',
                    title: '{{ session('error') }}'
                });
            @endif

            @if($errors->has('msg'))
                Toast.fire({
                    icon: 'error',
                    title: '{{ $errors->first('msg') }}'
                });
            @endif
        </script>
    </body>
</html>
