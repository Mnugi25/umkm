<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UMKM Retail</title>
    <!-- Plugins and fonts -->
    <link rel="stylesheet" href="{{ asset('template/vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/vertical-layout-light/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #000000;
            margin: 0;
            min-height: 100vh;
            display: flex;
        }

        /* Split Layout Containers */
        .split-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Left Side: Branding / Info */
        .brand-panel {
            flex: 1.2;
            background: linear-gradient(135deg, #050505 0%, #0d0d0d 100%);
            border-right: 1px solid #111111;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Ambient glow on left side for premium aesthetic */
        .brand-panel::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(31, 59, 179, 0.08) 0%, rgba(0,0,0,0) 70%);
            top: -50px;
            left: -50px;
            z-index: 0;
            pointer-events: none;
        }

        .brand-header {
            z-index: 10;
        }

        .brand-logo {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .brand-logo span {
            color: #38bdf8;
        }

        .brand-content {
            z-index: 10;
            max-width: 480px;
            margin: auto 0;
        }

        .brand-title {
            color: #ffffff;
            font-size: 38px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        .brand-subtitle {
            color: #888888;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            color: #e5e7eb;
            font-size: 15px;
            font-weight: 500;
        }

        .feature-icon-wrapper {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: #111111;
            border: 1px solid #222222;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .feature-icon-wrapper i {
            color: #38bdf8;
            font-size: 16px;
        }

        .brand-footer {
            z-index: 10;
            color: #555555;
            font-size: 13px;
        }

        /* Right Side: Login Form with Floating Card */
        .form-panel {
            flex: 1;
            background-color: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
        }

        /* Grid pattern on the login form side */
        .form-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.01) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.01) 1px, transparent 1px);
            background-size: 30px 30px;
            z-index: 0;
            pointer-events: none;
        }

        /* Premium Floating Glass Card Container */
        .login-card {
            z-index: 10;
            width: 100%;
            max-width: 400px;
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        /* Small Logo on top of form for mobile layout */
        .mobile-logo {
            display: none;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .mobile-logo span {
            color: #38bdf8;
        }

        .form-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 24px;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .form-subtitle {
            color: #64748b;
            font-size: 13.5px;
        }

        /* Clean Minimalist Inputs */
        .form-group-minimal {
            margin-bottom: 22px;
        }

        .form-group-minimal label {
            color: #94a3b8;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: block;
        }

        .form-group-minimal .form-control {
            background-color: #121212 !important;
            border: 1px solid #222222 !important;
            border-radius: 8px !important;
            padding: 12px 14px !important;
            color: #ffffff !important;
            font-size: 14px !important;
            height: auto !important;
            transition: all 0.25s ease !important;
        }

        .form-group-minimal .form-control:focus {
            border-color: #38bdf8 !important;
            background-color: #161616 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15) !important;
        }

        .btn-login {
            background-color: #1F3BB3 !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 13px !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            width: 100%;
            cursor: pointer;
            transition: all 0.25s ease !important;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(31, 59, 179, 0.3) !important;
        }

        .btn-login:hover {
            background-color: #1a329e !important;
            box-shadow: 0 6px 20px rgba(31, 59, 179, 0.45) !important;
            transform: translateY(-0.5px);
        }

        .alert-error {
            background-color: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .alert-error i {
            color: #ef4444;
            font-size: 16px;
            margin-right: 10px;
        }

        /* Responsive Settings */
        @media (max-width: 991px) {
            .brand-panel {
                display: none;
            }
            .form-panel {
                width: 100%;
                padding: 20px;
            }
            .mobile-logo {
                display: block;
            }
            .login-card {
                padding: 30px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="split-container">
        <!-- Left Column: Branding -->
        <div class="brand-panel">
            <div class="brand-header">
                <div class="brand-logo">UMKM <span>Retail</span></div>
            </div>
            
            <div class="brand-content">
                <h1 class="brand-title">Kelola Minimarket Lebih Mudah & Akurat</h1>
                <p class="brand-subtitle">Sistem manajemen retail modern untuk memantau performa penjualan harian, stok gudang, dan aktivitas transaksi kasir secara real-time.</p>
                
                <ul class="feature-list">
                    <li class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="ti-wallet"></i>
                        </div>
                        <span>Pendapatan Terpantau Real-time</span>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="ti-package"></i>
                        </div>
                        <span>Manajemen Stok Gudang Otomatis</span>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="ti-receipt"></i>
                        </div>
                        <span>Laporan Penjualan & Transaksi Akurat</span>
                    </li>
                </ul>
            </div>

            <div class="brand-footer">
                &copy; 2026 UMKM Retail App. Hak Cipta Dilindungi.
            </div>
        </div>

        <!-- Right Column: Login Form -->
        <div class="form-panel">
            <div class="login-card">
                <div class="form-header">
                    <div class="mobile-logo">UMKM <span>Retail</span></div>
                    <h2 class="form-title">Masuk Akun</h2>
                    <p class="form-subtitle">Silakan masukkan email dan kata sandi Anda.</p>
                </div>

                @if ($errors->any())
                    <div class="alert-error">
                        <i class="mdi mdi-alert-circle-outline"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group-minimal">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="email" autofocus>
                    </div>

                    <div class="form-group-minimal">
                        <label for="password">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan sandi" required autocomplete="current-password">
                    </div>

                    <button type="submit" class="btn btn-login">Masuk Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>