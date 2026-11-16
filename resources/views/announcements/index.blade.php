<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Announcements
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    @can('admin')
                        Manage organization announcements and updates.
                    @else
                        Latest published announcements and updates.
                    @endcan
                </p>
            </div>


        @can('admin')
        <a href="{{ route('announcements.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
            + Add Announcement
        </a>
        @endcan
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-100 border border-green-200 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($announcements->count())
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                    Title
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                    Publish Date
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($announcements as $announcement)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ $announcement->title }}
                                        </div>

                                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                            {{ \Illuminate\Support\Str::limit($announcement->content, 80) }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                        {{ $announcement->publish_date ? $announcement->publish_date->format('M d, Y') : 'Not set' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($announcement->status === 'published')
                                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                                Published
                                            </span>
                                        @elseif ($announcement->status === 'draft')
                                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                                Draft
                                            </span>
                                        @else
                                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                                Archived
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                        <div class="flex justify-end items-center gap-2">
                                            <a href="{{ route('announcements.show', $announcement) }}"
                                               class="px-3 py-1.5 rounded-md bg-blue-100 text-blue-700 hover:bg-blue-200 font-medium">
                                                View
                                            </a>

                                            @can('admin')
                                            <a href="{{ route('announcements.edit', $announcement) }}"
                                               class="px-3 py-1.5 rounded-md bg-yellow-100 text-yellow-700 hover:bg-yellow-200 font-medium">
                                                Edit
                                            </a>

                                            <form action="{{ route('announcements.destroy', $announcement) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-md bg-red-100 text-red-700 hover:bg-red-200 font-medium">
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

                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $announcements->links() }}
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-10 text-center">
                <div class="text-4xl mb-3">📢</div>

                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    No announcements yet
                </h3>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    @can('admin')
                        Create your first announcement to keep members informed.
                    @else
                        Please check back later.
                    @endcan
                </p>

                @can('admin')
                <a href="{{ route('announcements.create') }}"
                   class="inline-flex mt-5 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700 transition">
                    Create Announcement
                </a>
                @endcan
            </div>
        @endif

    </div>
</div>


</x-app-layout>
