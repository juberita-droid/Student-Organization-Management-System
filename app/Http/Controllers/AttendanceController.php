<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Activity;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display attendance records.
     */
    public function index()
    {
        $attendances = Attendance::with(['member', 'activity'])
            ->latest()
            ->paginate(10);

        return view('attendance.index', compact('attendances'));
    }

    /**
     * Show the form for creating attendance.
     */
    public function create()
    {
        $members = Member::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $activities = Activity::orderBy('activity_date', 'desc')
            ->orderBy('start_time')
            ->get();

        return view('attendance.create', compact('members', 'activities'));
    }

    /**
     * Store attendance record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'activity_id' => 'required|exists:activities,id',
            'status' => 'required|in:present,absent,late,excused',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after_or_equal:check_in',
        ]);

        $alreadyExists = Attendance::where('member_id', $validated['member_id'])
            ->where('activity_id', $validated['activity_id'])
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'member_id' => 'Attendance for this member and activity already exists.'
                ]);
        }

        Attendance::create($validated);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    /**
     * Display a specific attendance record.
     */
    public function show(Attendance $attendance)
    {
        $attendance->load(['member', 'activity']);

        return view('attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing attendance.
     */
    public function edit(Attendance $attendance)
    {
        $members = Member::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $activities = Activity::orderBy('activity_date', 'desc')
            ->orderBy('start_time')
            ->get();

        return view('attendance.edit', compact(
            'attendance',
            'members',
            'activities'
        ));
    }

    /**
     * Update attendance.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'activity_id' => 'required|exists:activities,id',
            'status' => 'required|in:present,absent,late,excused',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after_or_equal:check_in',
        ]);

        $alreadyExists = Attendance::where('member_id', $validated['member_id'])
            ->where('activity_id', $validated['activity_id'])
            ->where('id', '!=', $attendance->id)
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'member_id' => 'Attendance for this member and activity already exists.'
                ]);
        }

        $attendance->update($validated);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Delete attendance.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}
