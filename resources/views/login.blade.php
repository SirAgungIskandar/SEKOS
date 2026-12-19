<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEKOS — Masuk & Daftar</title>
    @vite(['resources/css/login.css', 'resources/js/login.js'])
</head>

<body>
    @php
        $hasRegisterError = $errors->has('name') || old('form_type') === 'register';
        $initialMode = $hasRegisterError ? 'register' : 'login';
    @endphp

    <main class="auth-shell {{ $initialMode === 'register' ? 'is-register' : '' }}" id="authShell"
        data-mode="{{ $initialMode }}">
        <!-- PANEL FORM LOGIN & REGISTER -->
        <section class="auth-forms" aria-label="Formulir autentikasi">
            <header class="auth-header">
                <a href="{{ url('/') }}" class="brand">
                    <span class="brand-badge">⌂</span>
                    <span class="brand-name">SEKOS</span>
                </a>
            </header>

            <div class="forms-stage">
                @if (session('status'))
                    <div class="alert-status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM LOGIN -->
                <form class="auth-form {{ $initialMode === 'login' ? 'is-active' : '' }}" id="loginForm"
                    action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="login">

                    <p class="eyebrow">SEWA KOST, LEBIH MUDAH</p>
                    <h1 class="auth-title">Selamat datang!</h1>
                    <p class="auth-subtitle">Masuk untuk mencari kost dan mengelola pesananmu.</p>

                    <div class="field">
                        <label for="loginEmail">Alamat email</label>
                        <div class="input-wrap">
                            <input id="loginEmail" name="email" type="email"
                                value="{{ old('form_type') === 'login' ? old('email') : '' }}"
                                placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="loginPassword">Kata sandi</label>
                        <div class="input-wrap">
                            <input id="loginPassword" name="password" type="password" placeholder="Masukkan kata sandi"
                                required>
                            <button type="button" class="toggle-pass" data-target="loginPassword"
                                aria-label="Lihat kata sandi">👁</button>
                        </div>
                    </div>

                    <div class="form-meta">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" value="1"
                                {{ old('remember') ? 'checked' : '' }}>
                            Ingat saya
                        </label>
                        <a href="#" class="link-muted">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Masuk</span>
                        <span aria-hidden="true">→</span>
                    </button>

                    <p class="switch-text">
                        Belum punya akun?
                        <button type="button" class="btn-switch" data-switch="register">Daftar sekarang</button>
                    </p>
                </form>

                <!-- FORM REGISTER -->
                <form class="auth-form {{ $initialMode === 'register' ? 'is-active' : '' }}" id="registerForm"
                    action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="register">

                    <p class="eyebrow">MULAI PERJALANANMU</p>
                    <h1 class="auth-title">Buat akun baru</h1>
                    <p class="auth-subtitle">Daftar gratis untuk menyimpan kost favorit dan booking.</p>

                    <div class="field">
                        <label for="regName">Nama lengkap</label>
                        <div class="input-wrap">
                            <input id="regName" name="name" type="text"
                                value="{{ old('form_type') === 'register' ? old('name') : '' }}"
                                placeholder="Nama lengkapmu" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="regEmail">Alamat email</label>
                        <div class="input-wrap">
                            <input id="regEmail" name="email" type="email"
                                value="{{ old('form_type') === 'register' ? old('email') : '' }}"
                                placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="regPassword">Kata sandi</label>
                        <div class="input-wrap">
                            <input id="regPassword" name="password" type="password" placeholder="Minimal 8 karakter"
                                required>
                            <button type="button" class="toggle-pass" data-target="regPassword"
                                aria-label="Lihat kata sandi">👁</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Daftar</span>
                        <span aria-hidden="true">→</span>
                    </button>

                    <p class="switch-text">
                        Sudah punya akun?
                        <button type="button" class="btn-switch" data-switch="login">Masuk di sini</button>
                    </p>
                </form>
            </div>

            <footer class="auth-footer">
                <span>© 2026 SEKOS</span>
                <a href="#">Pusat bantuan</a>
            </footer>
        </section>

        <!-- PANEL GAMBAR (BERGESER KE KIRI SAAT REGISTER) -->
        <aside class="auth-media" aria-label="Showcase SEKOS">
            <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1400&q=80"
                alt="Kamar kost hangat dan estetik">
            <div class="media-overlay"></div>
            <span class="media-chip">01 / SEWA KOST</span>
            <div class="media-caption">
                <h2>Temukan tempat<br>untuk pulang.</h2>
                <p>Cari, pesan, dan bayar kost dalam satu tempat.</p>
            </div>
        </aside>
    </main>
</body>

</html>
