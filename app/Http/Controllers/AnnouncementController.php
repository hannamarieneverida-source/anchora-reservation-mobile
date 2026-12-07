<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    // ADMIN: Display all announcements
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    // ADMIN: Show create form
    public function create()
    {
        return view('announcements.form');
    }

    // ADMIN: Save new announcement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $validated['is_pinned'] = $request->boolean('is_pinned');

        Announcement::create($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    // ADMIN: Show edit form
    public function edit(Announcement $announcement)
    {
        return view('announcements.form', compact('announcement'));
    }

    // ADMIN: Update announcement
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $validated['is_pinned'] = $request->boolean('is_pinned');

        $announcement->update($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    // ADMIN: Delete announcement
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }

    // PUBLIC: Display all published announcements
    public function publicIndex()
    {
        $announcements = Announcement::where('status', 'published')
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(9);

        return view(
            'customer.announcements.index',
            compact('announcements')
        );
    }

    // PUBLIC: Display one announcement
    public function publicShow(Announcement $announcement)
    {
        abort_if($announcement->status !== 'published', 404);

        return view(
            'customer.announcements.show',
            compact('announcement')
        );
    }
}
