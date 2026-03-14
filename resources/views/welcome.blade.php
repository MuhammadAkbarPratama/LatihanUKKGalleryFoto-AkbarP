<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AsriGaleri - Selamat Datang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --deep-forest: #1a5e5a;
            --sage: #48a9a6;
            --sky: #e3f2fd;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden; /* Mencegah scroll di landing page */
            background: linear-gradient(135deg, #f0f7f4 0%, #e3f2fd 100%);
        }

        /* --- ANIMASI BACKGROUND PARTIKEL --- */
        .background-wrap {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
        }

        .bubble {
            position: absolute;
            background: var(--sage);
            border-radius: 50%;
            opacity: 0.2;
            animation: move 25s infinite linear;
        }

        @keyframes move {
            from { transform: translateY(100vh) scale(0); opacity: 0; }
            to { transform: translateY(-10vh) scale(1.5); opacity: 0.3; }
        }

        /* --- CONTENT STYLING --- */
        .hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            padding: 3rem;
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            max-width: 700px;
        }

        .brand-logo {
            font-size: 5rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        h1 {
            color: var(--deep-forest);
            font-weight: 700;
            font-size: 3.5rem;
            letter-spacing: -2px;
        }

        p {
            color: #555;
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .btn-custom {
            padding: 15px 40px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.4s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-explore {
            background-color: var(--deep-forest);
            color: white;
            border: none;
        }

        .btn-explore:hover {
            background-color: var(--sage);
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(26, 94, 90, 0.3);
            color: white;
        }

        .floating-leaf {
            position: absolute;
            font-size: 2rem;
            opacity: 0.5;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(20deg); }
        }
    </style>
</head>
<body>

    <div class="background-wrap" id="particles">
        </div>

    <div class="floating-leaf animate__animated animate__fadeIn" style="top: 15%; left: 10%;">🍃</div>
    <div class="floating-leaf animate__animated animate__fadeIn" style="top: 70%; left: 85%; animation-delay: 1s;">🌿</div>
    <div class="floating-leaf animate__animated animate__fadeIn" style="top: 20%; left: 80%; animation-delay: 2s;">💧</div>

    <section class="hero-section container">
        <div class="hero-card animate__animated animate__zoomIn">
            <div class="brand-logo animate__animated animate__bounceInDown">🌲</div>
            <h1 class="animate__animated animate__fadeInUp">Asri<span style="color: var(--sage);">Galeri</span></h1>
            <p class="animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                Abadikan setiap hembusan napas alam dan simpan keindahannya dalam lensa kejujuran.
            </p>
            
            <div class="d-flex justify-content-center gap-3 animate__animated animate__fadeInUp" style="animation-delay: 0.8s;">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/fotos') }}" class="btn btn-custom btn-explore shadow">Masuk Galeri</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-custom btn-explore shadow">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-dark btn-custom border-2">Bergabung</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </section>

    <script>
        // Script sederhana untuk membuat partikel melayang secara acak
        const container = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const bubble = document.createElement('div');
            bubble.classList.add('bubble');
            
            const size = Math.random() * 60 + 10 + 'px';
            bubble.style.width = size;
            bubble.style.height = size;
            
            bubble.style.left = Math.random() * 100 + 'vw';
            bubble.style.animationDuration = Math.random() * 10 + 15 + 's';
            bubble.style.animationDelay = Math.random() * 5 + 's';
            
            container.appendChild(bubble);
        }
    </script>
</body>
</html>