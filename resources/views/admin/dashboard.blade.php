<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Administrator Dashboard
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Overview and management of the student organization
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Members</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $memberCount }}</p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Activities</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $activityCount }}</p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Announcements</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $announcementCount }}</p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Attendance Records</p>
                    <p class="text-2xl font-bold text-purple-600 mt-1">{{ $attendanceCount }}</p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Registered Users</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $userCount }}</p>
                </div>

            </div>

            {{-- Administrative features --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Administrative Features</h3>
                    <p class="text-sm text-gray-500">
                        Signed in as {{ Auth::user()->name }}&nbsp;
                        <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">Admin</span>
                    </p>
                </div>

                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-3">
                    <a href="{{ route('members.index') }}"
                       class="px-4 py-3 text-sm font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                        Member Management
                    </a>
                    <a href="{{ route('activities.index') }}"
                       class="px-4 py-3 text-sm font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                        Activities
                    </a>
                    <a href="{{ route('announcements.index') }}"
                       class="px-4 py-3 text-sm font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                        Announcements
                    </a>
                    <a href="{{ route('attendance.index') }}"
                       class="px-4 py-3 text-sm font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                        Attendance
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-3 text-sm font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                        Users &amp; Roles
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
