<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AnnouncementService;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function __construct(
        protected AnnouncementService $announcementService
    ) {}

    public function index(Request $request)
    {
        // Members only see published announcements; admins see everything.
        $announcements = $this->announcementService->paginateFor($request->user());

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

        $this->announcementService->create($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement added successfully.');
    }

    public function show(Request $request, Announcement $announcement)
    {
        // Members must not be able to open drafts/archived items by guessing the id.
        if (! $this->announcementService->isVisibleTo($announcement, $request->user())) {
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

        $this->announcementService->update($announcement, $validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->announcementService->delete($announcement);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }
}
