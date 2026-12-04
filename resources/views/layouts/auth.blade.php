<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('judul', 'Solutan: Sahabat Petani Indonesia')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            background: #f5f1e8;
            color: #16241b;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            min-height: 100svh;
            display: flex;
            flex-direction: column;
        }
        .font-display { font-family: 'Fraunces', Georgia, serif; }
        .shell {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            padding: 20px 18px 36px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card {
            background: #fcfbf7;
            border: 1px solid #d6cebc;
            border-radius: 22px;
            padding: 24px 20px;
            box-shadow: 0 12px 32px rgba(19, 52, 34, 0.08);
        }
        .input-solutan {
            width: 100%;
            min-height: 48px;
            padding: 11px 14px;
            font-size: 16px;
            border: 1.5px solid #d6cebc;
            border-radius: 12px;
            background: #f5f1e8;
            color: #16241b;
            box-sizing: border-box;
        }
        .input-solutan:focus {
            outline: 3px solid #d69d2a;
            border-color: #133422;
        }
        .btn-utama {
            width: 100%;
            min-height: 50px;
            border: 0;
            border-radius: 14px;
            background: #133422;
            color: #fcfbf7;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-utama:hover { background: #1c4a31; }
        .btn-sekunder {
            width: 100%;
            min-height: 46px;
            border: 1.5px solid #d6cebc;
            border-radius: 14px;
            background: transparent;
            color: #16241b;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .alert-sukses {
            background: #dff3e6;
            color: #124d29;
            border: 1px solid #9fd4b2;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .alert-error {
            background: #fbe4df;
            color: #8f2213;
            border: 1px solid #eab3a8;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <main class="shell">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
            <div style="width:44px;height:44px;border-radius:12px;background:#133422;display:grid;place-items:center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#cdecd6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19C5 10 10 5 20 4c0 10-5 15-13 14M5 19l8-8"/></svg>
            </div>
            <div>
                <div class="font-display" style="font-size:1.4rem;font-weight:800;line-height:1.05;">Solutan</div>
                <div style="font-size:0.8rem;font-weight:700;color:#b84a24;">Sahabat Petani Indonesia</div>
            </div>
        </div>

        @if (session('sukses'))
            <div class="alert-sukses">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        @yield('konten')
    </main>
</body>
</html>