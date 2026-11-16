<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Member Directory
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Manage student organization members
                </p>
            </div>

            <a href="{{ route('members.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent
                      rounded-md font-semibold text-xs text-white uppercase tracking-widest
                      hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                + Add Member
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-5 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Total Members</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">
                        {{ $members->total() }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Active</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">
                        {{ \App\Models\Member::where('status', 'active')->count() }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Inactive</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">
                        {{ \App\Models\Member::where('status', 'inactive')->count() }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <p class="text-sm text-gray-500">Alumni</p>
                    <p class="text-2xl font-bold text-purple-600 mt-1">
                        {{ \App\Models\Member::where('status', 'alumni')->count() }}
                    </p>
                </div>

            </div>

            {{-- Member Table --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Members
                    </h3>
                    <p class="text-sm text-gray-500">
                        List of registered organization members
                    </p>
                </div>

                @if ($members->count() > 0)

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Student ID
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Name
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Course
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Year
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Status
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach ($members as $member)
                                    <tr class="hover:bg-gray-50">

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ $member->student_id }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $member->first_name }} {{ $member->last_name }}
                                            </div>

                                            @if ($member->email)
                                                <div class="text-xs text-gray-500">
                                                    {{ $member->email }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ $member->course }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            Year {{ $member->year_level }}
                                        </td>

                                        <td class="px-5 py-4">

                                            @if ($member->status === 'active')
                                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                                    Active
                                                </span>

                                            @elseif ($member->status === 'inactive')
                                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                                    Inactive
                                                </span>

                                            @else
                                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-700">
                                                    Alumni
                                                </span>
                                            @endif

                                        </td>

                                        <td class="px-5 py-4 text-right whitespace-nowrap">

                                            <a href="{{ route('members.show', $member) }}"
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium mr-3">
                                                View
                                            </a>

                                            <a href="{{ route('members.edit', $member) }}"
                                               class="text-indigo-600 hover:text-indigo-800 text-sm font-medium mr-3">
                                                Edit
                                            </a>

                                            <form action="{{ route('members.destroy', $member) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this member?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                    Delete
                                                </button>
                                            </form>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="px-5 py-4 border-t border-gray-200">
                        {{ $members->links() }}
                    </div>

                @else

                    <div class="px-5 py-12 text-center">
                        <h3 class="text-lg font-semibold text-gray-800">
                            No members found
                        </h3>

                        <p class="text-sm text-gray-500 mt-1 mb-4">
                            Start by adding your first organization member.
                        </p>

                        <a href="{{ route('members.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white
                                  rounded-md text-sm font-semibold hover:bg-indigo-700">
                            + Add First Member
                        </a>
                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>