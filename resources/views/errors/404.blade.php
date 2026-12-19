<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #e03200;
            color: #ffffff;
            font-family: system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 24px;
            text-align: center;
        }

        .stage {
            position: relative;
            width: 100%;
            max-width: 1400px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .bg-text {
            font-family: "Impact", "Arial Narrow", "Oswald", sans-serif;
            font-size: clamp(64px, 16.5vw, 250px);
            font-weight: 900;
            line-height: 0.9;
            letter-spacing: -0.04em;
            color: #050505;
            white-space: nowrap;
            user-select: none;
            width: 100%;
            text-align: center;
        }

        .mascot {
            position: absolute;
            width: clamp(190px, 28vw, 390px);
            height: auto;
            transform: translateY(10%);
            pointer-events: none;
        }

        .subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 18px;
            max-width: 460px;
            line-height: 1.5;
            position: relative;
            z-index: 2;
        }

        .btn-home {
            display: inline-block;
            background-color: #050505;
            color: #ffffff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 999px;
            position: relative;
            z-index: 2;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        @media (max-width: 640px) {
            .bg-text {
                white-space: normal;
                line-height: 0.95;
            }
        }
    </style>
</head>

<body>
    @php
        $currentUrl = url()->current();
        $previousUrl = url()->previous();

        $isSafePrevious =
            $previousUrl &&
            $previousUrl !== $currentUrl &&
            !str_contains($previousUrl, '/pemesanan') &&
            !str_contains($previousUrl, '/pembayaran');

        $backUrl = $isSafePrevious ? $previousUrl : (auth()->check() ? route('dashboard') : url('/'));
    @endphp

    <main class="stage" aria-label="Halaman tidak ditemukan">
        <h1 class="bg-text">PAGE NOT FOUND</h1>

        <svg class="mascot" viewBox="0 0 360 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M126 135 C95 135, 92 200, 118 214 C140 226, 76 232, 82 252 C88 272, 165 256, 206 272"
                stroke="#050505" stroke-width="10" stroke-linecap="round" />
            <path d="M126 135 C95 135, 92 200, 118 214 C140 226, 76 232, 82 252 C88 272, 165 256, 206 272"
                stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" />

            <g transform="translate(198,255) rotate(12)">
                <rect x="0" y="6" width="26" height="22" rx="4" fill="#FFFFFF" stroke="#050505"
                    stroke-width="5" />
                <line x1="26" y1="12" x2="40" y2="12" stroke="#050505" stroke-width="6"
                    stroke-linecap="round" />
                <line x1="26" y1="22" x2="40" y2="22" stroke="#050505" stroke-width="6"
                    stroke-linecap="round" />
            </g>

            <path d="M158 175 V224 H136 C126 224 124 238 134 238 H172 V175" fill="#FFFFFF" stroke="#050505"
                stroke-width="6" stroke-linejoin="round" />
            <path d="M196 175 V224 H218 C228 224 230 238 220 238 H182 V175" fill="#FFFFFF" stroke="#050505"
                stroke-width="6" stroke-linejoin="round" />

            <path d="M138 158 C118 164, 114 188, 126 198" stroke="#050505" stroke-width="14" stroke-linecap="round" />
            <path d="M138 158 C118 164, 114 188, 126 198" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round" />
            <g transform="translate(106,184) rotate(-18)">
                <path d="M12 10 L58 10 A12 12 0 1 1 58 26 L12 26 A12 12 0 1 1 12 10 Z" fill="#FFFFFF" stroke="#050505"
                    stroke-width="5" />
                <rect x="-4" y="13" width="14" height="10" rx="2" fill="#e03200" />
                <rect x="60" y="13" width="14" height="10" rx="2" fill="#e03200" />
            </g>

            <path d="M214 156 C234 164, 244 176, 256 170" stroke="#050505" stroke-width="14" stroke-linecap="round" />
            <path d="M214 156 C234 164, 244 176, 256 170" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round" />

            <polygon points="122,74 152,62 246,72 246,162 218,176 122,168" fill="#FFFFFF" stroke="#050505"
                stroke-width="6" stroke-linejoin="round" />
            <rect x="148" y="68" width="98" height="96" rx="8" fill="#FFFFFF" stroke="#050505"
                stroke-width="6" />

            <rect x="160" y="80" width="74" height="62" rx="6" fill="#050505" />

            <path d="M174 96 L188 101" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" />
            <path d="M220 96 L206 101" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" />
            <line x1="184" y1="100" x2="184" y2="112" stroke="#FFFFFF" stroke-width="5"
                stroke-linecap="round" />
            <line x1="210" y1="100" x2="210" y2="112" stroke="#FFFFFF" stroke-width="5"
                stroke-linecap="round" />
            <path d="M182 128 Q197 115 212 128" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"
                fill="none" />

            <line x1="164" y1="154" x2="206" y2="154" stroke="#050505" stroke-width="4"
                stroke-linecap="round" />
            <circle cx="228" cy="154" r="3.5" fill="#050505" />
        </svg>
    </main>

    <p class="subtitle">
        {{ isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'Halaman yang kamu cari tidak ditemukan atau sudah dipindahkan.' }}
    </p>
    <a href="{{ $backUrl }}" class="btn-home">Kembali ke halaman sebelumnya</a>
</body>

</html>
