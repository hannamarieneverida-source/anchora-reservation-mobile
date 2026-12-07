
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $announcement->title }} | Anchora Resort</title>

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

        .announcement-wrapper {
            max-width: 850px;
            margin: 65px auto;
            padding: 0 20px;
        }

        .announcement-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            border: 1px solid #e6eee8;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .announcement-card h1 {
            color: #164b40;
            font-size: 30px;
            font-weight: 800;
        }

        .announcement-content {
            color: #52665e;
            font-size: 14px;
            line-height: 2;
            white-space: pre-line;
            margin-top: 25px;
        }

        .announcement-date {
            color: #839087;
            font-size: 12px;
        }

        .btn-back {
            display: inline-block;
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

        @media(max-width: 576px) {
            .announcement-card {
                padding: 25px;
            }

            .announcement-card h1 {
                font-size: 23px;
            }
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

<div class="announcement-wrapper">

    <div class="announcement-card">

        @if($announcement->is_pinned)
            <span class="badge bg-success mb-3">
                Important Announcement
            </span>
        @endif

        <h1>{{ $announcement->title }}</h1>

        <small class="announcement-date">
            Posted: {{ $announcement->created_at->format('F d, Y') }}
        </small>

        <div class="announcement-content">
            {{ $announcement->content }}
        </div>

        <hr class="my-4">

        <a href="{{ route('customer.announcements') }}" class="btn-back">
            ← Back to Announcements
        </a>

    </div>

</div>

<footer>
    © {{ date('Y') }} Anchora Resort. All Rights Reserved.
</footer>

</body>
</html>
