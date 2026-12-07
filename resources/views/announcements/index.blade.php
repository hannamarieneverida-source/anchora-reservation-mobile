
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
            background: #f5f8f6;
            font-family: 'Poppins', sans-serif;
            color: #263b35;
        }

        .topbar {
            background: #164b40;
            color: white;
            padding: 18px 5%;
        }

        .topbar h4 {
            font-weight: 800;
            margin: 0;
        }

        .main-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            color: #164b40;
            font-weight: 800;
        }

        .announcement-card {
            background: white;
            border: 1px solid #e8efea;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
        }

        .announcement-title {
            color: #164b40;
            font-weight: 700;
        }

        .announcement-content {
            color: #697a72;
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .published {
            background: #e2f5e9;
            color: #198754;
        }

        .draft {
            background: #fff3cd;
            color: #856404;
        }

        .pinned {
            background: #e8efff;
            color: #3156a3;
        }

        .btn-create {
            background: #198754;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-create:hover {
            background: #146c43;
            color: white;
        }

        .btn-edit {
            background: #edf6f0;
            color: #164b40;
        }

        .btn-delete {
            background: #fff0f0;
            color: #dc3545;
        }

        .empty-state {
            background: white;
            border-radius: 12px;
            padding: 60px 20px;
            text-align: center;
            color: #82918b;
        }

        @media (max-width: 576px) {
            .topbar { padding: 14px 16px; }
            .topbar h4 { font-size: 15px; }
            .main-container { margin: 24px auto; padding: 0 12px; }
            .announcement-card { padding: 16px; }
            .announcement-card > .d-flex { flex-direction: column; }
            .announcement-card .d-flex.gap-2 { width: 100%; }
            .announcement-card form { flex: 1; }
            .announcement-card .btn { width: 100%; }
            .btn-create { display: inline-block; width: 100%; text-align: center; }
            .empty-state { padding: 36px 16px; }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h4>ANCHORA RESORT | ADMIN</h4>

        <a href="{{ route('customer.home') }}"
           class="btn btn-outline-light btn-sm">
            View Homepage
        </a>
    </div>
</header>

<main class="main-container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="page-title">Announcements</h2>
            <p class="text-muted small mb-0">
                Manage important updates and resort announcements.
            </p>
        </div>

        <a href="{{ route('announcements.create') }}" class="btn-create">
            + Add Announcement
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($announcements as $announcement)

        <div class="announcement-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div class="flex-grow-1">

                    <div class="d-flex gap-2 flex-wrap mb-2">
                        <span class="status {{ $announcement->status }}">
                            {{ ucfirst($announcement->status) }}
                        </span>

                        @if($announcement->is_pinned)
                            <span class="status pinned">Pinned</span>
                        @endif
                    </div>

                    <h5 class="announcement-title">
                        {{ $announcement->title }}
                    </h5>

                    <p class="announcement-content mb-2">
                        {{ $announcement->content }}
                    </p>

                    <small class="text-muted">
                        Created: {{ $announcement->created_at->format('F d, Y h:i A') }}
                    </small>

                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('announcements.edit', $announcement) }}"
                       class="btn btn-edit btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('announcements.destroy', $announcement) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this announcement?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete btn-sm">
                            Delete
                        </button>
                    </form>

                </div>

            </div>
        </div>

    @empty

        <div class="empty-state">
            <h5>No Announcements Yet</h5>
            <p class="small">Add your first resort announcement.</p>


        </div>

    @endforelse

    <div class="mt-4">
        {{ $announcements->links('pagination::bootstrap-5') }}
    </div>

    <a href="{{ route('reservations.index') }}"
       class="btn btn-outline-secondary btn-sm mt-3">
        Back to Admin Dashboard
    </a>

</main>

</body>
</html>
