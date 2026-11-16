<x-app-layout>

<x-slot name="header">
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Attendance
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Manage member attendance records
        </p>
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Success Message --}}
        @if (session()->has('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <span class="font-semibold">Success:</span>
                        {{ session('success') }}
                    </div>

                    <button type="button"
                            onclick="this.parentElement.parentElement.remove()"
                            class="text-green-700 hover:text-green-900 font-bold">
                        ×
                    </button>
                </div>
            </div>
        @endif

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <h3 class="text-lg font-semibold text-gray-800">
                    Attendance Records
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Track attendance for organization activities.
                </p>
            </div>

            <a href="{{ route('attendance.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                + Record Attendance
            </a>

        </div>

        {{-- Attendance Table --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            @if ($attendances->count() > 0)

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Member
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Activity
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Date
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Status
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Check-In
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Check-Out
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach ($attendances as $attendance)

                                <tr class="hover:bg-gray-50">

                                    {{-- Member --}}
                                    <td class="px-5 py-4">

                                        @if ($attendance->member)

                                            <div class="font-medium text-gray-800">
                                                {{ $attendance->member->first_name }}
                                                {{ $attendance->member->last_name }}
                                            </div>

                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $attendance->member->student_id }}
                                            </div>

                                        @else

                                            <span class="text-gray-400">
                                                Member unavailable
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Activity --}}
                                    <td class="px-5 py-4">

                                        @if ($attendance->activity)

                                            <div class="font-medium text-gray-800">
                                                {{ $attendance->activity->title }}
                                            </div>

                                        @else

                                            <span class="text-gray-400">
                                                Activity unavailable
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Date --}}
                                    <td class="px-5 py-4 text-sm text-gray-600">

                                        @if ($attendance->activity && $attendance->activity->activity_date)
                                            {{ $attendance->activity->activity_date->format('M d, Y') }}
                                        @else
                                            —
                                        @endif

                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-4">

                                        @if ($attendance->status === 'present')

                                            <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                                Present
                                            </span>

                                        @elseif ($attendance->status === 'late')

                                            <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                                Late
                                            </span>

                                        @elseif ($attendance->status === 'excused')

                                            <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                                Excused
                                            </span>

                                        @else

                                            <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                                Absent
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Check In --}}
                                    <td class="px-5 py-4 text-sm text-gray-600">

                                        @if ($attendance->check_in)
                                            {{ \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') }}
                                        @else
                                            —
                                        @endif

                                    </td>

                                    {{-- Check Out --}}
                                    <td class="px-5 py-4 text-sm text-gray-600">

                                        @if ($attendance->check_out)
                                            {{ \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') }}
                                        @else
                                            —
                                        @endif

                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-5 py-4 text-right">

                                        <div class="flex justify-end items-center gap-2">

                                            <a href="{{ route('attendance.show', $attendance) }}"
                                               class="px-3 py-1.5 text-xs font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                                                View
                                            </a>

                                            <a href="{{ route('attendance.edit', $attendance) }}"
                                               class="px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50">
                                                Edit
                                            </a>

                                            <form action="{{ route('attendance.destroy', $attendance) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this attendance record?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-medium text-red-600 border border-red-200 rounded-md hover:bg-red-50">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                @if ($attendances->hasPages())
                    <div class="px-5 py-4 border-t border-gray-200">
                        {{ $attendances->links() }}
                    </div>
                @endif

            @else

                {{-- Empty State --}}
                <div class="px-6 py-12 text-center">

                    <div class="text-4xl mb-3">
                        📝
                    </div>

                    <h3 class="text-base font-semibold text-gray-800">
                        No attendance records yet
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Start by recording attendance for a member.
                    </p>

                    <a href="{{ route('attendance.create') }}"
                       class="inline-flex items-center mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                        + Record Attendance
                    </a>

                </div>

            @endif

        </div>

    </div>
</div>
```

</x-app-layout>
