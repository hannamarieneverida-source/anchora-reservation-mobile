```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Anchora Resort | Welcome</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9f7;
            color: #263b35;
        }

        /* NAVBAR */
 .navbar {
    background: white;
    padding: 13px 3%;
    box-shadow: 0 3px 15px rgba(0,0,0,0.04);
    z-index: 1000;
}

.nav-link {
    color: #52665e !important;
    font-size: 12px;
    font-weight: 600;
    margin-left: 10px;
    white-space: nowrap;
}

.nav-link:hover {
    color: #198754 !important;
}

@media (max-width: 991px) {
    .navbar-nav {
        align-items: flex-start !important;
        padding: 15px 0;
    }

    .nav-link {
        margin-left: 0;
        padding: 10px 0;
    }
}

        /* HERO */
        .hero {
            min-height: 600px;
            background:
                linear-gradient(rgba(9,39,32,0.65), rgba(9,39,32,0.45)),
                url("{{ asset('images/pool.webp') }}") center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 70px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero-tag {
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.6);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 65px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 14px;
            line-height: 1.9;
            color: #edf5f0;
            max-width: 620px;
            margin: 0 auto 30px;
        }

        .btn-book {
            background: #d5bd83;
            color: #173d32;
            border: none;
            border-radius: 7px;
            padding: 14px 28px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-book:hover {
            background: white;
            color: #164b40;
            transform: translateY(-3px);
        }

        /* GENERAL SECTIONS */
        .section {
            padding: 75px 7%;
        }

        .section-label {
            color: #b29455;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .section-title {
            color: #164b40;
            font-size: 31px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-description {
            color: #82918b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* ABOUT */
        .intro-image {
            width: 100%;
            height: 340px;
            object-fit: cover;
            border-radius: 14px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
            color: #52665e;
            font-size: 13px;
            font-weight: 600;
        }

        .feature-check {
            width: 27px;
            height: 27px;
            min-width: 27px;
            border-radius: 50%;
            background: #e5f3e9;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        /* COTTAGES */
        .cottage-card {
            background: white;
            border-radius: 13px;
            overflow: hidden;
            border: 1px solid #edf1ee;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 5px 18px rgba(0,0,0,0.03);
        }

        .cottage-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.09);
        }

        .cottage-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .cottage-body {
            padding: 20px;
            text-align: center;
        }

        .cottage-body h5 {
            color: #164b40;
            font-weight: 700;
            font-size: 16px;
        }

        .cottage-price {
            color: #b29455;
            font-size: 24px;
            font-weight: 800;
            margin: 12px 0;
        }

        .cottage-body p {
            color: #82918b;
            font-size: 11px;
        }

        .btn-cottage {
            display: block;
            width: 100%;
            padding: 11px;
            border-radius: 7px;
            background: #164b40;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-cottage:hover {
            background: #103b33;
            color: white;
        }

        /* ENTRANCE FEES */
        .rate-card {
            background: white;
            border: 1px solid #edf1ee;
            border-radius: 14px;
            padding: 30px;
            height: 100%;
            box-shadow: 0 5px 18px rgba(0,0,0,0.03);
        }

        .rate-card h4 {
            color: #164b40;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .rate-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #edf1ee;
            color: #52665e;
            font-size: 13px;
        }

        .rate-row:last-child {
            border-bottom: none;
        }

        .rate-row strong {
            color: #164b40;
            font-size: 15px;
        }

        .rate-hours {
            background: #edf6f0;
            color: #164b40;
            border-radius: 8px;
            padding: 12px;
            margin-top: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .fee-reminder {
            background: #fff8e8;
            border: 1px solid #f0e4c7;
            color: #78612e;
            padding: 17px;
            border-radius: 9px;
            font-size: 12px;
            text-align: center;
        }

        /* RULES AND REGULATIONS */
        .rules-section {
            background: #f7f9f7;
        }

        .rules-card {
            background: white;
            border: 1px solid #edf1ee;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .schedule-box {
            background: #edf6f0;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            text-align: center;
        }

        .schedule-box h5 {
            color: #164b40;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .schedule-box p {
            color: #52665e;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .rules-list {
            padding-left: 25px;
            margin-bottom: 0;
        }

        .rules-list li {
            color: #52665e;
            font-size: 13px;
            line-height: 1.9;
            padding: 10px 0 10px 8px;
            border-bottom: 1px solid #edf1ee;
        }

        .rules-list li:last-child {
            border-bottom: none;
        }

        .rules-list strong {
            color: #164b40;
        }

        .rules-notice {
            background: #edf6f0;
            color: #164b40;
            border-radius: 9px;
            padding: 18px;
            font-size: 13px;
            text-align: center;
            font-weight: 500;
        }

        .btn-agree {
            display: inline-block;
            background: #198754;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 15px 30px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-agree:hover {
            background: #146c43;
            color: white;
            transform: translateY(-3px);
        }

        .btn-view-rules {
            display: inline-block;
            background: transparent;
            border: 1px solid #ffffff;
            color: white;
            border-radius: 7px;
            padding: 10px 18px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-view-rules:hover {
            background: white;
            color: #164b40;
        }

        /* BOOKING BANNER */
        .booking-banner {
            background: linear-gradient(120deg, #164b40, #103b33);
            border-radius: 16px;
            padding: 45px 30px;
            color: white;
            text-align: center;
        }

        .booking-banner h2 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .booking-banner p {
            color: #d4e4dc;
            font-size: 13px;
            margin-bottom: 25px;
        }

        /* CONTACT */
        .contact-card {
            background: white;
            border: 1px solid #edf1ee;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            text-align: center;
        }

        .contact-card h5 {
            color: #164b40;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .contact-card p {
            color: #82918b;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        /* FOOTER */
        footer {
            background: #103b33;
            color: #d4e4dc;
            padding: 45px 7% 20px;
            font-size: 12px;
        }

        footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 15px;
        }

        footer a {
            color: #d4e4dc;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
        }

        footer a:hover {
            color: #d5bd83;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 30px;
            padding-top: 20px;
            text-align: center;
            color: #b9ccc3;
        }

        @media(max-width: 768px) {
            .hero {
                min-height: 500px;
            }

            .section {
                padding: 50px 6%;
            }

            .section-title {
                font-size: 25px;
            }

            .intro-image {
                height: 250px;
            }

            .rules-card {
                padding: 22px 18px;
            }

            .navbar-nav {
                padding-top: 12px;
            }

            .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }
        }
    </style>
</head>

<body>



{{-- NAVIGATION --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">

        <a class="navbar-brand" href="{{ route('customer.home') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="Anchora Resort Logo">
            <span>ANCHORA RESORT</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#customerNavbar"
                aria-controls="customerNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="customerNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}#about">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}#cottages">Cottages</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}#entrance-fees">Entrance Fees</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}#rules">
                        Rules &amp; Regulations
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}#contact">Contact</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('customer.booking') }}"
                       class="btn btn-success btn-sm ms-lg-3 px-4 py-2">
                        Book Now
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('reservations.index') }}"
                       class="btn btn-outline-success btn-sm ms-lg-2 px-4 py-2">
                        Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>



{{-- HERO --}}
<section class="hero" id="home">
    <div class="hero-content">

        <div class="hero-tag">
            WELCOME TO ANCHORA RESORT
        </div>

        <h1>
            Relax, Refresh<br>
            and Enjoy at Anchora
        </h1>

        <p>
            Experience a peaceful getaway with refreshing waters,
            comfortable cottages, and memorable moments with your
            family and friends.
        </p>

        <a href="{{ route('customer.booking') }}" class="btn-book">
            RESERVE YOUR COTTAGE
        </a>

        <div class="mt-3">
            <a href="#rules" class="btn-view-rules">
                VIEW RULES & REGULATIONS
            </a>
        </div>

    </div>
</section>

{{-- ABOUT --}}
<section class="section" id="about">
    <div class="container-fluid">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="section-label">WELCOME TO ANCHORA</div>

                <h2 class="section-title">
                    Your Perfect Place to Relax
                </h2>

                <p class="section-description">
                    Welcome to Anchora Resort, a place where you can
                    take a break from your busy routine and enjoy
                    relaxing moments with your loved ones.
                </p>

                <p class="section-description mt-3">
                    Whether you are planning a family outing, a daytime
                    swim, or an evening swimming experience, Anchora
                    Resort offers a welcoming environment for memorable
                    moments.
                </p>

                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    Comfortable Cottage Accommodations
                </div>

                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    Day and Night Swimming
                </div>

                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    Easy Online Reservation
                </div>

                <a href="{{ route('customer.booking') }}"
                   class="btn btn-success mt-4 px-4 py-2">
                    BOOK YOUR VISIT
                </a>

            </div>

            <div class="col-lg-6">

                <img src="{{ asset('images/pool.webp') }}"
                     class="intro-image"
                     alt="Anchora Resort Swimming Pool">

            </div>

        </div>
    </div>
</section>

{{-- COTTAGES --}}
<section class="section bg-white" id="cottages">
    <div class="container-fluid">

        <div class="text-center mb-5">

            <div class="section-label">OUR ACCOMMODATIONS</div>

            <h2 class="section-title">
                Choose Your Cottage
            </h2>

            <p class="section-description">
                Select the cottage that suits your visit and budget.
            </p>

        </div>

        @php
            $cottageImages = [
                'Single Shed - ₱400' => 'cottage-400.webp',
                'Small Kubo - ₱500' => 'cottage-500.webp',
                'Medium Kubo - ₱600' => 'cottage-600.webp',
                'Twin Shed - ₱750' => 'cottage-750.webp',
                'Large Kubo - ₱1,000' => 'cottage-1000.webp',
            ];
        @endphp

        <div class="row g-4">

            @foreach($cottages as $name => $price)

                <div class="col-sm-6 col-lg-4 col-xl">

                    <div class="cottage-card">

                        <img src="{{ asset('images/' . ($cottageImages[$name] ?? 'pool.webp')) }}"
                             alt="{{ $name }}">

                        <div class="cottage-body">

                            <h5>{{ $name }}</h5>

                            <div class="cottage-price">
                                ₱{{ number_format($price, 2) }}
                            </div>

                            <p>
                                Enjoy a relaxing resort experience
                                with this cottage accommodation.
                            </p>

                            <a href="{{ route('customer.booking', ['cottage' => $name]) }}"
                               class="btn-cottage">
                                BOOK THIS COTTAGE
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>
    </div>
</section>

{{-- ENTRANCE FEES --}}
<section class="section" id="entrance-fees">
    <div class="container-fluid">

        <div class="text-center mb-5">

            <div class="section-label">SWIMMING RATES</div>

            <h2 class="section-title">
                Entrance Fees
            </h2>

            <p class="section-description">
                Affordable entrance rates for your swimming experience.
            </p>

        </div>

        <div class="row g-4 justify-content-center">

            {{-- DAY SWIMMING --}}
            <div class="col-md-6 col-lg-5">

                <div class="rate-card">

                    <h4>☀️ Day Swimming</h4>

                    <div class="rate-row">
                        <span>Adult</span>
                        <strong>₱100</strong>
                    </div>

                    <div class="rate-row">
                        <span>4½ ft. and below</span>
                        <strong>₱80</strong>
                    </div>

                    <div class="rate-row">
                        <span>Senior / PWD</span>
                        <strong>₱80</strong>
                    </div>

                    <div class="rate-hours">
                        Opening Hours: 6:00 AM – 5:00 PM
                    </div>

                </div>

            </div>

            {{-- NIGHT SWIMMING --}}
            <div class="col-md-6 col-lg-5">

                <div class="rate-card">

                    <h4>🌙 Night Swimming</h4>

                    <div class="rate-row">
                        <span>Adult</span>
                        <strong>₱130</strong>
                    </div>

                    <div class="rate-row">
                        <span>4½ ft. and below</span>
                        <strong>₱100</strong>
                    </div>

                    <div class="rate-row">
                        <span>Senior / PWD</span>
                        <strong>₱100</strong>
                    </div>

                    <div class="rate-hours">
                        Opening Hours: 5:00 PM – 10:00 PM
                    </div>

                </div>

            </div>

        </div>

        <div class="fee-reminder mt-4">
            <strong>Important Reminder:</strong>
            Entrance fees are separate from cottage rates.
            Cottage prices cover cottage reservations only.
        </div>

    </div>
</section>

{{-- RULES AND REGULATIONS --}}
<section class="section rules-section" id="rules">
    <div class="container-fluid">

        <div class="text-center mb-5">

            <div class="section-label">PLEASE READ BEFORE YOUR VISIT</div>

            <h2 class="section-title">
                Rules and Regulations
            </h2>

            <p class="section-description">
                Your safety and comfort are our priority.
                Please observe the following resort guidelines.
            </p>

        </div>

        <div class="rules-card">

            <div class="text-center mb-4">

                <h3 class="fw-bold" style="color:#164b40;">
                    ANCHORA RESORT
                </h3>

                <p class="text-muted mb-1">
                    Sitio Sucok, Brgy. Santa Maria
                </p>

                <p class="text-muted mb-0">
                    Agoo, La Union
                </p>

            </div>

            <h5 class="text-center fw-bold mb-3" style="color:#164b40;">
                OPENING HOURS
            </h5>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="schedule-box">
                        <h5>Resort Hours</h5>
                        <p class="mb-0">6:00 AM – 10:00 PM</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="schedule-box">
                        <h5>Day Swimming</h5>
                        <p class="mb-0">6:00 AM – 5:00 PM</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="schedule-box">
                        <h5>Night Swimming</h5>
                        <p class="mb-0">5:00 PM – 10:00 PM</p>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3" style="color:#164b40;">
                GENERAL RULES AND REGULATIONS
            </h5>

            <ol class="rules-list">

                <li>
                    <strong>WEAR PROPER SWIMMING ATTIRE.</strong>
                    Maong is NOT ALLOWED.
                </li>

                <li>
                    Please shower before entering the pool.
                </li>

                <li>
                    <strong>NO FOODS AND DRINKS</strong> in the pool area.
                </li>

                <li>
                    Strictly <strong>NO SMOKING</strong> in the pool area.
                </li>

                <li>
                    Jumping, running, and diving in the pool are strictly
                    <strong>PROHIBITED.</strong>
                </li>

                <li>
                    NO PETS allowed in the pool area.
                </li>

                <li>
                    Children must be accompanied by an adult at all times.
                </li>

                <li>
                    Infants and toddlers are required to wear a
                    <strong>SWIM DIAPER.</strong>
                </li>

                <li>
                    Management is not responsible for any loss or damage
                    to personal belongings left unattended on the premises.
                </li>

                <li>
                    Always place your trash in the designated trash bins.
                </li>

                <li>
                    The resort reserves the right to refuse service to
                    guests disrupting order in the resort.
                </li>

                <li>
                    Guests will be held liable for any damage to properties
                    inside the resort.
                </li>

            </ol>

            <div class="rules-notice mt-4">
                Thank you for reading our Rules and Regulations.
                Please agree before proceeding with your reservation.
            </div>

            <div class="text-center mt-4">

                <a href="{{ route('customer.booking') }}"
                   class="btn-agree">
                    &#10003; I AGREE – PROCEED TO BOOKING
                </a>

                <p class="text-muted mt-3 mb-0" style="font-size:11px;">
                    By clicking this button, you acknowledge that you have
                    read the resort rules and regulations.
                </p>

            </div>

        </div>
    </div>
</section>

{{-- BOOKING BANNER --}}
<section class="section">
    <div class="container-fluid">

        <div class="booking-banner">

            <h2>Ready for Your Next Getaway?</h2>

            <p>
                Make your reservation today and enjoy a relaxing
                experience at Anchora Resort.
            </p>

            <a href="{{ route('customer.booking') }}" class="btn-book">
                BOOK YOUR RESERVATION
            </a>

        </div>

    </div>
</section>

{{-- CONTACT INFORMATION --}}
<section class="section bg-white" id="contact">

    <div class="container-fluid">

        <div class="text-center mb-5">

            <div class="section-label">GET IN TOUCH</div>

            <h2 class="section-title">
                Visit Anchora Resort
            </h2>

            <p class="section-description">
                We look forward to welcoming you!
            </p>

        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-md-4">
                <div class="contact-card">
                    <h5>📍 Location</h5>
                    <p>
                        Sitio Sucok, Brgy. Santa Maria,
                        Agoo, La Union
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <h5>📞 Contact Number</h5>
                    <p>0969-386-9802</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <h5>🕒 Opening Information</h5>
                    <p>
                        Resort: 6:00 AM – 10:00 PM<br>
                        Day: 6:00 AM – 5:00 PM<br>
                        Night: 5:00 PM – 10:00 PM
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

{{-- FOOTER --}}
<footer>

    <div class="container-fluid">

        <div class="row g-4">

            <div class="col-md-5">

                <h5>ANCHORA RESORT</h5>

                <p>
                    Your place for relaxation, comfort, and memorable
                    moments with family and friends.
                </p>

                <p class="mb-0">
                    Sitio Sucok, Brgy. Santa Maria,<br>
                    Agoo, La Union<br>
                    Contact: 0969-386-9802
                </p>

            </div>

            <div class="col-md-3">

                <h5>QUICK LINKS</h5>

                <a href="{{ route('customer.home') }}">Home</a>
                <a href="#about">About Us</a>
                <a href="#cottages">Cottages</a>
                <a href="#entrance-fees">Entrance Fees</a>
                <a href="#rules">Rules & Regulations</a>
                <a href="{{ route('customer.booking') }}">Book Now</a>

            </div>

            <div class="col-md-4">

                <h5>ADMINISTRATION</h5>

                <a href="{{ route('reservations.index') }}">
                    Admin Dashboard
                </a>

                <p class="mt-3">
                    Resort Opening Hours:<br>
                    6:00 AM – 10:00 PM
                </p>

            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} Anchora Resort. All Rights Reserved.
        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```