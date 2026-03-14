<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUXURY GALLERY</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --luxury-emerald: #0a2e2a;
            --accent-gold: #c5a059;
            --deep-forest: #051917;
            --soft-cream: #ebe7de;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden;
            background-color: var(--luxury-emerald);
        }

        .background-overlay {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            background: radial-gradient(circle at center, #0e3d39 0%, #051917 100%);
        }

        .gold-dust {
            position: absolute;
            background: var(--accent-gold);
            border-radius: 50%;
            opacity: 0.3;
            filter: blur(1px);
            animation: float-up infinite linear;
        }

        @keyframes float-up {
            from { transform: translateY(100vh) scale(0); opacity: 0; }
            50% { opacity: 0.4; }
            to { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }

       
        .hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-card {
            background: rgba(10, 46, 42, 0.4);
            backdrop-filter: blur(20px);
            padding: 4rem;
            border-radius: 4px; 
            border: 1px solid rgba(197, 160, 89, 0.2);
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
            max-width: 800px;
            position: relative;
        }

        .brand-logo {
            font-size: 4rem;
            margin-bottom: 0.5rem;
            color: var(--accent-gold);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-weight: 700;
            font-size: 4rem;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        h1 span {
            color: var(--accent-gold);
            font-weight: 300;
        }

        p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
            letter-spacing: 1px;
            line-height: 1.8;
        }

        .gold-line {
            width: 60px;
            height: 2px;
            background: var(--accent-gold);
            margin: 0 auto 2rem;
        }

        
        .btn-custom {
            padding: 14px 45px;
            font-weight: 600;
            border-radius: 0; 
            transition: all 0.4s;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.8rem;
        }

        .btn-gold {
            background-color: var(--accent-gold);
            color: var(--luxury-emerald);
            border: 1px solid var(--accent-gold);
        }

        .btn-gold:hover {
            background-color: transparent;
            color: var(--accent-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2);
        }

        .btn-outline-gold {
            background-color: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-outline-gold:hover {
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }
    </style>
</head>
<body>

    <div class="background-overlay" id="dust-container"></div>

    <section class="hero-section container">
        <div class="hero-card animate__animated animate__fadeInUp">
            <div class="brand-logo animate__animated animate__zoomIn">✨</div>
            <h1>LUXURY<span>GALLERY</span></h1>
            <div class="gold-line"></div>
            
            <p class="animate__animated animate__fadeIn" style="animation-delay: 0.5s;">
                Selamat Datang di Kurasi Visual Alam Terpilih.<br>
                Tempat di mana setiap piksel bercerita tentang keagungan semesta.
            </p>
            
            <div class="d-flex justify-content-center gap-3 animate__animated animate__fadeInUp" style="animation-delay: 0.8s;">
                @if (Route::has('login'))
        @auth
            <a href="{{ route('fotos.index') }}" class="btn btn-custom btn-gold">Masuk Galeri Utama</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-custom btn-gold">Akses Masuk</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-custom btn-outline-gold">Registrasi Anggota</a>
            @endif
        @endauth
    @endif
            </div>
        </div>
    </section>

    <script>
      
        const container = document.getElementById('dust-container');
        for (let i = 0; i < 40; i++) {
            const dust = document.createElement('div');
            dust.classList.add('gold-dust');
            
            const size = Math.random() * 4 + 1 + 'px';
            dust.style.width = size;
            dust.style.height = size;
            
            dust.style.left = Math.random() * 100 + 'vw';
            dust.style.animationDuration = Math.random() * 10 + 10 + 's';
            dust.style.animationDelay = Math.random() * 5 + 's';
            
            container.appendChild(dust);
        }
    </script>
</body>
</html>