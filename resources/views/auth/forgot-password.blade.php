<x-guest-layout>
    <div class="auth-container">
        <!-- Left Side: Image & Branding -->
        <div class="login-image-side">
            <div class="branding-content text-start w-100">
                <h1 class="display-5 text-white mb-4" style="line-height: 1.3; text-shadow: 0px 4px 15px rgba(0,0,0,0.4); font-weight: 800;">
                    Wujudkan Generasi Sehat <br>
                    <span>Bersama Posyandu Cempaka II.</span>
                </h1>
                <p class="text-white-50 mb-0" style="text-shadow: 0px 2px 8px rgba(0,0,0,0.3); max-width: 550px; font-weight: 400; line-height: 1.8; font-size: 1.1rem;">
                    Satu langkah kecil hari ini, untuk senyum sehat mereka di masa depan. Mari kelola tumbuh kembang anak dengan lebih baik dan terencana.
                </p>
            </div>
        </div>

        <!-- Right Side: Forgot Password Form -->
        <div class="login-form-side">
            <div class="login-form-side-container">
                <div class="form-container">
                    <div class="text-center mb-4">
                        <h2 class="fw-800 text-gradient mb-1">Lupa Kata Sandi?</h2>
                        <div class="mx-auto mb-2 d-none d-md-block" style="width: 50px; height: 3px; background: linear-gradient(to right, #10b981, #34d399); border-radius: 10px;"></div>
                        <p class="text-gray-500 small fw-light px-4 d-none d-md-block">Jangan khawatir. Masukkan email Anda dan kami akan kirimkan link reset password untuk memulihkan akun Anda.</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-4 pb-2">
                            <label for="email" class="form-label fw-bold small text-gray-600 ps-1">Email Terdaftar</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" name="email" class="form-control py-2" 
                                    placeholder="email@gmail.com" value="{{ old('email') }}" required autofocus>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-login shadow-sm py-2">
                                Kirim Link Reset <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>

                        <div class="text-center mt-5">
                            <a href="{{ route('login') }}" class="text-emerald-600 fw-bold small text-decoration-none hover-underline">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Login
                            </a>
                        </div>
                    </form>
                </div> <!-- End form-container -->
            </div> <!-- End login-form-side-container -->
        </div>
    </div>
</x-guest-layout>
