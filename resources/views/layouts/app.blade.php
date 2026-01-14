<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Galeri Foto')</title>
    
    <!-- Bootstrap CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    
    <style>
        body {
            background-color: #fafafa;
        }
        .card {
            border: 1px solid #e6e6e6;
            border-radius: 12px;
        }
        .photo-card img {
            width: 100%;
            object-fit: cover;
        }
        .avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-md {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }
        .nav-link.active {
            font-weight: 600;
        }

        /* Instagram-like shell */
        .ig-shell {
            min-height: 100vh;
        }
        .ig-sidebar {
            width: 260px;
            border-right: 1px solid #e6e6e6;
            background: #fff;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
        }
        .ig-brand {
            font-family: "Segoe Script", "Brush Script MT", cursive;
            font-size: 28px;
            line-height: 1;
            margin-bottom: 18px;
            padding-left: 8px;
        }
        .ig-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #111;
            text-decoration: none;
        }
        .ig-nav a:hover {
            background: #f5f5f5;
        }
        .ig-nav .active {
            font-weight: 700;
        }
        .ig-icon {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }
        .ig-main {
            padding: 24px 0;
        }
        .ig-center {
            max-width: 520px;
            margin: 0 auto;
        }
        .ig-right {
            width: 320px;
            padding: 24px 0;
        }
        @media (max-width: 991.98px) {
            .ig-sidebar { display: none; }
            .ig-right { display: none; }
            .ig-center { max-width: 100%; padding: 0 12px; }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @php($useIgShell = isset($igShell) && $igShell)

    @if(!$useIgShell)
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
            <div class="container">
                <a class="navbar-brand fw-bold" href="/gallery">InstaFoto</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-2">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('gallery') ? 'active' : '' }}" href="/gallery">Beranda</a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('gallery/create') ? 'active' : '' }}" href="/gallery/create">Unggah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('albums*') ? 'active' : '' }}" href="/albums">Album</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->Avatar ? asset(Auth::user()->Avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->NamaLengkap) }}" class="avatar-sm me-2" alt="avatar">
                                <span>{{ Auth::user()->Username }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.show', ['username' => Auth::user()->Username]) }}">Profil</a></li>
                                <li><a class="dropdown-item" href="/settings/profile">Edit Profil</a></li>
                                <li><a class="dropdown-item" href="/albums">Album Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/logout" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    @endif

    @if($useIgShell)
    <div class="ig-shell d-flex">
        <aside class="ig-sidebar">
            <div class="ig-brand">Instagram</div>
            <nav class="ig-nav d-flex flex-column gap-1">
                <a class="{{ request()->is('gallery') ? 'active' : '' }}" href="/gallery"><span class="ig-icon">🏠</span> <span>Beranda</span></a>
                <a href="#"><span class="ig-icon">🔍</span> <span>Cari</span></a>
                <a href="#"><span class="ig-icon">🧭</span> <span>Jelajahi</span></a>
                <a href="#"><span class="ig-icon">🎬</span> <span>Reels</span></a>
                <a href="#"><span class="ig-icon">✉️</span> <span>Pesan</span></a>
                <a href="#"><span class="ig-icon">♡</span> <span>Notifikasi</span></a>
                @auth
                <a class="{{ request()->is('gallery/create') ? 'active' : '' }}" href="/gallery/create"><span class="ig-icon">＋</span> <span>Buat</span></a>
                <a class="{{ request()->is('u/*') ? 'active' : '' }}" href="{{ route('profile.show', ['username' => Auth::user()->Username]) }}">
                    <span class="ig-icon">👤</span> <span>Profil</span>
                </a>
                @else
                <a href="/login"><span class="ig-icon">🔐</span> <span>Login</span></a>
                @endauth
            </nav>
            <div class="mt-auto pt-3 px-2">
                <div class="dropdown">
                    <button class="btn btn-light w-100 text-start" data-bs-toggle="dropdown">
                        <span class="ig-icon">≡</span> Lainnya
                    </button>
                    <ul class="dropdown-menu w-100">
                        @auth
                        <li><a class="dropdown-item" href="/settings/profile">Pengaturan</a></li>
                        <li><a class="dropdown-item" href="{{ route('profile.show', ['username' => Auth::user()->Username]) }}">Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                        @else
                        <li><a class="dropdown-item" href="/login">Login</a></li>
                        <li><a class="dropdown-item" href="/register">Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </aside>

        <main class="flex-grow-1">
            <div class="container-fluid ig-main">
                <div class="row justify-content-center gx-5">
                    <div class="col-lg-6">
                        <div class="ig-center">
                            @includeWhen(session('success') || session('error') || $errors->any(), 'partials.flash')
                            @yield('ig_content')
                        </div>
                    </div>
                    <div class="col-lg-4 d-none d-lg-block">
                        <div class="ig-right">
                            @yield('ig_right')
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    @else
    <div class="container mt-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
