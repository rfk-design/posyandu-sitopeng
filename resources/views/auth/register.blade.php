<x-guest-layout>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeInUp">
                    <div class="card-header bg-success bg-opacity-10 border-0 p-4 text-center">
                        <h3 class="fw-bold text-dark mb-1">Daftar Akun Kader</h3>
                        <p class="text-muted small mb-0">Lengkapi data Anda untuk mulai mengelola Posyandu.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Nama Lengkap -->
                            <div class="mb-4">
                                <label for="nama_lengkap" class="form-label fw-bold small text-secondary ps-2">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input id="nama_lengkap" type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                        placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}" required autofocus autocomplete="name">
                                </div>
                                @error('nama_lengkap')
                                    <div class="text-danger small mt-2 ps-2">
                                        <i class="fas fa-circle-exclamation me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Username -->
                            <div class="mb-4">
                                <label for="username" class="form-label fw-bold small text-secondary ps-2">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="fas fa-user-tag"></i>
                                    </span>
                                    <input id="username" type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                        placeholder="Masukkan username" value="{{ old('username') }}" required>
                                </div>
                                @error('username')
                                    <div class="text-danger small mt-2 ps-2">
                                        <i class="fas fa-circle-exclamation me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold small text-secondary ps-2">Email Aktif</label>
                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                        placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="username">
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-2 ps-2">
                                        <i class="fas fa-circle-exclamation me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold small text-secondary ps-2">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                        placeholder="Minimal 8 karakter" required autocomplete="new-password">
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-2 ps-2">
                                        <i class="fas fa-circle-exclamation me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-5">
                                <label for="password_confirmation" class="form-label fw-bold small text-secondary ps-2">Konfirmasi Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text px-3">
                                        <i class="fas fa-shield-check"></i>
                                    </span>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" 
                                        placeholder="Ulangi kata sandi" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="d-grid gap-2 mb-4">
                                <button type="submit" class="btn btn-login shadow-sm py-3">
                                    Daftar Sekarang <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="text-muted small mb-0">Sudah punya akun? 
                                    <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">Masuk di sini</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
