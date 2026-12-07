
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Announcement Form | Anchora Resort</title>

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

        .form-container {
            max-width: 800px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            border: 1px solid #e8efea;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .page-title {
            color: #164b40;
            font-weight: 800;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #164b40;
        }

        .form-control, .form-select {
            font-size: 13px;
            padding: 12px;
            border-color: #dce6df;
        }

        .btn-save {
            background: #198754;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 7px;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-save:hover {
            background: #146c43;
            color: white;
        }

        @media(max-width: 576px) {
            .form-card {
                padding: 22px 17px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="container-fluid">
        <h4>ANCHORA RESORT | ADMIN</h4>
    </div>
</header>

<main class="form-container">

    <div class="mb-4">
        <h2 class="page-title">
            {{ isset($announcement) ? 'Edit Announcement' : 'Add Announcement' }}
        </h2>

        <p class="text-muted small">
            Enter the information for your resort announcement.
        </p>
    </div>

    <div class="form-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct these errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ isset($announcement)
                ? route('announcements.update', $announcement)
                : route('announcements.store') }}"
            method="POST">

            @csrf

            @if(isset($announcement))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Announcement Title</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $announcement->title ?? '') }}"
                       placeholder="Enter announcement title"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Announcement Details</label>

                <textarea name="content"
                          class="form-control"
                          rows="7"
                          placeholder="Write your announcement here..."
                          required>{{ old('content', $announcement->content ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Publication Status</label>

                <select name="status" class="form-select" required>
                    <option value="published"
                        {{ old('status', $announcement->status ?? 'published') === 'published' ? 'selected' : '' }}>
                        Published
                    </option>

                    <option value="draft"
                        {{ old('status', $announcement->status ?? '') === 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                </select>

                <small class="text-muted">
                    Published announcements appear on the customer homepage.
                </small>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox"
                       name="is_pinned"
                       value="1"
                       class="form-check-input"
                       id="is_pinned"
                       {{ old('is_pinned', $announcement->is_pinned ?? false) ? 'checked' : '' }}>

                <label class="form-check-label" for="is_pinned">
                    Pin this announcement at the top
                </label>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                <button type="submit" class="btn-save">
                    {{ isset($announcement) ? 'Update Announcement' : 'Save Announcement' }}
                </button>

                <a href="{{ route('announcements.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</main>

</body>
</html>
