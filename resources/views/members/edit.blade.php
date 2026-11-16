<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Member
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Update member information
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-md bg-red-50 border border-red-200 px-4 py-3">
                    <div class="font-semibold text-red-700 mb-2">
                        Please fix the following errors:
                    </div>

                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Member Information
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Update the information for
                        <span class="font-medium">
                            {{ $member->first_name }} {{ $member->last_name }}
                        </span>.
                    </p>
                </div>

                <form action="{{ route('members.update', $member) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="p-6 space-y-6">

                        {{-- Student ID --}}
                        <div>
                            <label for="student_id"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Student ID <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   id="student_id"
                                   name="student_id"
                                   value="{{ old('student_id', $member->student_id) }}"
                                   required
                                   class="w-full rounded-md border-gray-300 shadow-sm
                                          focus:border-indigo-500 focus:ring-indigo-500">

                            @error('student_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Name --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="first_name"
                                       class="block text-sm font-medium text-gray-700 mb-1">
                                    First Name <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="first_name"
                                       name="first_name"
                                       value="{{ old('first_name', $member->first_name) }}"
                                       required
                                       class="w-full rounded-md border-gray-300 shadow-sm
                                              focus:border-indigo-500 focus:ring-indigo-500">

                                @error('first_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="last_name"
                                       class="block text-sm font-medium text-gray-700 mb-1">
                                    Last Name <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="last_name"
                                       name="last_name"
                                       value="{{ old('last_name', $member->last_name) }}"
                                       required
                                       class="w-full rounded-md border-gray-300 shadow-sm
                                              focus:border-indigo-500 focus:ring-indigo-500">

                                @error('last_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Course + Year --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="course"
                                       class="block text-sm font-medium text-gray-700 mb-1">
                                    Course <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="course"
                                       name="course"
                                       value="{{ old('course', $member->course) }}"
                                       required
                                       class="w-full rounded-md border-gray-300 shadow-sm
                                              focus:border-indigo-500 focus:ring-indigo-500">

                                @error('course')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="year_level"
                                       class="block text-sm font-medium text-gray-700 mb-1">
                                    Year Level <span class="text-red-500">*</span>
                                </label>

                                <select id="year_level"
                                        name="year_level"
                                        required
                                        class="w-full rounded-md border-gray-300 shadow-sm
                                               focus:border-indigo-500 focus:ring-indigo-500">

                                    <option value="">Select year level</option>

                                    @for ($year = 1; $year <= 6; $year++)
                                        <option value="{{ $year }}"
                                            {{ old('year_level', $member->year_level) == $year ? 'selected' : '' }}>
                                            Year {{ $year }}
                                        </option>
                                    @endfor

                                </select>

                                @error('year_level')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Contact Information --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="email"
                                       class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                </label>

                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $member->email) }}"
                                       placeholder="student@example.com"
                                       class="w-full rounded-md border-gray-300 shadow-sm
                                              focus:border-indigo-500 focus:ring-indigo-500">

                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone"
                                       class="block text-sm font-medium text-gray-700 mb-1">
                                    Phone Number
                                </label>

                                <input type="text"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $member->phone) }}"
                                       placeholder="09XXXXXXXXX"
                                       class="w-full rounded-md border-gray-300 shadow-sm
                                              focus:border-indigo-500 focus:ring-indigo-500">

                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Status --}}
                        <div>
                            <label for="status"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Status <span class="text-red-500">*</span>
                            </label>

                            <select id="status"
                                    name="status"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm
                                           focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="active"
                                    {{ old('status', $member->status) === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive"
                                    {{ old('status', $member->status) === 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                                <option value="alumni"
                                    {{ old('status', $member->status) === 'alumni' ? 'selected' : '' }}>
                                    Alumni
                                </option>

                            </select>

                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200
                                flex items-center justify-end gap-3">

                        <a href="{{ route('members.index') }}"
                           class="px-4 py-2 text-sm font-medium text-gray-700
                                  bg-white border border-gray-300 rounded-md
                                  hover:bg-gray-50">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-5 py-2 text-sm font-semibold text-white
                                       bg-indigo-600 rounded-md hover:bg-indigo-700
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Update Member
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
