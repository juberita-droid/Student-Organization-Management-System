
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Member Details
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    View organization member information
                </p>
            </div>

        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

                {{-- Member Header --}}
                <div class="px-6 py-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">

                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">
                                {{ $member->first_name }} {{ $member->last_name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Student ID: {{ $member->student_id }}
                            </p>
                        </div>

                        @if ($member->status === 'active')
                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                         bg-green-100 text-green-700">
                                Active
                            </span>
                        @elseif ($member->status === 'inactive')
                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                         bg-yellow-100 text-yellow-700">
                                Inactive
                            </span>
                        @else
                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                         bg-purple-100 text-purple-700">
                                Alumni
                            </span>
                        @endif

                    </div>
                </div>

                {{-- Member Information --}}
                <div class="p-6">

                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">
                        Personal Information
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-xs text-gray-500">First Name</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $member->first_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Last Name</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $member->last_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Student ID</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $member->student_id }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Course</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $member->course }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Year Level</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                Year {{ $member->year_level }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Status</p>
                            <p class="mt-1 text-sm font-medium text-gray-800 capitalize">
                                {{ $member->status }}
                            </p>
                        </div>

                    </div>

                    <div class="border-t border-gray-200 my-6"></div>

                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">
                        Contact Information
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $member->email ?: 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Phone</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $member->phone ?: 'Not provided' }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200
                            flex items-center justify-end gap-3">

                    <a href="{{ route('members.index') }}"
                       class="px-4 py-2 text-sm font-medium text-gray-700
                              bg-white border border-gray-300 rounded-md
                              hover:bg-gray-50">
                        Back
                    </a>

                    <a href="{{ route('members.edit', $member) }}"
                       class="px-4 py-2 text-sm font-semibold text-white
                              bg-indigo-600 rounded-md hover:bg-indigo-700">
                        Edit Member
                    </a>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>