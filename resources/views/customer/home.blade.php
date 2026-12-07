
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Anchora Resort | Relax and Enjoy</title>

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#164b40">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Anchora Resort">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #263b35;
        }

        /* NAVIGATION */
        .navbar {
            height: 76px;
            background: white;
            padding: 0 7%;
            box-shadow: 0 3px 15px rgba(0,0,0,.07);
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #164b40;
            font-weight: 800;
            font-size: 18px;
            white-space: nowrap;
        }

        .navbar-brand:hover {
            color: #164b40;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .nav-link {
            color: #40574e;
            font-size: 12px;
            font-weight: 600;
            margin: 0 7px;
            transition: .2s;
        }

        .nav-link:hover {
            color: #198754;
        }

        /* BOOK BUTTON */
        .btn-book {
            background: #164b40;
            color: white;
            border-radius: 30px;
            padding: 11px 23px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #164b40;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-book:hover {
            background: #103b33;
            color: white;
        }

        /* ADMIN BUTTON */
        .btn-admin {
            color: #164b40;
            border: 1px solid #164b40;
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-admin:hover {
            background: #164b40;
            color: white;
        }

        /* DOWNLOAD APP BUTTON */
        .btn-download {
            background: #164b40;
            color: white;
            border: 1px solid #164b40;
            border-radius: 30px;
            padding: 11px 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .btn-download:hover {
            background: #103b33;
            border-color: #103b33;
            color: white;
        }

        /* FULL SCREEN HERO */
        .hero {
            height: calc(100vh - 76px);
            height: calc(100dvh - 76px);
            width: 100%;

            background:
                linear-gradient(
                    rgba(5, 35, 27, .48),
                    rgba(5, 35, 27, .68)
                ),
                url("{{ asset('images/pool.webp') }}")
                center center / cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 25px;
            overflow: hidden;
        }

        .hero-content {
            width: 100%;
            max-width: 850px;
            animation: fadeIn 1s ease;
        }

        .hero-label {
            display: inline-block;
            color: white;
            border: 1px solid rgba(255,255,255,.7);
            padding: 9px 22px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 68px);
            font-weight: 800;
            line-height: 1.18;
            margin-bottom: 20px;
            text-shadow: 0 3px 15px rgba(0,0,0,.2);
        }

        .hero p {
            color: #e1eee8;
            font-size: clamp(12px, 1.4vw, 15px);
            line-height: 1.9;
            max-width: 650px;
            margin: 0 auto 30px;
        }

        .hero-btn {
            display: inline-block;
            background: white;
            color: #164b40;
            padding: 15px 32px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .5px;
            transition: .25s;
        }

        .hero-btn:hover {
            background: #e7f2eb;
            color: #103b33;
            transform: translateY(-3px);
        }

        .hero-secondary {
            display: inline-block;
            color: white;
            border: 1px solid white;
            padding: 14px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-left: 10px;
            transition: .2s;
        }

        .hero-secondary:hover {
            background: white;
            color: #164b40;
        }

        .hero-location {
            margin-top: 35px;
            color: #e1eee8;
            font-size: 11px;
            letter-spacing: .5px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MOBILE NAVIGATION */
        @media (max-width: 991px) {
            .navbar {
                padding: 0 5%;
            }

            .navbar-collapse {
                position: absolute;
                top: 76px;
                left: 0;
                right: 0;
                background: white;
                padding: 18px 6% 22px;
                box-shadow: 0 8px 15px rgba(0,0,0,.08);
                max-height: calc(100dvh - 76px);
                overflow-y: auto;
            }

            .navbar-nav {
                align-items: flex-start !important;
            }

            .nav-link {
                padding: 9px 0;
                margin: 0;
            }

            .nav-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 12px;
            }
        }

        @media (max-width: 576px) {
            .navbar {
                height: 68px;
            }

            .navbar-brand {
                font-size: 15px;
            }

            .navbar-brand img {
                width: 38px;
                height: 38px;
            }

            .navbar-collapse {
                top: 68px;
            }

            .hero {
                height: calc(100vh - 68px);
                height: calc(100dvh - 68px);
                padding: 18px;
            }

            .hero h1 {
                font-size: clamp(34px, 10vw, 45px);
            }

            .hero p {
                font-size: 12px;
            }

            .hero-label {
                font-size: 9px;
                padding: 8px 15px;
            }

            .hero-btn,
            .hero-secondary {
                display: block;
                width: 100%;
                max-width: 260px;
                margin: 10px auto;
                padding: 13px 15px;
            }

            .hero-location {
                margin-top: 22px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">

        <!-- ANCHORA LOGO -->
        <a class="navbar-brand text-decoration-none"
           href="{{ route('customer.home') }}">

            <img src="{{ asset('images/logo.webp') }}"
                 alt="Anchora Resort Logo">

            <span>ANCHORA RESORT</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/about">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/cottages">Cottages</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/entrance-fees">Entrance Fees</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.announcements') }}">Announcements</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contact">Contact</a>
                </li>

            </ul>

            <!-- NAVIGATION BUTTONS -->
            <div class="nav-buttons d-flex align-items-center gap-2 ms-lg-3">

                <button id="installApp" class="btn-download" type="button">
                    <i class="bi bi-download"></i> Download App
                </button>

                <a href="{{ route('customer.booking') }}" class="btn-book">
                    Book Now
                </a>

                <a href="{{ route('reservations.index') }}" class="btn-admin">
                    Admin
                </a>

            </div>

        </div>
    </div>
</nav>

<!-- FULL SCREEN HERO -->
<section class="hero">
    <div class="hero-content">

        <span class="hero-label">
            WELCOME TO ANCHORA RESORT
        </span>

        <h1>
            Relax, Refresh<br>
            and Enjoy at Anchora
        </h1>

        <p>
            Experience a peaceful getaway with refreshing waters,
            comfortable cottages, and memorable moments with
            your family and friends.
        </p>

        <div>
            <a href="{{ route('customer.booking') }}" class="hero-btn">
                RESERVE YOUR COTTAGE
            </a>

            <a href="/about" class="hero-secondary">
                DISCOVER OUR RESORT
            </a>
        </div>

        <div class="hero-location">
            📍 Sitio Sucoc, Brgy. Santa Maria, Agoo, La Union
        </div>

    </div>
</section>


<!-- DOWNLOAD / INSTALL APP -->
<script>
    let deferredPrompt = null;

    const installButton = document.getElementById('installApp');

    // Detect if the app is already installed
    function isAppInstalled() {
        return window.matchMedia('(display-mode: standalone)').matches ||
               window.navigator.standalone === true;
    }

    // Hide the button if already installed
    if (isAppInstalled()) {
        installButton.style.display = 'none';
    }

    // Capture Chrome's native installation event
    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;
        installButton.style.display = 'inline-block';
    });

    // Download App button
    installButton.addEventListener('click', async () => {

        if (isAppInstalled()) {
            installButton.style.display = 'none';
            return;
        }

        if (!deferredPrompt) {
            alert(
                'To install Anchora Resort:\n\n' +
                '1. Open this website in Google Chrome.\n' +
                '2. Tap the three dots (⋮).\n' +
                '3. Select Install app or Add to Home screen.'
            );
            return;
        }

        deferredPrompt.prompt();

        const result = await deferredPrompt.userChoice;

        if (result.outcome === 'accepted') {
            installButton.style.display = 'none';
        }

        deferredPrompt = null;
    });

    // Detect successful installation
    window.addEventListener('appinstalled', () => {
        installButton.style.display = 'none';
        deferredPrompt = null;
    });

    // Register service worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .catch(error => console.error('Service Worker error:', error));
        });
    }
</script>

</body>
</html>
