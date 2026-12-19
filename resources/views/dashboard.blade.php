<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEKOS — Dashboard</title>
    @vite(['resources/css/dashboard.css'])
</head>

<body>
    <div class="page-wrapper">
        <!-- NAVBAR -->
        <header class="navbar">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-badge">⌂</span>
                <span class="brand-name">SEKOS</span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="nav-link is-active">Dashboard</a>
                <a href="{{ route('pemesanan.index') }}" class="nav-link">Pemesanan</a>
                <a href="{{ route('pembayaran.index') }}" class="nav-link">Pembayaran</a>
            </nav>

            <div class="nav-actions">
                <a href="#" class="icon-btn" title="Pusat bantuan" aria-label="Pusat bantuan">?</a>
                <details class="user-menu">
                    <summary class="user-pill">
                        <span class="user-icon">👤</span>
                        <span class="user-name">{{ Auth::user()->name ?? 'Pengguna' }}</span>
                        <span class="chevron">▾</span>
                    </summary>
                    <div class="user-dropdown">
                        <a href="#">Profil Saya</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">Keluar</button>
                        </form>
                    </div>
                </details>
            </div>
        </header>

        <main class="container">
            @if (session('status'))
                <div class="alert-status">{{ session('status') }}</div>
            @endif

            <!-- HERO BANNER -->
            <section class="hero-card">
                <div class="hero-text">
                    <p class="hero-eyebrow">
                        <span class="dot"></span>
                        SELAMAT DATANG, {{ strtoupper(Auth::user()->name ?? 'PENGGUNA') }}
                    </p>
                    <h1 class="hero-title">Kost yang pas buatmu.</h1>
                    <p class="hero-subtitle">Temukan tempat tinggal sesuai lokasi, fasilitas, dan bujetmu.</p>
                </div>

                <form class="search-box" action="{{ route('dashboard') }}" method="GET">
                    <div class="search-field">
                        <span class="field-icon">🏢</span>
                        <div class="field-content">
                            <label for="lantai">Lantai</label>
                            <select id="lantai" name="lantai">
                                <option value="" {{ ($selectedLantai ?? '') === '' ? 'selected' : '' }}>Semua
                                    lantai</option>
                                <option value="Lantai 1"
                                    {{ ($selectedLantai ?? '') === 'Lantai 1' ? 'selected' : '' }}>
                                    Lantai 1</option>
                                <option value="Lantai 2"
                                    {{ ($selectedLantai ?? '') === 'Lantai 2' ? 'selected' : '' }}>
                                    Lantai 2</option>
                            </select>
                        </div>
                    </div>

                    <div class="search-field">
                        <span class="field-icon">⌂</span>
                        <div class="field-content">
                            <label for="status">Status kamar</label>
                            <select id="status" name="status">
                                <option value="" {{ ($selectedStatus ?? '') === '' ? 'selected' : '' }}>Semua
                                    status</option>
                                <option value="tersedia"
                                    {{ ($selectedStatus ?? '') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="terisi" {{ ($selectedStatus ?? '') === 'terisi' ? 'selected' : '' }}>
                                    Terisi</option>
                                <option value="perbaikan"
                                    {{ ($selectedStatus ?? '') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-search">
                        <span>Cari kamar</span>
                        <span aria-hidden="true">⌕</span>
                    </button>
                </form>
            </section>

            <!-- REKOMENDASI KOST -->
            <section class="section">
                <div class="section-header">
                    <div>
                        <p class="section-eyebrow">
                            PILIHAN {{ !empty($selectedLantai) ? strtoupper($selectedLantai) : 'TERBAIK' }}
                        </p>
                        <h2 class="section-title">Rekomendasi kost</h2>
                    </div>
                    <a href="{{ route('dashboard') }}" class="see-all">Lihat semua kost ↗</a>
                </div>

                <div class="kost-grid">
                    @forelse ($kamars as $kamar)
                        <article class="kost-card">
                            <div class="kost-media">
                                <img src="https://plus.unsplash.com/premium_photo-1676823553207-758c7a66e9bb?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                                    alt="Kamar {{ $kamar->nomor_kamar }}">
                                <span class="badge-type">{{ ucfirst($kamar->status) }}</span>
                                <button type="button" class="btn-bookmark" aria-label="Simpan kamar">🔖</button>
                            </div>
                            <div class="kost-body">
                                <div class="kost-head">
                                    <h3>Kamar {{ $kamar->nomor_kamar }}</h3>
                                    <span class="rating">{{ $kamar->lantai }}</span>
                                </div>
                                <p class="kost-facilities">{{ $kamar->catatan ?? 'Fasilitas standar kamar kost' }}</p>
                                <div class="kost-footer">
                                    <div class="price">
                                        <strong>Rp{{ number_format((int) $kamar->harga_bulanan, 0, ',', '.') }}</strong>
                                        <span>/ bulan</span>
                                    </div>
                                    <a href="#" class="btn-detail">Lihat kamar ›</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="auth-subtitle">Belum ada data kamar yang cocok dengan filter ini.</p>
                    @endforelse
                </div>
            </section>
        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <span class="footer-brand">SEKOS / Sewa Kost</span>
            <span class="footer-loc">Yogyakarta, Indonesia</span>
        </footer>
    </div>
</body>

</html>
