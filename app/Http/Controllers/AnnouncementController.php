<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::query();

        // Members only see published announcements; admins see everything.
        if (! $request->user()->isAdmin()) {
            $query->where('status', 'published');
        }

        $announcements = $query->latest('publish_date')
            ->latest()
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'nullable|date',
        ]);

        Announcement::create($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement added successfully.');
    }

    public function show(Request $request, Announcement $announcement)
    {
        // Members must not be able to open drafts/archived items by guessing the id.
        if (! $request->user()->isAdmin() && $announcement->status !== 'published') {
            abort(404);
        }

        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'nullable|date',
        ]);

        $announcement->update($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }
}
