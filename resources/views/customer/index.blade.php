
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Announcements | Anchora Resort</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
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
            color: #164b40;
            font-weight: 800;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            margin-right: 8px;
        }

        .page-header {
            background: linear-gradient(135deg, #164b40, #103b33);
            color: white;
            padding: 75px 20px;
            text-align: center;
        }

        .page-header h1 {
            font-size: 38px;
            font-weight: 800;
        }

        .page-content {
            padding: 65px 7%;
            min-height: 60vh;
        }

        .announcement-card {
            background: white;
            padding: 28px;
            border-radius: 15px;
            height: 100%;
            border: 1px solid #e6eee8;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .announcement-card h4 {
            color: #164b40;
            font-size: 19px;
            font-weight: 700;
        }

        .announcement-content {
            color: #718178;
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .announcement-date {
            color: #839087;
            font-size: 11px;
        }

        .btn-back {
            background: #164b40;
            color: white;
            padding: 11px 23px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-back:hover {
            background: #103b33;
            color: white;
        }

        footer {
            background: #103b33;
            color: #d4e4dc;
            padding: 25px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a class="navbar-brand text-decoration-none"
       href="{{ route('customer.home') }}">
        <img src="{{ asset('images/logo.webp') }}" alt="Anchora Resort Logo">
        ANCHORA RESORT
    </a>
</nav>

<header class="page-header">
    <h1>Resort Announcements</h1>
    <p class="mb-0">
        Latest news and important updates from Anchora Resort
    </p>
</header>

<main class="page-content">

    <div class="container-fluid">

        <div class="row g-4">

            @forelse($announcements as $announcement)

                <div class="col-md-6 col-lg-4">

                    <div class="announcement-card">

                        @if($announcement->is_pinned)
                            <span class="badge bg-success mb-3">
                                Important Announcement
                            </span>
                        @endif

                        <h4>{{ $announcement->title }}</h4>

                        <p class="announcement-content mt-3">
                            {{ \Illuminate\Support\Str::limit($announcement->content, 180) }}
                        </p>

                        <small class="announcement-date">
                            Posted:
                            {{ $announcement->created_at->format('F d, Y') }}
                        </small>

                        <div class="mt-4">
                            <a href="{{ route('customer.announcements.show', $announcement) }}"
                               class="btn btn-success btn-sm">
                                Read More
                            </a>
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center">
                    <div class="alert alert-light border p-5">
                        <h5 class="text-success fw-bold">
                            No Announcements Yet
                        </h5>
                        <p class="text-muted mb-0">
                            Please check again soon for updates.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $announcements->links('pagination::bootstrap-5') }}
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('customer.home') }}" class="btn-back">
                ← Back to Homepage
            </a>
        </div>

    </div>

</main>

<footer>
    © {{ date('Y') }} Anchora Resort. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
