<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Announcement Details
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                View the full announcement information.
            </p>
        </div>
    </x-slot>


<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-start justify-between gap-4">

                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $announcement->title }}
                        </h3>

                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        </p>
                    </div>

                    <div>
                        @if ($announcement->status === 'published')
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                Published
                            </span>
                        @elseif ($announcement->status === 'draft')
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                Draft
                            </span>
                        @else
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                Archived
                            </span>
                        @endif
                    </div>

                </div>
            </div>

            <div class="p-6 space-y-6">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        Publish Date
                    </p>

                    <p class="mt-1 text-gray-900 dark:text-gray-100">
                        {{ $announcement->publish_date ? $announcement->publish_date->format('F d, Y') : 'Not set' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        Announcement Content
                    </p>

                    <div class="mt-3 rounded-lg bg-gray-50 dark:bg-gray-700 p-5">
                        <p class="text-gray-700 dark:text-gray-200 whitespace-pre-line leading-relaxed">
                            {{ $announcement->content }}
                        </p>
                    </div>
                </div>

            </div>

            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between">

                    <a href="{{ route('announcements.index') }}"
                       class="px-4 py-2 rounded-md border border-gray-300 dark:border-gray-500 text-gray-700 dark:text-gray-200 text-sm font-medium hover:bg-white dark:hover:bg-gray-600 transition">
                        ← Back
                    </a>

                    <div class="flex items-center gap-2">

                        @can('admin')
                        <a href="{{ route('announcements.edit', $announcement) }}"
                           class="px-4 py-2 rounded-md bg-yellow-500 text-white text-sm font-semibold hover:bg-yellow-600 transition">
                            Edit
                        </a>

                        <form action="{{ route('announcements.destroy', $announcement) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                                Delete
                            </button>
                        </form>
                        @endcan

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>


</x-app-layout>
