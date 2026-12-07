
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Anchora Resort Reservation')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #164b40;
            --green-dark: #103b33;
            --green-light: #e9f2ee;
            --background: #f5f7f6;
            --text: #263b35;
            --muted: #82918b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #164b40, #103b33);
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            color: white;
            z-index: 1000;
            box-shadow: 5px 0 25px rgba(0,0,0,0.06);
        }

        .brand {
            text-align: center;
            padding-bottom: 32px;
            border-bottom: 1px solid rgba(255,255,255,0.13);
            margin-bottom: 30px;
        }

        .brand img {
            width: 105px;
            height: 105px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 7px;
            margin-bottom: 12px;
        }

        .brand h4 {
            font-size: 19px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .brand small {
            color: #c3d8d0;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .menu-label {
            color: #a8c5ba;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dce9e4;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.25s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(3px);
        }

        .sidebar a.active {
            border-left: 3px solid #d5bd83;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 22px;
            left: 22px;
            right: 22px;
            border-top: 1px solid rgba(255,255,255,0.15);
            padding-top: 16px;
            color: #b9d0c7;
            font-size: 11px;
            text-align: center;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            box-shadow: 0 3px 15px rgba(25,60,45,0.04);
            border: 1px solid #edf1ee;
        }

        .topbar h5 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--green-dark);
        }

        .topbar small {
            color: var(--muted);
            font-size: 11px;
        }

        .topbar-label {
            background: var(--green-light);
            color: var(--green);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }

        /* PAGE CONTENT */
        .page-content {
            animation: fadeIn 0.35s ease;
        }

        .card {
            border: 1px solid #edf1ee;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(25,60,45,0.04);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #edf1ee;
            padding: 18px 22px;
            border-radius: 14px 14px 0 0 !important;
            font-weight: 600;
        }

        .btn-success {
            background: var(--green);
            border-color: var(--green);
        }

        .btn-success:hover {
            background: var(--green-dark);
            border-color: var(--green-dark);
        }

        .form-control,
        .form-select {
            border-radius: 9px;
            padding: 10px 13px;
            border-color: #dfe7e2;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #5b9583;
            box-shadow: 0 0 0 3px rgba(22,75,64,0.10);
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f2f6f3;
            color: #52665e;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px;
        }

        .table tbody td {
            padding: 14px;
        }

        .alert {
            border: none;
            border-radius: 10px;
            font-size: 13px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE ADMIN LAYOUT */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 16px;
            }

            .brand {
                padding-bottom: 14px;
                margin-bottom: 14px;
            }

            .brand img {
                width: 64px;
                height: 64px;
            }

            .brand h4 { font-size: 17px; }
            .menu-label, .sidebar-footer { display: none; }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 7px;
            }

            .sidebar a {
                min-width: 0;
                min-height: 42px;
                margin: 0;
                padding: 9px 10px;
                font-size: 11px;
                line-height: 1.35;
                transform: none;
            }

            .sidebar a:hover,
            .sidebar a.active { transform: none; }

            .main-content {
                width: 100%;
                margin-left: 0;
                padding: 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 10px;
                padding: 14px;
                margin-bottom: 16px;
            }

            .topbar h5 { font-size: 15px; }
            .topbar-label { font-size: 10px; padding: 6px 10px; }
            .card-header { padding: 14px 16px; }
            .table { min-width: 650px; }
            .page-content { min-width: 0; }
        }

        @media (max-width: 420px) {
            .main-content { padding: 10px; }
            .sidebar { padding: 12px; }
            .sidebar a { font-size: 10px; padding: 8px; }
            .topbar { border-radius: 10px; }
            .form-control, .form-select, .btn { font-size: 12px; }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Anchora Resort Logo">

            <h4>ANCHORA RESORT</h4>
            <small>RESERVATION SYSTEM</small>
        </div>

        <div class="menu-label">MAIN MENU</div>

        <nav>
            <!-- Dashboard -->
            <a href="{{ route('reservations.index') }}"
               class="{{ request()->routeIs('reservations.index') ? 'active' : '' }}">
                <span>📊</span> Dashboard
            </a>

            <!-- New Reservation -->
            <a href="{{ route('reservations.create') }}"
               class="{{ request()->routeIs('reservations.create') ? 'active' : '' }}">
                <span>➕</span> New Reservation
            </a>

            <!-- Manage Announcements -->
            <a href="{{ route('announcements.index') }}"
               class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                <span>📢</span> Manage Announcements
            </a>

            <!-- Back to Home -->
            <a href="{{ route('customer.home') }}">
                <span>🏠</span> Back to Home
            </a>
        </nav>

        <div class="sidebar-footer">
            © {{ date('Y') }} Anchora Resort<br>
            Reservation Management
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">
            <div>
                <h5>@yield('page-title', 'Dashboard')</h5>
                <small>Welcome to Anchora Resort Management</small>
            </div>

            <div class="topbar-label">
                ● Management Portal
            </div>
        </div>

        <div class="page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
