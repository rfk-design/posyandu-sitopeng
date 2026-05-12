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

        <!-- Right Side: Unified Auth Container -->
        <div class="login-form-side">
            <div class="login-form-side-container" x-data="{ isLogin: {{ $errors->has('nama_lengkap') || $errors->has('username') ? 'false' : 'true' }} }">
                
                <!-- Wrapper for stable height and cross-fade -->
                <div class="position-relative w-100" style="min-height: 520px;">
                    <!-- Login Form Area -->
                    <div class="form-container position-absolute top-0 start-0 w-100" 
                        x-show="isLogin" 
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform translate-x-8"
                        x-transition:enter-end="opacity-100 transform translate-x-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform translate-x-0"
                        x-transition:leave-end="opacity-0 transform -translate-x-8">
                        
                        <div class="text-center mb-4">
                            @php
                                $hour = date('H');
                                if ($hour < 11) { $greet = 'Pagi ☀️'; }
                                elseif ($hour < 15) { $greet = 'Siang 🌤️'; }
                                elseif ($hour < 18) { $greet = 'Sore 🌥️'; }
                                else { $greet = 'Malam 🌙'; }
                            @endphp
                            
                            <p class="text-emerald-600 fw-bold small mb-1">Selamat {{ $greet }}, Kader Cempaka II</p>
                            <h2 class="fw-800 text-gradient mb-1">Masuk ke Akun</h2>
                            <p class="text-gray-500 small d-none d-md-block">Kelola data balita dengan mudah dan cepat.</p>
                        </div>

                        <!-- Session Status -->
                        @if (session('status'))
                            <div class="alert alert-success border-0 rounded-4 shadow-sm mb-3 small" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email Address -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold small text-gray-600 ps-1">Email Kader</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="email" type="email" name="email" class="form-control py-2" placeholder="Masukkan email Anda" value="{{ old('email') }}" required autofocus>
                                </div>
                                @if ($errors->has('email') && !old('nama_lengkap'))
                                    <div class="text-danger small mt-1 ps-2"><i class="fas fa-circle-exclamation me-1"></i> {{ $errors->first('email') }}</div>
                                @endif
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-bold small text-gray-600 ps-1">Kata Sandi</label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-decoration-none small fw-bold text-emerald-600">Lupa?</a>
                                    @endif
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="password" type="password" name="password" class="form-control py-2" placeholder="••••••••" required autocomplete="current-password">
                                </div>
                            </div>

                            <div class="d-grid gap-2 mb-4">
                                <button type="submit" class="btn btn-login shadow-sm py-2">
                                    Masuk Aplikasi <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="text-gray-500 small">Belum terdaftar? 
                                    <a href="javascript:void(0)" @click="isLogin = false" class="fw-bold text-emerald-600 text-decoration-none">Daftar Sekarang</a>
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- Register Form Area -->
                    <div class="form-container position-absolute top-0 start-0 w-100" 
                        x-show="!isLogin" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform translate-x-8"
                        x-transition:enter-end="opacity-100 transform translate-x-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform translate-x-0"
                        x-transition:leave-end="opacity-0 transform -translate-x-8">
                        
                        <div class="text-center mb-3">
                            <h2 class="fw-800 text-gradient mb-1">
                                <i class="fas fa-user-plus me-2 small"></i>Pendaftaran Kader
                            </h2>
                            <p class="text-gray-500 small d-none d-md-block">Bergabunglah bersama <b>Posyandu Cempaka II</b>.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Nama Lengkap -->
                            <div class="mb-2">
                                <label for="nama_lengkap" class="form-label fw-bold small text-gray-600 ps-1">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input id="nama_lengkap" type="text" name="nama_lengkap" class="form-control py-2" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required>
                                </div>
                                <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-0" />
                            </div>

                            <!-- Username -->
                            <div class="mb-2">
                                <label for="username" class="form-label fw-bold small text-gray-600 ps-1">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    <input id="username" type="text" name="username" class="form-control py-2" placeholder="Username" value="{{ old('username') }}" required>
                                </div>
                                <x-input-error :messages="$errors->get('username')" class="mt-0" />
                            </div>

                            <!-- Email -->
                            <div class="mb-2">
                                <label for="reg_email" class="form-label fw-bold small text-gray-600 ps-1">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="reg_email" type="email" name="email" class="form-control py-2" placeholder="email@gmail.com" value="{{ old('email') }}" required>
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-0" />
                            </div>

                            <!-- Password -->
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label for="reg_password" class="form-label fw-bold small text-gray-600 ps-1">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input id="reg_password" type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-bold small text-gray-600 ps-1">Konfirmasi</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control py-2" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="col-12 mt-0" />
                            </div>

                            <div class="d-grid gap-2 mb-4">
                                <button type="submit" class="btn btn-login shadow-sm py-2">
                                    Daftar Sekarang <i class="fas fa-user-plus ms-2"></i>
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="text-gray-500 small">Sudah punya akun? 
                                    <a href="javascript:void(0)" @click="isLogin = true" class="fw-bold text-emerald-600 text-decoration-none">Masuk di Sini</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-guest-layout>
