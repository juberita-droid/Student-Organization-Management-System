<x-app-layout>

```
<x-slot name="header">
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Attendance Details
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            View the complete attendance record
        </p>
    </div>
</x-app-layout>

<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">

            {{-- Header --}}
            <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Attendance Record
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Record #{{ $attendance->id }}
                    </p>
                </div>

                @php
                    $statusClasses = [
                        'present' => 'bg-green-100 text-green-700',
                        'absent' => 'bg-red-100 text-red-700',
                        'late' => 'bg-yellow-100 text-yellow-700',
                        'excused' => 'bg-blue-100 text-blue-700',
                    ];
                @endphp

                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                    {{ $statusClasses[$attendance->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst($attendance->status) }}
                </span>
            </div>

            {{-- Details --}}
            <div class="p-6">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    {{-- Member --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            Member
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-800">
                            {{ $attendance->member->first_name ?? 'N/A' }}
                            {{ $attendance->member->last_name ?? '' }}
                        </p>

                        @if ($attendance->member)
                            <p class="text-xs text-gray-500 mt-1">
                                Student ID:
                                {{ $attendance->member->student_id }}
                            </p>
                        @endif
                    </div>

                    {{-- Activity --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            Activity
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-800">
                            {{ $attendance->activity->title ?? 'N/A' }}
                        </p>

                        @if ($attendance->activity)
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $attendance->activity->activity_date->format('M d, Y') }}
                            </p>
                        @endif
                    </div>

                    {{-- Check-In --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            Check-In
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') : 'Not recorded' }}
                        </p>
                    </div>

                    {{-- Check-Out --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            Check-Out
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') : 'Not recorded' }}
                        </p>
                    </div>

                    {{-- Created --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            Recorded On
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $attendance->created_at->format('M d, Y h:i A') }}
                        </p>
                    </div>

                    {{-- Updated --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
                            Last Updated
                        </p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $attendance->updated_at->format('M d, Y h:i A') }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- Buttons --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">

                <a href="{{ route('attendance.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-md hover:bg-white transition">
                    Back to Attendance
                </a>

                <a href="{{ route('attendance.edit', $attendance) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                    Edit Attendance
                </a>

            </div>

        </div>

    </div>
</div>
```

</x-app-layout>
