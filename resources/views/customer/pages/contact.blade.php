
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Contact Us | Anchora Resort</title>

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

        /* NAVBAR */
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
            padding: 65px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            font-weight: 700;
        }

        /* CONTACT CARDS */
        .contact-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 30px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        .contact-card h3 {
            color: #164b35;
        }

        .contact-card h6 {
            color: #164b35;
        }

        .contact-card p {
            color: #666;
            line-height: 1.8;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: #164b35;
            color: white;
            padding: 20px;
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
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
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
                        <a class="nav-link" href="/about">About Us</a>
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
                        <a class="nav-link active" href="/contact">Contact</a>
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

        <h1>Contact Us</h1>

        <p class="mb-0">
            We would be happy to hear from you.
        </p>

    </section>

    <!-- CONTACT CONTENT -->
    <main class="container py-5">

        <div class="row g-4">

            <!-- CONTACT INFORMATION -->
            <div class="col-md-6">

                <div class="contact-card">

                    <h3 class="fw-bold mb-4">
                        Get in Touch
                    </h3>

                    <h6 class="fw-bold">📍 Address</h6>

                    <p>
                        Sitio Sucok, Brgy. Santa Maria, Agoo, La Union
                    </p>

                    <h6 class="fw-bold mt-4">📞 Contact Number</h6>

                    <p>
                        0969-386-9802
                    </p>

                    <h6 class="fw-bold mt-4">🏝️ Resort</h6>

                    <p>
                        Anchora Resort
                    </p>

                </div>

            </div>

            <!-- PLAN YOUR VISIT -->
            <div class="col-md-6">

                <div class="contact-card">

                    <h3 class="fw-bold mb-3">
                        Plan Your Visit
                    </h3>

                    <p>
                        Have questions or want to enjoy a relaxing day at
                        Anchora Resort? Contact us using the information
                        provided or make a reservation online.
                    </p>

                    <a href="tel:09693869802" class="btn btn-success mt-3">
                        Call the Resort
                    </a>

                    <a href="/book" class="btn btn-outline-success mt-3">
                        Book Now
                    </a>

                </div>

            </div>

        </div>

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
