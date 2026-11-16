<x-app-layout>

```
<x-slot name="header">
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Activity
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Update the organization activity information
        </p>
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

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

            {{-- Form Header --}}
            <div class="px-6 py-5 border-b border-gray-200">

                <h3 class="text-lg font-semibold text-gray-800">
                    Edit Activity Information
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Update the details below and save your changes.
                </p>

            </div>

            {{-- Form --}}
            <form action="{{ route('activities.update', $activity) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="p-6 space-y-5">

                    {{-- Title --}}
                    <div>

                        <label for="title"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Activity Title
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $activity->title) }}"
                               required
                               class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                        @error('title')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Description --}}
                    <div>

                        <label for="description"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('description', $activity->description) }}</textarea>

                        @error('description')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Date --}}
                    <div>

                        <label for="activity_date"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Activity Date
                        </label>

                        <input type="date"
                               id="activity_date"
                               name="activity_date"
                               value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}"
                               required
                               class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                        @error('activity_date')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Time --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Start Time --}}
                        <div>

                            <label for="start_time"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Start Time
                            </label>

                            <input type="time"
                                   id="start_time"
                                   name="start_time"
                                   value="{{ old('start_time', $activity->start_time ? \Carbon\Carbon::parse($activity->start_time)->format('H:i') : '') }}"
                                   class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            @error('start_time')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- End Time --}}
                        <div>

                            <label for="end_time"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                End Time
                            </label>

                            <input type="time"
                                   id="end_time"
                                   name="end_time"
                                   value="{{ old('end_time', $activity->end_time ? \Carbon\Carbon::parse($activity->end_time)->format('H:i') : '') }}"
                                   class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            @error('end_time')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                    {{-- Location --}}
                    <div>

                        <label for="location"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Location
                        </label>

                        <input type="text"
                               id="location"
                               name="location"
                               value="{{ old('location', $activity->location) }}"
                               placeholder="e.g. University Gymnasium"
                               class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                        @error('location')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div>

                        <label for="status"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Status
                        </label>

                        <select id="status"
                                name="status"
                                required
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                            <option value="upcoming"
                                {{ old('status', $activity->status) === 'upcoming' ? 'selected' : '' }}>
                                Upcoming
                            </option>

                            <option value="ongoing"
                                {{ old('status', $activity->status) === 'ongoing' ? 'selected' : '' }}>
                                Ongoing
                            </option>

                            <option value="completed"
                                {{ old('status', $activity->status) === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="cancelled"
                                {{ old('status', $activity->status) === 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>

                        </select>

                        @error('status')
                            <p class="mt-1 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

                {{-- Buttons --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">

                    <a href="{{ route('activities.index') }}"
                       class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-md hover:bg-white transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                        Update Activity
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>
```

</x-app-layout>
