<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            {{-- Logo / Header --}}
            <div class="text-center mb-7">

                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 shadow-sm">
                    <svg
                        class="h-7 w-7 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M12 14l9-5-9-5-9 5 9 5z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M5 12v5c3.5 2.7 10.5 2.7 14 0v-5"
                        />
                    </svg>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Student Organization
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Membership Management System
                </p>
            </div>

            {{-- Login Card --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">

                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Welcome Back
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Sign in to access your organization dashboard.
                    </p>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- General Error Message --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                        <p class="text-sm font-medium text-red-700">
                            Please check your login details.
                        </p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label
                            for="email"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Email Address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label
                                for="password"
                                class="block text-sm font-medium text-slate-700"
                            >
                                Password
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-xs font-medium text-indigo-600 hover:text-indigo-700"
                                >
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center">
                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                        >

                        <label
                            for="remember"
                            class="ml-2 text-sm text-slate-600"
                        >
                            Remember me
                        </label>
                    </div>

                    {{-- Login Button --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Sign In
                    </button>
                </form>

                {{-- Register --}}
                @if (Route::has('register'))
                    <div class="mt-6 border-t border-slate-100 pt-5 text-center">
                        <p class="text-sm text-slate-500">
                            Don't have an account?
                            <a
                                href="{{ route('register') }}"
                                class="font-semibold text-indigo-600 hover:text-indigo-700"
                            >
                                Create account
                            </a>
                        </p>
                    </div>
                @endif

            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                Student Organization Membership Management System
            </p>

        </div>
    </div>
</x-guest-layout>