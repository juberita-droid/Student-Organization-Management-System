<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Services\MemberService;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct(
        protected MemberService $memberService
    ) {}

    /**
     * Display all members.
     */
    public function index()
    {
        $members = $this->memberService->paginate();

        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a new member.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:members,student_id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'course' => 'required|string|max:100',
            'year_level' => 'required|integer|min:1|max:6',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:active,inactive,alumni',
        ]);

        $this->memberService->create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member added successfully.');
    }

    /**
     * Display a specific member.
     */
    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing a member.
     */
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    /**
     * Update a member.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:members,student_id,' . $member->id,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'course' => 'required|string|max:100',
            'year_level' => 'required|integer|min:1|max:6',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:active,inactive,alumni',
        ]);

        $this->memberService->update($member, $validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    /**
     * Delete a member.
     */
    public function destroy(Member $member)
    {
        $this->memberService->delete($member);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
