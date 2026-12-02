<?php

namespace App\Http\Controllers;

use App\Exceptions\DuplicateAttendanceException;
use App\Models\Attendance;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Display attendance records.
     */
    public function index()
    {
        $attendances = $this->attendanceService->paginate();

        return view('attendance.index', compact('attendances'));
    }

    /**
     * Show the form for creating attendance.
     */
    public function create()
    {
        ['members' => $members, 'activities' => $activities] = $this->attendanceService->formOptions();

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

        try {
            $this->attendanceService->create($validated);
        } catch (DuplicateAttendanceException $e) {
            return back()
                ->withInput()
                ->withErrors(['member_id' => $e->getMessage()]);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    /**
     * Display a specific attendance record.
     */
    public function show(Attendance $attendance)
    {
        $attendance = $this->attendanceService->withRelations($attendance);

        return view('attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing attendance.
     */
    public function edit(Attendance $attendance)
    {
        ['members' => $members, 'activities' => $activities] = $this->attendanceService->formOptions();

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

        try {
            $this->attendanceService->update($attendance, $validated);
        } catch (DuplicateAttendanceException $e) {
            return back()
                ->withInput()
                ->withErrors(['member_id' => $e->getMessage()]);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Delete attendance.
     */
    public function destroy(Attendance $attendance)
    {
        $this->attendanceService->delete($attendance);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}
