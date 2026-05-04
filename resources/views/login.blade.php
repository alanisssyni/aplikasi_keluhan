<!DOCTYPE html>
<html dir="ltr" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Keluhan BPJS</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">
    <link href="{{ asset('assets/dist/css/style.min.css') }}" rel="stylesheet">

    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        body {
            background: linear-gradient(135deg, #0d6efd, #20c997);
            font-family: 'Segoe UI', sans-serif;
            position: relative;
        }

        body::before,
        body::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.10);
            z-index: 0;
            pointer-events: none;
        }

        body::before {
            width: 220px;
            height: 220px;
            top: -70px;
            left: -70px;
        }

        body::after {
            width: 260px;
            height: 260px;
            bottom: -80px;
            right: -80px;
        }

        .main-wrapper {
            width: 100%;
            height: 100vh;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .login-wrapper {
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
        }

        .login-container {
            width: 100%;
            max-width: 980px;
            min-height: 560px;
            max-height: calc(100vh - 32px);
            display: flex;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.18);
            background: #fff;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(160deg, #0b5ed7, #16a085);
            color: white;
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(255,255,255,0.18), transparent 35%);
        }

        .login-left-content {
            position: relative;
            z-index: 2;
        }

        .login-left h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 14px;
            color: #fff;
        }

        .login-left p {
            font-size: 15px;
            line-height: 1.8;
            color: rgba(255,255,255,0.92);
            margin-bottom: 22px;
        }

        .feature-box {
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 13px 15px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .login-right {
            flex: 1;
            background: #fff;
            padding: 30px 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .auth-box {
            width: 100%;
            max-width: 390px;
            position: relative;
        }

        .auth-box::before {
            content: "";
            display: block;
            width: 70px;
            height: 5px;
            background: linear-gradient(90deg, #0d6efd, #20c997);
            border-radius: 10px;
            margin: 0 auto 18px;
        }

        .logo {
            text-align: center;
            margin-bottom: 8px;
        }

        .logo img {
            width: 150px;
            max-width: 100%;
            margin-bottom: 12px;
            filter: drop-shadow(0 6px 12px rgba(0,0,0,0.2));
        }

        .logo h3 {
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
            font-size: 18px;
        }

        .logo p {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 18px;
        }

        .form-title {
            font-size: 20px;
            font-weight: 700;
            color: #212529;
            margin-bottom: 5px;
            text-align: center;
        }

        .form-subtitle {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 20px;
            text-align: center;
        }

        .input-group {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #dee2e6;
            margin-bottom: 16px;
            background: #fff;
            transition: all 0.3s ease;
        }

        .input-group:focus-within {
            border-color: #20c997;
            box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.15);
        }

        .input-group-text {
            background: #f8f9fa;
            border: none;
            color: #6c757d;
            min-width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-group-append .input-group-text {
            border-left: 1px solid #dee2e6;
            cursor: pointer;
        }

        input.form-control {
            height: 48px;
            border: none;
            box-shadow: none !important;
            font-size: 14px;
        }

        input.form-control:focus {
            background: #fff;
        }

        .btn-info {
            background: linear-gradient(90deg, #0d6efd, #20c997);
            border: none;
            border-radius: 10px;
            transition: 0.3s;
            font-weight: 600;
            height: 48px;
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.22);
        }

        .btn-info:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }

        .custom-control-label {
            color: #495057;
            font-size: 14px;
        }

        .small-footer {
            margin-top: 18px;
            font-size: 12px;
            color: #999;
            text-align: center;
        }

        .show-pass {
            user-select: none;
            font-size: 18px;
        }

        @media (max-width: 991px) {
            .login-wrapper {
                padding: 12px;
            }

            .login-container {
                flex-direction: column;
                max-width: 460px;
                min-height: auto;
                max-height: calc(100vh - 24px);
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 28px 22px;
            }

            .logo img {
                width: 135px;
            }
        }
    </style>
</head>

<body>
<div class="main-wrapper">
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div class="login-wrapper">
        <div class="login-container">

            <div class="login-left">
                <div class="login-left-content">
                    <h2>Selamat Datang</h2>
                    <p>
                        Aplikasi ini digunakan untuk membantu proses pengelolaan
                        data keluhan peserta BPJS Kesehatan secara lebih terstruktur,
                        cepat, dan efisien.
                    </p>

                    <div class="feature-box">Pendataan peserta lebih rapi dan terorganisir</div>
                    <div class="feature-box">Pengelolaan data keluhan lebih mudah</div>
                    <div class="feature-box">Mendukung pelayanan yang lebih efektif</div>
                </div>
            </div>

            <div class="login-right">
                <div class="auth-box">

                    <div class="logo">
                        <img src="{{ asset('assets/images/bpjs.png') }}" alt="Logo BPJS">

                        <p>Sistem Pengelolaan Keluhan Peserta</p>
                    </div>

                    <div class="form-title">Masuk ke Sistem Keluhan</div>
                    <div class="form-subtitle">Silakan login menggunakan akun admin Anda</div>

                    <form action="{{ route('actionLogin') }}" method="POST">
                        @csrf

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="ti-user"></i></span>
                            </div>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" required>
                        </div>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="ti-lock"></i></span>
                            </div>
                            <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                            <div class="input-group-append">
                                <span class="input-group-text show-pass" onclick="togglePassword()">👁</span>
                            </div>
                        </div>

                        <div class="form-group text-left mb-4">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="customCheck1">
                                <label class="custom-control-label" for="customCheck1">Remember me</label>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <button class="btn btn-block btn-lg btn-info" type="submit">Log In</button>
                        </div>

                        <div class="small-footer">
                            © {{ date('Y') }} BPJS Kesehatan - Sistem Keluhan Peserta
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/popper.js/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>

<script>
    $(".preloader").fadeOut();

    function togglePassword() {
        var x = document.getElementById("password");
        x.type = (x.type === "password") ? "text" : "password";
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if (session('success'))
Swal.fire({
    icon: "success",
    title: "Berhasil",
    text: "{{ session('success') }}"
});
@elseif (session('error'))
Swal.fire({
    icon: "error",
    title: "Gagal",
    text: "{{ session('error') }}"
});
@endif
</script>

</body>
</html>