
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Book a Cottage | Anchora Resort</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f7f4;
            color: #26372e;
        }

        .navbar {
            background: white;
            box-shadow: 0 3px 15px rgba(0,0,0,.07);
        }

        .navbar-brand {
            font-weight: 800;
            color: #176b45;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .booking-wrapper {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 15px;
        }

        .booking-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        .heading {
            color: #176b45;
            font-weight: 800;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control, .form-select {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-green {
            background: #176b45;
            color: white;
            border-radius: 30px;
            padding: 12px 25px;
            font-weight: 600;
            border: none;
        }

        .btn-green:hover {
            background: #104c32;
            color: white;
        }

        .price-box {
            background: #eaf5ee;
            border-radius: 12px;
            padding: 20px;
        }

        .notice {
            background: #fff7df;
            border-left: 5px solid #e8b94e;
            padding: 15px;
            border-radius: 8px;
        }

        .fee-card {
            background: #f7faf8;
            border: 1px solid #e1ebe4;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
        }

        .fee-card h5 {
            color: #176b45;
            font-weight: 700;
        }

        footer {
            background: #103f2c;
            color: white;
            padding: 25px;
            margin-top: 60px;
            text-align: center;
        }

        @media(max-width: 576px) {
            .booking-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ route('customer.home') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="Anchora Logo">
            ANCHORA RESORT
        </a>

        <a href="{{ route('customer.home') }}"
           class="btn btn-outline-success rounded-pill">
            Back to Home
        </a>
    </div>
</nav>

<div class="booking-wrapper">

    <div class="booking-card">

        <div class="text-center mb-4">
            <h2 class="heading">Reserve Your Cottage</h2>
            <p class="text-muted">
                Complete the form to submit your reservation.
            </p>
        </div>

        <!-- Resort Information -->
        <div class="notice mb-4">
            <strong>Resort Information</strong>
            <p class="mb-1 mt-2">
                <strong>Day Swimming:</strong> 8:00 AM – 5:00 PM
            </p>
            <p class="mb-0">
                <strong>Night Swimming:</strong> Available
            </p>
        </div>

        <!-- Entrance Fees -->
        <div class="mb-4">
            <h4 class="heading mb-3">Swimming Entrance Fees</h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="fee-card">
                        <h5>☀️ Day Swimming</h5>

                        <div class="d-flex justify-content-between mt-3">
                            <span>Adult</span>
                            <strong>₱100</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>4½ ft. and below</span>
                            <strong>₱80</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>Senior/PWD</span>
                            <strong>₱80</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fee-card">
                        <h5>🌙 Night Swimming</h5>

                        <div class="d-flex justify-content-between mt-3">
                            <span>Adult</span>
                            <strong>₱130</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>4½ ft. and below</span>
                            <strong>₱100</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>Senior/PWD</span>
                            <strong>₱100</strong>
                        </div>
                    </div>
                </div>

            </div>

            <small class="text-muted d-block mt-3">
                Entrance fees are separate from cottage rates.
            </small>
        </div>

        <hr class="my-4">

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Booking Form -->
        <form action="{{ route('customer.booking.store') }}" method="POST">
            @csrf

            <!-- Full Name -->
            <div class="mb-3">
                <label class="form-label">Full Name *</label>

                <input type="text"
                       name="guest_name"
                       class="form-control"
                       value="{{ old('guest_name') }}"
                       placeholder="Enter your full name"
                       required>
            </div>

            <!-- Contact and Email -->
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact Number *</label>

                    <input type="text"
                           name="contact_number"
                           class="form-control"
                           value="{{ old('contact_number') }}"
                           placeholder="09XXXXXXXXX"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="example@email.com">
                </div>

            </div>

            <!-- Reservation Type -->
            <div class="mb-3">
                <label class="form-label">Reservation Type *</label>

                <select name="reservation_type"
                        class="form-select"
                        required>

                    <option value="">Select swimming schedule</option>

                    <option value="Day Swimming"
                        {{ old('reservation_type') == 'Day Swimming' ? 'selected' : '' }}>
                        ☀️ Day Swimming (8:00 AM – 5:00 PM)
                    </option>

                    <option value="Night Swimming"
                        {{ old('reservation_type') == 'Night Swimming' ? 'selected' : '' }}>
                        🌙 Night Swimming
                    </option>

                </select>

                <small class="text-muted">
                    Select your preferred swimming schedule.
                </small>
            </div>

            <!-- Cottage Selection -->
            <div class="mb-3">
                <label class="form-label">Choose Cottage *</label>

                <select name="accommodation"
                        id="accommodation"
                        class="form-select"
                        required>

                    <option value="">Select a cottage</option>

                    @foreach($cottages as $name => $price)
                        <option value="{{ $name }}"
                                data-price="{{ $price }}"
                                {{ old('accommodation', $selectedCottage) == $name ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Date of Visit -->
            <div class="mb-3">
                <label class="form-label">Date of Visit *</label>

                <input type="date"
                       name="check_in"
                       class="form-control"
                       min="{{ now()->toDateString() }}"
                       value="{{ old('check_in') }}"
                       required>
            </div>

            <!-- Cottage Price -->
            <div class="price-box mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Cottage Rate</strong>

                    <h4 class="heading mb-0" id="priceDisplay">
                        ₱0.00
                    </h4>
                </div>

                <small class="text-muted">
                    Entrance fees are paid separately at the resort.
                </small>
            </div>

            <!-- Additional Notes -->
            <div class="mb-4">
                <label class="form-label">Additional Notes</label>

                <textarea name="notes"
                          class="form-control"
                          rows="4"
                          placeholder="Optional message or special requests">{{ old('notes') }}</textarea>
            </div>

            <!-- Reminder -->
            <div class="notice mb-4">
                <strong>Reminder:</strong>

                Your reservation will be marked as Pending until
                the resort administrator confirms it.
            </div>

            <!-- Buttons -->
            <div class="d-flex flex-column flex-md-row gap-2">

                <button type="submit" class="btn btn-green flex-fill">
                    Submit Reservation
                </button>

                <a href="{{ route('customer.home') }}"
                   class="btn btn-outline-secondary rounded-pill px-4">
                    Cancel
                </a>

            </div>

        </form>

    </div>
</div>

<footer>
    © {{ date('Y') }} Anchora Resort | 0969-386-9802
</footer>

<script>
    const cottageSelect = document.getElementById('accommodation');
    const priceDisplay = document.getElementById('priceDisplay');

    function updatePrice() {
        const selected = cottageSelect.options[cottageSelect.selectedIndex];
        const price = selected ? selected.dataset.price : null;

        priceDisplay.textContent = price
            ? '₱' + Number(price).toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })
            : '₱0.00';
    }

    cottageSelect.addEventListener('change', updatePrice);

    updatePrice();
</script>

</body>
</html>
