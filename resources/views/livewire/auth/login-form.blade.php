<div class="min-h-[calc(100vh-80px)] flex items-center justify-center px-5 py-12">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg p-8">

        <div class="mb-8">
            <div class="mb-5 flex size-10 items-center justify-center rounded-lg bg-[#d6b779] text-[#172033]">
                <svg viewBox="0 0 24 24" width="21" height="21"
                    fill="none" stroke="currentColor" stroke-width="1.7"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                    <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                    <path d="M8 7h7M8 10h7"/>
                </svg>
            </div>

            <h1 class="text-2xl font-semibold text-gray-800">Sign in</h1>
            <p class="text-sm text-gray-500 mt-2">
                Welcome back. Enter your account details to continue.
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Email address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    autofocus
                    class="w-full border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400"
                    placeholder="you@example.com"
                >

                @error('email')
                    <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <a href="{{ route('password.request') }}"
                       class="text-sm text-gray-500 hover:text-gray-800">
                        Forgot password?
                    </a>
                </div>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400"
                    placeholder="Enter your password"
                >

                @error('password')
                    <p class="text-sm text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded border-gray-300 text-gray-700 focus:ring-gray-400"
                >
                Remember me
            </label>

            <button
                type="submit"
                class="w-full bg-gray-800 hover:bg-gray-700 text-white text-sm font-medium py-2.5 rounded-md transition-colors"
            >
                Sign in
            </button>
        </form>

        <div class="border-t border-gray-200 mt-7 pt-6 text-center">
            <p class="text-sm text-gray-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-gray-800 hover:underline">
                    Create an account
                </a>
            </p>
        </div>
    </div>
</div>
