<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUXURY GALLERY</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --luxury-emerald: #0a2e2a;
            --accent-gold: #c5a059;
            --soft-cream: #f4f1ea;
            --deep-forest: #163020;
            --muted-text: #5a635f;
            --admin-dark: #0f1212;
        }
        body { 
            background-color: #ebe7de; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--luxury-emerald);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }

        .navbar {
            background: rgba(10, 46, 42, 0.98) !important;
            padding: 1.2rem 0;
            border-bottom: 2px solid var(--accent-gold);
        }

        .navbar-brand { 
            font-size: 1.5rem;
            color: var(--accent-gold) !important; 
            letter-spacing: 1px;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--accent-gold) !important;
        }

        .btn-primary {
            background-color: var(--accent-gold);
            border: 1px solid var(--accent-gold);
            color: var(--luxury-emerald);
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: all 0.4s ease;
        }

        .btn-primary:hover {
            background-color: transparent;
            color: var(--accent-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        }

        .main-content {
            flex: 1;
            padding-bottom: 50px;
        }

        .alert-custom {
            background-color: var(--luxury-emerald);
            color: var(--accent-gold);
            border-left: 5px solid var(--accent-gold);
            border-radius: 0;
        }

        footer {
            background-color: var(--luxury-emerald);
            color: var(--soft-cream);
            padding: 3rem 0;
            border-top: 1px solid rgba(197, 160, 89, 0.2);
        }

        .gold-line {
            width: 50px;
            height: 2px;
            background-color: var(--accent-gold);
            margin: 10px auto;
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--soft-cream); }
        ::-webkit-scrollbar-thumb { background: var(--luxury-emerald); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="/">
                LUXURY<span style="font-weight: 300; opacity: 0.8;">GALLERY</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fotos.index') }}">Koleksi</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('albums.index') }}">Album Saya</a>
                        </li>
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-bold" href="{{ route('admin.dashboard') }}">🛡️ Panel Kurator</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
    @guest
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
        </li>
        <li class="nav-item ms-lg-2">
            <a class="btn btn-primary px-4 shadow-sm" href="{{ route('register') }}">Daftar</a>
        </li>
    @else
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" style="color: var(--accent-gold) !important;">
                <span class="small opacity-75 fw-light" style="color: white;">Masuk sebagai:</span> 
                {{ Auth::user()->NamaLengkap }} 
                <span class="badge {{ Auth::user()->role == 'admin' ? 'bg-danger' : 'bg-success' }} ms-1" style="font-size: 0.6rem; vertical-align: middle;">
                    {{ strtoupper(Auth::user()->role) }}
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 bg-dark">
                <li>
                    <div class="dropdown-item-text small text-white-50 border-bottom border-secondary mb-2 pb-2">
                        ID: #{{ Auth::user()->UserID }}
                    </div>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger fw-bold d-flex justify-content-between align-items-center">
                            Keluar Sesi <span>🚪</span>
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    @endguest
</ul>
            </div>
        </div>
    </nav>

    <main class="container mt-5 main-content animate__animated animate__fadeIn">
        @if(session('success'))
            <div class="alert alert-custom shadow-lg mb-5 p-4">
                <div class="d-flex align-items-center">
                    <span class="me-3" style="font-size: 1.5rem;">✨</span>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container text-center">
            <h4 class="brand-font" style="color: var(--accent-gold);">LUXURY GALLERY</h4>
            <div class="gold-line"></div>
            <p class="opacity-50 small mt-3">Simpan Kenangan Anda</p>
            <small class="opacity-25">&copy; 2026 LUXURY GALLERY</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>