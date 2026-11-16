<x-app-layout>

```
<x-slot name="header">
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Attendance
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Update the attendance record
        </p>
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                <p class="text-sm font-semibold text-red-700 mb-2">
                    Please fix the following errors:
                </p>

                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">

            {{-- Header --}}
            <div class="px-6 py-5 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">
                    Attendance Information
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Update the member, activity, status, or time details.
                </p>
            </div>

            {{-- Form --}}
            <form action="{{ route('attendance.update', $attendance) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="p-6 space-y-5">

                    {{-- Member --}}
                    <div>
                        <label for="member_id"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Member
                        </label>

                        <select id="member_id"
                                name="member_id"
                                required
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            <option value="">Select member</option>

                            @foreach ($members as $member)
                                <option value="{{ $member->id }}"
                                    {{ old('member_id', $attendance->member_id) == $member->id ? 'selected' : '' }}>
                                    {{ $member->first_name }} {{ $member->last_name }}
                                    — {{ $member->student_id }}
                                </option>
                            @endforeach

                        </select>

                        @error('member_id')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Activity --}}
                    <div>
                        <label for="activity_id"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Activity
                        </label>

                        <select id="activity_id"
                                name="activity_id"
                                required
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            <option value="">Select activity</option>

                            @foreach ($activities as $activity)
                                <option value="{{ $activity->id }}"
                                    {{ old('activity_id', $attendance->activity_id) == $activity->id ? 'selected' : '' }}>
                                    {{ $activity->title }}
                                    — {{ $activity->activity_date->format('M d, Y') }}
                                </option>
                            @endforeach

                        </select>

                        @error('activity_id')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Attendance Status
                        </label>

                        <select id="status"
                                name="status"
                                required
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            <option value="present"
                                {{ old('status', $attendance->status) === 'present' ? 'selected' : '' }}>
                                Present
                            </option>

                            <option value="absent"
                                {{ old('status', $attendance->status) === 'absent' ? 'selected' : '' }}>
                                Absent
                            </option>

                            <option value="late"
                                {{ old('status', $attendance->status) === 'late' ? 'selected' : '' }}>
                                Late
                            </option>

                            <option value="excused"
                                {{ old('status', $attendance->status) === 'excused' ? 'selected' : '' }}>
                                Excused
                            </option>

                        </select>

                        @error('status')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Check In / Check Out --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="check_in"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Check-In
                            </label>

                            <input type="time"
                                   id="check_in"
                                   name="check_in"
                                   value="{{ old('check_in', $attendance->check_in) }}"
                                   class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            @error('check_in')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="check_out"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Check-Out
                            </label>

                            <input type="time"
                                   id="check_out"
                                   name="check_out"
                                   value="{{ old('check_out', $attendance->check_out) }}"
                                   class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            @error('check_out')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                </div>

                {{-- Buttons --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">

                    <a href="{{ route('attendance.index') }}"
                       class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-md hover:bg-white transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                        Update Attendance
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>
```

</x-app-layout>
