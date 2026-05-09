<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Nyemil Saji') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='18' fill='%238E280C'/%3E%3Ctext x='50' y='68' font-size='55' text-anchor='middle' fill='%23FEF1A5' font-family='sans-serif'%3ENS%3C/text%3E%3C/svg%3E">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --parmesan: #FEF1A5;
            --lime: #A69B02;
            --olive: #746803;
            --olive-dark: #4A4302;
            --salmon: #B64926;
            --maranara: #8E280C;
            --maranara-dark: #6E1E09;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #1a0a04;
            display: flex;
            align-items: stretch;
        }

        .auth-left {
            flex: 1;
            display: none;
            background: linear-gradient(135deg, #1a0a04 0%, #3a1508 50%, #6E1E09 100%);
            position: relative;
            overflow: hidden;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 48px;
        }

        @media (min-width: 1024px) {
            .auth-left { display: flex; }
        }

        .auth-left::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(254,241,165,0.06) 0%, transparent 70%);
            top: -100px; right: -100px;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(182,73,38,0.15) 0%, transparent 70%);
            bottom: -50px; left: -50px;
        }

        .auth-brand {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .auth-brand .logo-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, var(--maranara), #b8341a);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
            color: var(--parmesan);
            box-shadow: 0 8px 24px rgba(142,40,12,0.5);
        }

        .auth-brand h1 {
            font-size: 36px;
            font-weight: 800;
            color: var(--parmesan);
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .auth-brand p {
            font-size: 14px;
            color: #a0816a;
            max-width: 300px;
            line-height: 1.6;
        }

        .auth-features {
            margin-top: 48px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
            max-width: 320px;
            position: relative;
            z-index: 1;
        }

        .auth-feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(254,241,165,0.1);
            border-radius: 12px;
            padding: 14px 18px;
        }

        .auth-feature-item .icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(142,40,12,0.3);
            display: flex; align-items: center; justify-content: center;
            color: var(--parmesan);
            font-size: 15px;
            flex-shrink: 0;
        }

        .auth-feature-item .text strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #e8d5c4;
        }

        .auth-feature-item .text span {
            font-size: 11.5px;
            color: #a0816a;
        }

        /* Right panel */
        .auth-right {
            width: 100%;
            max-width: 460px;
            background: #fdf8f2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
        }

        @media (min-width: 1024px) {
            .auth-right { min-height: 100vh; }
        }

        .auth-form-box {
            width: 100%;
        }

        .auth-form-box .form-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--maranara-dark);
            margin-bottom: 6px;
        }

        .auth-form-box .form-subtitle {
            font-size: 13.5px;
            color: #9a7060;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--olive-dark);
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1.5px solid #e8d0c0;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            background: white;
            color: var(--olive-dark);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            border-color: var(--maranara);
            box-shadow: 0 0 0 3px rgba(142,40,12,0.12);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%23746803' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--maranara);
            color: var(--parmesan);
            border: none;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: var(--maranara-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(142,40,12,0.35);
        }

        .auth-link {
            color: var(--maranara);
            font-weight: 600;
            text-decoration: none;
            font-size: 13.5px;
        }

        .auth-link:hover { text-decoration: underline; }

        .auth-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
            font-size: 12px;
            color: #b09080;
        }

        .auth-divider::before, .auth-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #e8d0c0;
        }

        .auth-divider::before { left: 0; }
        .auth-divider::after  { right: 0; }

        .alert-success {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.2);
            color: #15803d;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <!-- Left Branding -->
    <div class="auth-left">
        <div class="auth-brand">
            <div class="logo-icon"><i class="fas fa-utensils"></i></div>
            <h1>Nyemil Saji</h1>
            <p>Platform manajemen restoran digital yang terintegrasi dan efisien</p>
        </div>

        <div class="auth-features">
            <div class="auth-feature-item">
                <div class="icon"><i class="fas fa-fire-burner"></i></div>
                <div class="text">
                    <strong>Kitchen Display System</strong>
                    <span>Monitor pesanan dapur real-time</span>
                </div>
            </div>
            <div class="auth-feature-item">
                <div class="icon"><i class="fas fa-chair"></i></div>
                <div class="text">
                    <strong>Manajemen Meja & Antrian</strong>
                    <span>Pantau status meja secara langsung</span>
                </div>
            </div>
            <div class="auth-feature-item">
                <div class="icon"><i class="fas fa-chart-bar"></i></div>
                <div class="text">
                    <strong>Laporan & Statistik</strong>
                    <span>Analisis performa restoran Anda</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Form -->
    <div class="auth-right">
        {{ $slot }}
    </div>
</body>
</html>
