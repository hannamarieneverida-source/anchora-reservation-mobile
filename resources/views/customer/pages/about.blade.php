
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>About Us | Anchora Resort</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f8f5;
            color: #263b30;
        }

        /* SHARED NAVBAR */
        .anchora-navbar {
            background: #164b35;
            padding: 15px 0;
            width: 100%;
        }

        .anchora-navbar .navbar-brand {
            color: white !important;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .anchora-navbar .nav-link {
            color: white !important;
            font-size: 14px;
            font-weight: 500;
            margin-left: 12px;
            transition: .3s;
        }

        .anchora-navbar .nav-link:hover,
        .anchora-navbar .nav-link.active {
            color: #b9e6c9 !important;
        }

        .anchora-navbar .btn-nav {
            display: inline-block;
            background: white;
            color: #198754;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 7px;
            text-decoration: none;
            transition: .3s;
        }

        .anchora-navbar .btn-nav:hover {
            background: #dff3e5;
            color: #164b35;
        }

        .anchora-navbar .navbar-toggler {
            border: 1px solid rgba(255,255,255,.6);
        }

        .anchora-navbar .navbar-toggler:focus {
            box-shadow: none;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #164b35, #397a55);
            color: white;
            padding: 75px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            font-weight: 700;
        }

        .hero p {
            font-size: 15px;
        }

        /* ABOUT CONTENT */
        .content {
            max-width: 900px;
            margin: 45px auto;
            padding: 40px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        .content h2,
        .content h4 {
            color: #164b35;
        }

        .content p {
            color: #666;
            line-height: 1.9;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: #164b35;
            color: white;
            padding: 22px 15px;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .anchora-navbar .navbar-nav {
                padding-top: 15px;
                align-items: flex-start !important;
            }

            .anchora-navbar .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .anchora-navbar .btn-nav {
                margin-top: 10px;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 55px 15px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .content {
                margin: 25px 12px;
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- SHARED NAVIGATION -->
    <nav class="navbar navbar-expand-lg anchora-navbar">
        <div class="container">

            <a class="navbar-brand" href="/">
                ANCHORA RESORT
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#anchoraNavbar"
                aria-controls="anchoraNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="anchoraNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="/about">About Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/cottages">Cottages</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/entrance-fees">Entrance Fees</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/news">Announcements</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="/book" class="btn-nav">
                            Book Now
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">

        <h1>About Anchora Resort</h1>

        <p class="mb-0">
            Relax, Refresh and Enjoy
        </p>

    </section>

    <!-- ABOUT CONTENT -->
    <main class="container">

        <section class="content">

            <h2 class="fw-bold mb-3">
                Welcome to Anchora Resort
            </h2>

            <p>
                Welcome to Anchora Resort, a place where you can relax,
                refresh, and enjoy memorable moments with your family and friends.
            </p>

            <p>
                Located at Sitio Sucok, Brgy. Santa Maria, Agoo, La Union,
                our resort offers swimming facilities and comfortable cottages
                for guests looking for a relaxing getaway.
            </p>

            <h4 class="fw-bold mt-4">
                Our Goal
            </h4>

            <p>
                Our goal is to provide guests with an enjoyable and welcoming
                resort experience where they can spend quality time together.
            </p>

            <div class="mt-4">

                <a href="/book" class="btn btn-success px-4 py-2">
                    Book Your Stay
                </a>

                <a href="/" class="btn btn-outline-success px-4 py-2">
                    Back to Home
                </a>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>

        <p class="mb-1">
            © {{ date('Y') }} Anchora Resort. All Rights Reserved.
        </p>

        <small>
            Sitio Sucok, Brgy. Santa Maria, Agoo, La Union
        </small>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
