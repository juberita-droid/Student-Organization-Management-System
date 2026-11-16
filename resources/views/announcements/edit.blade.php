<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Edit Announcement
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Update the announcement information.
            </p>
        </div>
    </x-slot>


<div class="py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-100 border border-red-200 px-4 py-3 text-red-800">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-6">

            <form action="{{ route('announcements.update', $announcement) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Announcement Title
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $announcement->title) }}"
                        required
                        maxlength="150"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Content
                    </label>

                    <textarea
                        id="content"
                        name="content"
                        rows="7"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('content', $announcement->content) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="draft" {{ old('status', $announcement->status) === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published" {{ old('status', $announcement->status) === 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                            <option value="archived" {{ old('status', $announcement->status) === 'archived' ? 'selected' : '' }}>
                                Archived
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="publish_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Publish Date
                        </label>

                        <input
                            type="date"
                            id="publish_date"
                            name="publish_date"
                            value="{{ old('publish_date', $announcement->publish_date?->format('Y-m-d')) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">

                    <a href="{{ route('announcements.show', $announcement) }}"
                       class="px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        ← Cancel
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
                    >
                        Update Announcement
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


</x-app-layout>
