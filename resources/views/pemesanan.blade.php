<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Kost — SEKOS</title>
    <style>
        :root {
            --bg-page: #f7f6f1;
            --bg-card: #ffffff;
            --bg-muted: #f2f1ec;
            --ink: #171717;
            --ink-muted: #6b6b66;
            --border: #e5e3db;
            --accent: #a6e32e;
            --accent-dark: #142407;
            --summary-dark: #181a14;
            --info-bg: #f1f0f8;
            --info-border: #dcd9ee;
            --info-ink: #4b4768;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg-page);
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 12px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--ink);
            font-weight: 800;
            font-size: 16px;
            letter-spacing: 0.02em;
        }

        .brand-badge {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: var(--accent);
            display: grid;
            place-items: center;
            color: var(--accent-dark);
            font-size: 14px;
            font-weight: 900;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            text-decoration: none;
            color: var(--ink-muted);
            font-size: 13px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            color: var(--ink);
            background: var(--bg-muted);
        }

        .nav-link.active {
            background: var(--accent);
            color: var(--accent-dark);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .user-pill {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            padding: 6px 12px;
            border-radius: 999px;
            color: var(--ink);
        }

        .btn-logout {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--ink-muted);
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-logout:hover {
            color: var(--ink);
            border-color: var(--ink);
        }

        /* Main container */
        .container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 28px 24px 48px;
            flex: 1;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--ink-muted);
            text-decoration: none;
            margin-bottom: 14px;
        }

        .back-link:hover {
            color: var(--ink);
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .page-subtitle {
            color: var(--ink-muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .stepper {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .step-active {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e9f8c6;
            color: #2b4704;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .step-muted {
            color: var(--ink-muted);
        }

        /* Layout grid */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1.45fr 0.9fr;
            gap: 20px;
            align-items: start;
        }

        .stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px 24px;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .field:last-child {
            margin-bottom: 0;
        }

        label {
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-muted);
        }

        input[type="date"],
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-page);
            padding: 0 12px;
            font-size: 13px;
            color: var(--ink);
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--ink);
            background: #ffffff;
        }

        .info-banner {
            background: var(--info-bg);
            border: 1px solid var(--info-border);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12px;
            color: var(--info-ink);
        }

        .info-banner strong {
            display: block;
            font-size: 12.5px;
            margin-bottom: 2px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* Summary card */
        .summary-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .summary-top {
            padding: 20px 22px 16px;
        }

        .summary-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .room-preview {
            display: flex;
            gap: 12px;
            align-items: center;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .room-thumb {
            width: 72px;
            height: 54px;
            border-radius: 10px;
            object-fit: cover;
            background: var(--bg-muted);
            flex-shrink: 0;
        }

        .room-name {
            font-size: 14px;
            font-weight: 700;
        }

        .room-meta {
            font-size: 11.5px;
            color: var(--ink-muted);
            margin-top: 2px;
        }

        .summary-rows {
            padding-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 12.5px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .summary-row span:first-child {
            color: var(--ink-muted);
        }

        .summary-row span:last-child {
            font-weight: 600;
        }

        .summary-dark {
            background: var(--summary-dark);
            color: #ffffff;
            padding: 18px 22px 20px;
        }

        .summary-dark-label {
            font-size: 10px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 10px;
        }

        .summary-dark-row {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 7px;
        }

        .summary-total-wrap {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            margin-top: 10px;
            padding-top: 12px;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .summary-total-label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.75);
        }

        .summary-total-value {
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
        }

        .btn-submit {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 10px;
            background: var(--accent);
            color: var(--accent-dark);
            font-size: 13.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            cursor: pointer;
            transition: filter 0.15s ease;
        }

        .btn-submit:hover {
            filter: brightness(0.96);
        }

        .security-note {
            text-align: center;
            font-size: 11px;
            color: var(--ink-muted);
            margin-top: 10px;
        }

        /* Footer */
        .footer {
            border-top: 1px solid var(--border);
            padding: 16px 32px;
            font-size: 12px;
            color: var(--ink-muted);
            display: flex;
            justify-content: space-between;
            background: #ffffff;
        }

        @media (max-width: 860px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-wrap: wrap;
                padding: 12px 18px;
            }
        }
    </style>
</head>

<body>
    <header class="topbar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-badge">⌂</span>
            <span>SEKOS</span>
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('pemesanan.index') }}" class="nav-link active">Pemesanan</a>
            <a href="{{ route('pembayaran.index') }}" class="nav-link">Pembayaran</a>
        </nav>

        <div class="user-menu">
            <span class="user-pill">{{ $user?->name ?? 'Naya' }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </header>

    <main class="container">
        <a href="{{ route('dashboard') }}" class="back-link">← Kembali ke dashboard</a>

        <div class="page-head">
            <div>
                <h1 class="page-title">Pemesanan kost</h1>
                <p class="page-subtitle">Lengkapi data dan periksa rincian sewa sebelum melanjutkan.</p>
            </div>

            <div class="stepper" aria-label="Langkah pemesanan">
                <span class="step-active">1 Pemesanan</span>
                <span class="step-muted">→ 2 Pembayaran</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali input kamu:</strong>
                <ul style="margin-left:18px; margin-top:4px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pemesanan.store') }}" method="POST" id="pemesananForm">
            @csrf

            <div class="checkout-grid">
                <div class="stack">
                    <section class="card">
                        <h2 class="card-title">Detail sewa</h2>

                        @if ($kamars->isNotEmpty())
                            <div class="field">
                                <label for="kamar_id">Pilih kamar</label>
                                <select name="kamar_id" id="kamar_id">
                                    @foreach ($kamars as $item)
                                        <option value="{{ $item->id }}"
                                            data-harga="{{ (int) $item->harga_bulanan }}"
                                            data-nomor="{{ $item->nomor_kamar }}" data-lantai="{{ $item->lantai }}"
                                            @selected(old('kamar_id', $kamar?->id) == $item->id)>
                                            Kamar {{ $item->nomor_kamar }} ({{ $item->lantai }}) —
                                            Rp{{ number_format((int) $item->harga_bulanan, 0, ',', '.') }}/bln
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-grid-2">
                            <div class="field">
                                <label for="tanggal_mulai">Tanggal mulai sewa</label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                                    value="{{ old('tanggal_mulai', $defaultTanggal) }}" required>
                            </div>

                            <div class="field">
                                <label for="durasi_bulan">Durasi sewa</label>
                                <select id="durasi_bulan" name="durasi_bulan">
                                    @for ($bulan = 1; $bulan <= 12; $bulan++)
                                        <option value="{{ $bulan }}" @selected((int) old('durasi_bulan', $defaultDurasi) === $bulan)>
                                            {{ $bulan }} bulan
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </section>

                    <section class="card">
                        <h2 class="card-title">Data penyewa</h2>

                        <div class="form-grid-2">
                            <div class="field">
                                <label for="nama_lengkap">Nama lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Naya Putri"
                                    value="{{ old('nama_lengkap', $user?->name ?? 'Naya Putri') }}" required>
                            </div>

                            <div class="field">
                                <label for="nomor_whatsapp">Nomor WhatsApp</label>
                                <input type="text" id="nomor_whatsapp" name="nomor_whatsapp"
                                    placeholder="0812 3456 7890" value="{{ old('nomor_whatsapp', '0812 3456 7890') }}"
                                    required>
                            </div>
                        </div>

                        <div class="field">
                            <label for="email">Alamat email</label>
                            <input type="email" id="email" name="email" placeholder="naya.putri@email.com"
                                value="{{ old('email', $user?->email ?? 'naya.putri@email.com') }}" required>
                        </div>
                    </section>

                    <div class="info-banner">
                        <span>ⓘ</span>
                        <div>
                            <strong>Periksa data sebelum melanjutkan</strong>
                            Konfirmasi pembayaran akan dikirim ke alamat email yang tertera.
                        </div>
                    </div>
                </div>

                <aside>
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-heading">
                                <span>Ringkasan pesanan</span>
                                <span style="color:var(--ink-muted); font-size:12px;">🧾</span>
                            </div>

                            <div class="room-preview">
                                <img src="{{ asset('images/kamar-101.jpg') }}"
                                    alt="Kamar {{ $kamar?->nomor_kamar ?? 'A-101' }}" class="room-thumb"
                                    onerror="this.src='https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=400&q=80'">
                                <div>
                                    <div class="room-name" id="summaryRoomName">
                                        Kost Ruang Sore {{ $kamar ? '— Kamar ' . $kamar->nomor_kamar : '' }}
                                    </div>
                                    <div class="room-meta" id="summaryRoomMeta">
                                        {{ $kamar?->lantai ?? 'Lantai 1' }} · Kamar Standar · Kost Campur
                                    </div>
                                </div>
                            </div>

                            <div class="summary-rows">
                                <div class="summary-row">
                                    <span>Tanggal masuk</span>
                                    <span
                                        id="summaryTanggal">{{ \Carbon\Carbon::parse($defaultTanggal)->translatedFormat('j F Y') }}</span>
                                </div>
                                <div class="summary-row">
                                    <span>Durasi sewa</span>
                                    <span id="summaryDurasi">1 bulan</span>
                                </div>
                            </div>
                        </div>

                        <div class="summary-dark">
                            <div class="summary-dark-label">Rincian biaya</div>

                            <div class="summary-dark-row">
                                <span id="summarySewaLabel">Sewa kamar × 1 bulan</span>
                                <span
                                    id="summarySewaValue">Rp{{ number_format((int) $hargaBulanan, 0, ',', '.') }}</span>
                            </div>

                            <div class="summary-dark-row">
                                <span>Biaya layanan</span>
                                <span
                                    id="summaryFeeValue">Rp{{ number_format((int) $biayaLayanan, 0, ',', '.') }}</span>
                            </div>

                            <div class="summary-total-wrap">
                                <span class="summary-total-label">Total bayar</span>
                                <span class="summary-total-value" id="summaryTotalValue">
                                    Rp{{ number_format((int) $hargaBulanan + (int) $biayaLayanan, 0, ',', '.') }}
                                </span>
                            </div>

                            <button type="submit" class="btn-submit">
                                <span>Lanjut ke pembayaran</span>
                                <span>→</span>
                            </button>
                        </div>
                    </div>

                    <p class="security-note">🔒 Data pembayaranmu terlindungi</p>
                </aside>
            </div>
        </form>
    </main>

    <footer class="footer">
        <span>SEKOS / Sewa Kost</span>
        <span>Pusat bantuan</span>
    </footer>

    <script>
        (function() {
            const kamarSelect = document.getElementById('kamar_id');
            const tanggalInput = document.getElementById('tanggal_mulai');
            const durasiSelect = document.getElementById('durasi_bulan');

            const biayaLayanan = {{ (int) $biayaLayanan }};
            let hargaBulanan = {{ (int) $hargaBulanan }};

            const elRoomName = document.getElementById('summaryRoomName');
            const elRoomMeta = document.getElementById('summaryRoomMeta');
            const elTanggal = document.getElementById('summaryTanggal');
            const elDurasi = document.getElementById('summaryDurasi');
            const elSewaLabel = document.getElementById('summarySewaLabel');
            const elSewaValue = document.getElementById('summarySewaValue');
            const elTotalValue = document.getElementById('summaryTotalValue');

            const formatRupiah = (angka) =>
                'Rp' + Number(angka).toLocaleString('id-ID');

            const formatTanggalIndo = (isoDate) => {
                if (!isoDate) return '-';
                const [y, m, d] = isoDate.split('-').map(Number);
                const dateObj = new Date(y, (m || 1) - 1, d || 1);
                return dateObj.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                });
            };

            const updateSummary = () => {
                if (kamarSelect) {
                    const opt = kamarSelect.options[kamarSelect.selectedIndex];
                    if (opt) {
                        hargaBulanan = Number(opt.dataset.harga || hargaBulanan);
                        const nomor = opt.dataset.nomor || '';
                        const lantai = opt.dataset.lantai || '';
                        if (elRoomName) elRoomName.textContent = `Kost Ruang Sore — Kamar ${nomor}`;
                        if (elRoomMeta) elRoomMeta.textContent = `${lantai} · Kamar Standar · Kost Campur`;
                    }
                }

                const durasi = Number(durasiSelect?.value || 1);
                const subtotal = hargaBulanan * durasi;
                const total = subtotal + biayaLayanan;

                if (elTanggal) elTanggal.textContent = formatTanggalIndo(tanggalInput?.value);
                if (elDurasi) elDurasi.textContent = `${durasi} bulan`;
                if (elSewaLabel) elSewaLabel.textContent = `Sewa kamar × ${durasi} bulan`;
                if (elSewaValue) elSewaValue.textContent = formatRupiah(subtotal);
                if (elTotalValue) elTotalValue.textContent = formatRupiah(total);
            };

            kamarSelect?.addEventListener('change', updateSummary);
            tanggalInput?.addEventListener('change', updateSummary);
            durasiSelect?.addEventListener('change', updateSummary);

            updateSummary();
        })();
    </script>
</body>

</html>
