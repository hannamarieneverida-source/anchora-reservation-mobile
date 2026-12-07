
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cottages | Anchora Resort</title>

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
        .navbar {
            background: #164b35;
            padding: 15px 0;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .nav-link {
            color: white !important;
            font-size: 14px;
            font-weight: 500;
            margin-left: 12px;
            transition: .3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #b9e6c9 !important;
        }

        .btn-nav {
            background: white;
            color: #198754;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 7px;
            text-decoration: none;
            transition: .3s;
        }

        .btn-nav:hover {
            background: #dff3e5;
            color: #164b35;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #164b35, #397a55);
            color: white;
            padding: 70px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 15px;
            opacity: .9;
        }

        /* COTTAGES */
        .cottages-section {
            padding: 60px 0;
        }

        .section-title {
            font-size: 30px;
            font-weight: 700;
            color: #164b35;
        }

        .section-subtitle {
            color: #777;
            font-size: 14px;
        }

        .cottage-card {
            background: white;
            border: none;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .06);
            transition: transform .3s, box-shadow .3s;
        }

        .cottage-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, .12);
        }

        .cottage-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            display: block;
        }

        .cottage-details {
            padding: 25px;
            text-align: center;
        }

        .cottage-details h4 {
            color: #164b35;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .cottage-details p {
            color: #777;
            font-size: 13px;
            min-height: 40px;
            margin-bottom: 15px;
        }

        .price {
            color: #198754;
            font-size: 26px;
            font-weight: 700;
        }

        .price-label {
            color: #888;
            font-size: 12px;
        }

        /* BUTTONS */
        .btn-book {
            background: #198754;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: .3s;
        }

        .btn-book:hover {
            background: #146c43;
            color: white;
        }

        .btn-home {
            border: 1px solid #198754;
            color: #198754;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: .3s;
        }

        .btn-home:hover {
            background: #198754;
            color: white;
        }

        .notice {
            background: #e8f4ec;
            color: #286342;
            border-radius: 10px;
            padding: 15px 20px;
            font-size: 13px;
            display: inline-block;
        }

        /* FOOTER */
        footer {
            background: #164b35;
            color: white;
            padding: 22px 15px;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 15px;
            }

            .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .btn-nav {
                display: inline-block;
                margin-top: 10px;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 50px 15px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .cottage-image {
                height: 220px;
            }

            .section-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION BAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/">
                ANCHORA RESORT
            </a>

            <button
                class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/about">About Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="/cottages">Cottages</a>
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
                        <a class="btn-nav" href="/book">
                            Book Now
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">

            <h1>Our Cottages</h1>

            <p>
                Find the perfect place to relax and enjoy
                memorable moments with family and friends.
            </p>

        </div>
    </section>

    <!-- COTTAGE SECTION -->
    <section class="cottages-section">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="section-title">
                    Cottage Accommodation
                </h2>

                <p class="section-subtitle">
                    Choose from our available cottages at Anchora Resort.
                </p>

            </div>

            <div class="row g-4">

                <!-- SINGLE SHED -->
                <div class="col-md-6 col-lg-4">
                    <div class="cottage-card">

                        <img
                            src="{{ asset('images/cottage-400.webp') }}"
                            alt="Single Shed"
                            class="cottage-image"
                            loading="lazy">

                        <div class="cottage-details">
                            <h4>Single Shed</h4>

                            <p>
                                A simple and comfortable cottage
                                for a relaxing resort visit.
                            </p>

                            <div class="price">₱400</div>
                            <div class="price-label">Cottage Rate</div>
                        </div>

                    </div>
                </div>

                <!-- TWIN SHED -->
                <div class="col-md-6 col-lg-4">
                    <div class="cottage-card">

                        <img
                            src="{{ asset('images/cottage-750.webp') }}"
                            alt="Twin Shed"
                            class="cottage-image"
                            loading="lazy">

                        <div class="cottage-details">
                            <h4>Twin Shed</h4>

                            <p>
                                A comfortable cottage option
                                for spending time with your group.
                            </p>

                            <div class="price">₱750</div>
                            <div class="price-label">Cottage Rate</div>
                        </div>

                    </div>
                </div>

                <!-- SMALL KUBO -->
                <div class="col-md-6 col-lg-4">
                    <div class="cottage-card">

                        <img
                            src="{{ asset('images/cottage-500.webp') }}"
                            alt="Small Kubo"
                            class="cottage-image"
                            loading="lazy">

                        <div class="cottage-details">
                            <h4>Small Kubo</h4>

                            <p>
                                A cozy cottage for a small family
                                or group of friends.
                            </p>

                            <div class="price">₱500</div>
                            <div class="price-label">Cottage Rate</div>
                        </div>

                    </div>
                </div>

                <!-- MEDIUM KUBO -->
                <div class="col-md-6 col-lg-6">
                    <div class="cottage-card">

                        <img
                            src="{{ asset('images/cottage-600.webp') }}"
                            alt="Medium Kubo"
                            class="cottage-image"
                            loading="lazy">

                        <div class="cottage-details">
                            <h4>Medium Kubo</h4>

                            <p>
                                More space for your family
                                and friends to relax together.
                            </p>

                            <div class="price">₱600</div>
                            <div class="price-label">Cottage Rate</div>
                        </div>

                    </div>
                </div>

                <!-- LARGE KUBO -->
                <div class="col-md-6 col-lg-6">
                    <div class="cottage-card">

                        <img
                            src="{{ asset('images/cottage-1000.webp') }}"
                            alt="Large Kubo"
                            class="cottage-image"
                            loading="lazy">

                        <div class="cottage-details">
                            <h4>Large Kubo</h4>

                            <p>
                                A spacious cottage for a bigger
                                group or family gathering.
                            </p>

                            <div class="price">₱1,000</div>
                            <div class="price-label">Cottage Rate</div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- BOOKING INFORMATION -->
            <div class="text-center mt-5">

                <div class="notice mb-4">
                    <strong>Reminder:</strong>
                    Entrance fees are separate from cottage rates.
                </div>

                <div class="d-flex justify-content-center gap-3 flex-wrap">

                    <a href="/book" class="btn-book">
                        Book a Cottage
                    </a>

                    <a href="/" class="btn-home">
                        Back to Home
                    </a>

                </div>

            </div>

        </div>

    </section>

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
