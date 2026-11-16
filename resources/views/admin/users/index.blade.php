<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Users &amp; Roles
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage registered users and assign roles (administrators only)
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Registered Users</h3>
                    <p class="text-sm text-gray-500">{{ $users->total() }} total</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Role</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Change Role</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($user->isAdmin())
                                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">Admin</span>
                                        @elseif ($user->isMember())
                                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Member</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">No role</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        @if (auth()->id() === $user->id)
                                            <span class="text-xs text-gray-500">You (cannot change your own role)</span>
                                        @else
                                            <form action="{{ route('admin.users.role', $user) }}" method="POST" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')

                                                <select name="role" class="rounded-md border-gray-300 text-sm">
                                                    <option value="member" @selected($user->isMember())>Member</option>
                                                    <option value="admin" @selected($user->isAdmin())>Admin</option>
                                                </select>

                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-medium text-indigo-600 border border-indigo-200 rounded-md hover:bg-indigo-50">
                                                    Save
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-5 py-4 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
