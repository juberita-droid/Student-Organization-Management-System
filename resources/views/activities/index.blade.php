<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Activities
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                @can('admin')
                    Manage student organization activities
                @else
                    View the organization's activities
                @endcan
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

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Organization Activities
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        @can('admin')
                            Create and manage your organization's activities.
                        @else
                            Browse upcoming and past organization activities.
                        @endcan
                    </p>
                </div>

                @can('admin')
                <a href="{{ route('activities.create') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                    + Add Activity
                </a>
                @endcan

            </div>

            {{-- Activities Table --}}
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

                @if ($activities->count() > 0)

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Activity
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Date
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Time
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Location
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Status
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($activities as $activity)

                                    <tr class="hover:bg-gray-50">

                                        {{-- Activity --}}
                                        <td class="px-5 py-4">
                                            <div class="font-medium text-gray-800">
                                                {{ $activity->title }}
                                            </div>

                                            @if ($activity->description)
                                                <div class="text-xs text-gray-500 mt-1 max-w-xs truncate">
                                                    {{ $activity->description }}
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Date --}}
                                        <td class="px-5 py-4 text-sm text-gray-600">
                                            {{ $activity->activity_date->format('M d, Y') }}
                                        </td>

                                        {{-- Time --}}
                                        <td class="px-5 py-4 text-sm text-gray-600">
                                            @if ($activity->start_time)
                                                {{ \Carbon\Carbon::parse($activity->start_time)->format('h:i A') }}

                                                @if ($activity->end_time)
                                                    -
                                                    {{ \Carbon\Carbon::parse($activity->end_time)->format('h:i A') }}
                                                @endif
                                            @else
                                                <span class="text-gray-400">
                                                    Not set
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Location --}}
                                        <td class="px-5 py-4 text-sm text-gray-600">
                                            {{ $activity->location ?: 'Not set' }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-5 py-4">

                                            @if ($activity->status === 'upcoming')

                                                <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                                    Upcoming
                                                </span>

                                            @elseif ($activity->status === 'ongoing')

                                                <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                                    Ongoing
                                                </span>

                                            @elseif ($activity->status === 'completed')

                                                <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">
                                                    Completed
                                                </span>

                                            @else

                                                <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                                    Cancelled
                                                </span>

                                            @endif

                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-5 py-4 text-right">

                                            <div class="flex justify-end items-center gap-2">

                                                <a href="{{ route('activities.show', $activity) }}"
                                                   class="px-3 py-1.5 text-xs font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                                                    View
                                                </a>

                                                @can('admin')
                                                <a href="{{ route('activities.edit', $activity) }}"
                                                   class="px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50">
                                                    Edit
                                                </a>

                                                <form action="{{ route('activities.destroy', $activity) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this activity?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-1.5 text-xs font-medium text-red-600 border border-red-200 rounded-md hover:bg-red-50">
                                                        Delete
                                                    </button>

                                                </form>
                                                @endcan

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($activities->hasPages())
                        <div class="px-5 py-4 border-t border-gray-200">
                            {{ $activities->links() }}
                        </div>
                    @endif

                @else

                    {{-- Empty State --}}
                    <div class="px-6 py-12 text-center">

                        <div class="text-4xl mb-3">
                            📅
                        </div>

                        <h3 class="text-base font-semibold text-gray-800">
                            No activities yet
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            @can('admin')
                                Start by creating your first organization activity.
                            @else
                                Please check back later.
                            @endcan
                        </p>

                        @can('admin')
                        <a href="{{ route('activities.create') }}"
                           class="inline-flex items-center mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                            + Add Activity
                        </a>
                        @endcan

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>