```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Booking Confirmation | Anchora Resort</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f8f6;
            color: #263b35;
        }

        .navbar {
            background: white;
            padding: 13px 7%;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #164b40;
            font-weight: 800;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .confirmation-wrapper {
            max-width: 750px;
            margin: 55px auto;
            padding: 0 15px;
        }

        .confirmation-card {
            background: white;
            border-radius: 18px;
            padding: 40px 35px;
            box-shadow: 0 10px 35px rgba(0,0,0,.07);
        }

        .success-icon {
            width: 75px;
            height: 75px;
            background: #e6f4eb;
            color: #198754;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        h1 {
            color: #164b40;
            font-weight: 800;
            font-size: 28px;
        }

        .subtitle {
            color: #71877c;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .status {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .booking-details {
            background: #f5f8f6;
            border-radius: 12px;
            padding: 22px;
            margin: 25px 0;
        }

        .section-title {
            color: #164b40;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #e2ebe5;
            font-size: 12px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label { color: #71877c; }

        .detail-value {
            color: #164b40;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .amount-row {
            background: #e6f4eb;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .amount-row .detail-value {
            color: #176b45;
            font-size: 18px;
            font-weight: 800;
        }

        .notice {
            background: #fff8e8;
            border: 1px solid #f0dfb5;
            color: #80652c;
            border-radius: 8px;
            padding: 16px;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .schedule-card {
            border-radius: 12px;
            padding: 22px;
            margin: 25px 0;
        }

        .day-card {
            background: #e8f5ec;
            border: 1px solid #c8e6d0;
        }

        .night-card {
            background: #edf0fa;
            border: 1px solid #d3d9ef;
        }

        .schedule-card h5 {
            font-weight: 800;
            margin-bottom: 12px;
        }

        .day-card h5 { color: #176b45; }
        .night-card h5 { color: #34477d; }

        .schedule-time {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .fee-list {
            margin-bottom: 0;
            padding-left: 20px;
            font-size: 12px;
            line-height: 2;
        }

        .btn-home {
            display: inline-block;
            background: #164b40;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            padding: 13px 25px;
            font-size: 12px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-home:hover {
            background: #103b33;
            color: white;
        }

        footer {
            background: #103b33;
            color: #d4e4dc;
            text-align: center;
            padding: 30px 15px;
            font-size: 11px;
        }

        @media(max-width: 576px) {
            .confirmation-card { padding: 28px 18px; }
            h1 { font-size: 23px; }
            .detail-row { font-size: 11px; }
            .schedule-time { font-size: 17px; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container-fluid">
        <a class="navbar-brand text-decoration-none"
           href="{{ route('customer.home') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="Anchora Resort">
            <span>ANCHORA RESORT</span>
        </a>
    </div>
</nav>

<div class="confirmation-wrapper">
    <div class="confirmation-card">

        <!-- Confirmation Header -->
        <div class="text-center">
            <div class="success-icon">✓</div>

            <h1>Reservation Submitted!</h1>

            <p class="subtitle">
                Thank you for choosing Anchora Resort.
                Your reservation request has been received successfully.
            </p>

            <span class="status">
                STATUS: {{ strtoupper($reservation->status) }}
            </span>
        </div>

        <!-- DAY SWIMMING CONFIRMATION -->
        @if($reservation->reservation_type === 'Day Swimming')

            <div class="schedule-card day-card">
                <h5>☀ DAY SWIMMING CONFIRMATION</h5>

                <div class="schedule-time">
                    8:00 AM – 5:00 PM
                </div>

                <p class="small mb-2 fw-bold">Day Swimming Entrance Fees</p>

                <ul class="fee-list">
                    <li>Adult: ₱100</li>
                    <li>4½ ft. and below: ₱80</li>
                    <li>Senior Citizen / PWD: ₱80</li>
                </ul>

                <small class="d-block mt-3 text-muted">
                    Entrance fees are separate from cottage rental.
                </small>
            </div>

        <!-- NIGHT SWIMMING CONFIRMATION -->
        @elseif($reservation->reservation_type === 'Night Swimming')

            <div class="schedule-card night-card">
                <h5>☾ NIGHT SWIMMING CONFIRMATION</h5>

                <div class="schedule-time">
                    Night Swimming
                </div>

                <p class="small mb-2 fw-bold">Night Swimming Entrance Fees</p>

                <ul class="fee-list">
                    <li>Adult: ₱130</li>
                    <li>4½ ft. and below: ₱100</li>
                    <li>Senior Citizen / PWD: ₱100</li>
                </ul>

                <small class="d-block mt-3 text-muted">
                    Entrance fees are separate from cottage rental.
                </small>
            </div>

        @endif

        <!-- Reservation Details -->
        <div class="booking-details">
            <h6 class="section-title">Reservation Details</h6>

            <div class="detail-row">
                <span class="detail-label">Reservation Code</span>
                <span class="detail-value">{{ $reservation->reservation_code }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Customer Name</span>
                <span class="detail-value">{{ $reservation->guest_name }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Contact Number</span>
                <span class="detail-value">{{ $reservation->contact_number }}</span>
            </div>

            @if($reservation->email)
                <div class="detail-row">
                    <span class="detail-label">Email Address</span>
                    <span class="detail-value">{{ $reservation->email }}</span>
                </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">Reservation Type</span>
                <span class="detail-value">{{ $reservation->reservation_type }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Selected Cottage</span>
                <span class="detail-value">{{ $reservation->accommodation }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Date of Visit</span>
                <span class="detail-value">
                    {{ $reservation->check_in?->format('F d, Y') ?? 'Not specified' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Number of Guests</span>
                <span class="detail-value">{{ $reservation->number_of_guests }}</span>
            </div>

            <div class="amount-row">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="detail-label fw-bold">Cottage Price</span>

                    <span class="detail-value">
                        ₱{{ number_format((float) $reservation->total_amount, 2) }}
                    </span>
                </div>

                <small class="text-muted d-block mt-2">
                    Entrance fees are paid separately at the resort.
                </small>
            </div>
        </div>

        <!-- Pending Notice -->
        <div class="notice">
            <strong>Important Reminder</strong>
            <br>

            Your reservation is currently
            <strong>{{ strtoupper($reservation->status) }}</strong>.

            The resort administrator must review and confirm your booking
            before it becomes official.

            <br><br>

            For inquiries, contact Anchora Resort at
            <strong>0969-386-9802</strong>.
        </div>

        <!-- Home Button -->
        <div class="text-center">
            <a href="{{ route('customer.home') }}" class="btn-home">
                BACK TO HOMEPAGE
            </a>
        </div>

    </div>
</div>

<footer>
    <h6 class="fw-bold text-white">ANCHORA RESORT</h6>

    <p class="mb-0">
        Sitio Sucok, Santa Maria, Agoo, La Union
    </p>

    <p class="mb-0 mt-2">
        © {{ date('Y') }} Anchora Resort. All Rights Reserved.
    </p>
</footer>

</body>
</html>
```