<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Member Dashboard
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Welcome, {{ Auth::user()->name }}
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Latest published announcements --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Latest Announcements</h3>
                        <a href="{{ route('announcements.index') }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">View all</a>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($announcements as $announcement)
                            <a href="{{ route('announcements.show', $announcement) }}" class="block px-5 py-4 hover:bg-gray-50">
                                <div class="text-sm font-medium text-gray-900">{{ $announcement->title }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $announcement->publish_date ? $announcement->publish_date->format('M d, Y') : 'No date' }}
                                </div>
                            </a>
                        @empty
                            <p class="px-5 py-6 text-sm text-gray-500">No published announcements yet.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Upcoming activities --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Upcoming Activities</h3>
                        <a href="{{ route('activities.index') }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">View all</a>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($activities as $activity)
                            <a href="{{ route('activities.show', $activity) }}" class="block px-5 py-4 hover:bg-gray-50">
                                <div class="text-sm font-medium text-gray-900">{{ $activity->title }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $activity->activity_date->format('M d, Y') }}
                                    @if ($activity->location) &middot; {{ $activity->location }} @endif
                                </div>
                            </a>
                        @empty
                            <p class="px-5 py-6 text-sm text-gray-500">No upcoming activities.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-sm text-gray-600">
                    You are signed in as <span class="font-medium text-gray-900">{{ Auth::user()->email }}</span>&nbsp;
                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Member</span>
                </p>
                <a href="{{ route('profile.edit') }}"
                   class="px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50 text-center">
                    My Profile
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
