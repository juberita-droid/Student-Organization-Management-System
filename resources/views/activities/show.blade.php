<x-app-layout>

```
<x-slot name="header">
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Activity Details
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            View organization activity information
        </p>
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">

            {{-- Header --}}
            <div class="px-6 py-5 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $activity->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Activity Information
                    </p>
                </div>

                {{-- Status --}}
                @if ($activity->status === 'upcoming')

                    <span class="inline-flex w-fit px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                        Upcoming
                    </span>

                @elseif ($activity->status === 'ongoing')

                    <span class="inline-flex w-fit px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                        Ongoing
                    </span>

                @elseif ($activity->status === 'completed')

                    <span class="inline-flex w-fit px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">
                        Completed
                    </span>

                @else

                    <span class="inline-flex w-fit px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                        Cancelled
                    </span>

                @endif

            </div>

            {{-- Details --}}
            <div class="p-6">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    {{-- Date --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">
                            Activity Date
                        </p>

                        <p class="text-sm font-medium text-gray-800 mt-1">
                            {{ $activity->activity_date->format('F d, Y') }}
                        </p>
                    </div>

                    {{-- Location --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">
                            Location
                        </p>

                        <p class="text-sm font-medium text-gray-800 mt-1">
                            {{ $activity->location ?: 'Not specified' }}
                        </p>
                    </div>

                    {{-- Start Time --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">
                            Start Time
                        </p>

                        <p class="text-sm font-medium text-gray-800 mt-1">
                            @if ($activity->start_time)
                                {{ \Carbon\Carbon::parse($activity->start_time)->format('h:i A') }}
                            @else
                                Not specified
                            @endif
                        </p>
                    </div>

                    {{-- End Time --}}
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">
                            End Time
                        </p>

                        <p class="text-sm font-medium text-gray-800 mt-1">
                            @if ($activity->end_time)
                                {{ \Carbon\Carbon::parse($activity->end_time)->format('h:i A') }}
                            @else
                                Not specified
                            @endif
                        </p>
                    </div>

                </div>

                {{-- Description --}}
                <div class="mt-6 pt-6 border-t border-gray-200">

                    <p class="text-xs font-medium text-gray-500 uppercase">
                        Description
                    </p>

                    <div class="mt-2 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $activity->description ?: 'No description provided.' }}
                    </div>

                </div>

            </div>

            {{-- Buttons --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <a href="{{ route('activities.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-md hover:bg-white transition text-center">
                    ← Back to Activities
                </a>

                <div class="flex items-center gap-2">

                    @can('admin')
                    <a href="{{ route('activities.edit', $activity) }}"
                       class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                        Edit Activity
                    </a>

                    <form action="{{ route('activities.destroy', $activity) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this activity?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-red-600 border border-red-200 rounded-md hover:bg-red-50 transition">
                            Delete
                        </button>

                    </form>
                    @endcan

                </div>

            </div>

        </div>

    </div>
</div>
```

</x-app-layout>
