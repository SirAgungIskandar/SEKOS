<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEKOS — Dashboard</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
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

            <section class="section map-section">
                <div class="section-header">
                    <div>
                        <p class="section-eyebrow">JELAJAHI LOKASI</p>
                        <h2 class="section-title">Lokasi kost</h2>
                        <p class="kost-location">4G7H+W6G, Padasuka, Kec. Cimahi Tengah, Kota Cimahi, Jawa Barat 40531</p>
                    </div>
                </div>
                <div id="kost-map" class="kost-map" role="application"
                    aria-label="Peta interaktif lokasi kost di Padasuka, Cimahi"></div>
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

                @php
                    $roomPhotos = [
                        'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1617104678098-de229db51175?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                    ];
                @endphp
                <div class="kost-grid">
                    @forelse ($kamars as $kamar)
                        <article class="kost-card">
                            <div class="kost-media">
                                <img src="{{ $roomPhotos[$loop->index] }}"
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
            <span class="footer-loc">Cimahi, Jawa Barat</span>
        </footer>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const kostMap = L.map('kost-map', {
            scrollWheelZoom: false
        }).setView([-6.8850625, 107.528078125], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(kostMap);

        L.circleMarker([-6.8850625, 107.528078125], {
            radius: 8,
            color: '#2c1632',
            fillColor: '#dce98a',
            fillOpacity: 1
        }).addTo(kostMap).bindPopup('4G7H+W6G, Padasuka, Kec. Cimahi Tengah, Kota Cimahi, Jawa Barat 40531');
    </script>
</body>

</html>
