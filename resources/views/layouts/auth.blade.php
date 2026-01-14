<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login')</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
        body { background: #fafafa; }
        .auth-wrap { min-height: 100vh; }
        .ig-logo {
            font-family: "Segoe Script", "Brush Script MT", cursive;
            font-size: 44px;
            line-height: 1;
            text-align: center;
            margin: 8px 0 22px;
        }
        .auth-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 28px 34px;
        }
        .auth-subcard {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 18px 34px;
        }
        .auth-input {
            background: #fafafa;
            border-color: #dbdbdb;
            font-size: 14px;
            padding: 10px 12px;
        }
        .auth-btn {
            font-weight: 600;
            padding: 10px 12px;
        }
        .mock-phone {
            width: 420px;
            max-width: 100%;
            height: 560px;
            border-radius: 28px;
            background:
                radial-gradient(120px 120px at 30% 25%, rgba(255,0,128,.18), transparent 60%),
                radial-gradient(160px 160px at 70% 65%, rgba(0,160,255,.18), transparent 60%),
                linear-gradient(135deg, #ffffff, #f3f4f6);
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
            position: relative;
            overflow: hidden;
        }
        .mock-phone:before {
            content: "";
            position: absolute;
            inset: 18px;
            border-radius: 18px;
            border: 8px solid #111;
            opacity: .08;
        }
        .mock-shot {
            position: absolute;
            width: 210px;
            height: 280px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 12px 24px rgba(0,0,0,.14);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,.06);
        }
        .mock-shot.one { left: 30px; top: 85px; transform: rotate(-8deg); }
        .mock-shot.two { right: 28px; top: 145px; transform: rotate(10deg); }
        .mock-shot .bar { height: 52px; background: #fff; border-bottom: 1px solid #eee; }
        .mock-shot .img { height: calc(100% - 52px); background: linear-gradient(135deg,#f97316,#ec4899,#8b5cf6); opacity: .55; }
        @media (max-width: 991.98px) {
            .mock-phone { display: none; }
        }
    </style>
</head>
<body>
    <div class="container auth-wrap d-flex align-items-center justify-content-center py-5">
        @yield('content')
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

