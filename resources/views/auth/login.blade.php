<x-guest-layout>
    <!-- Logo & Header -->
    <div class="text-center mb-8">
        <a href="/">
            <img width="428" height="428" loading="lazy" src="{{ asset('assets/images/logos/logo-tab-browser.png') }}" class="w-16 h-16 object-contain mx-auto mb-4" alt="Zipzap Logo">
        </a>
        <h2 class="text-2xl font-black text-slate-900">Selamat Datang</h2>
        <p class="text-sm text-slate-500 font-medium">Silakan masuk ke akun Admin Anda</p>
    </div>

    <!-- Session Status -->
    <x-ui.auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-ui.input-label for="email" :value="__('Email')" />
            <x-ui.text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-ui.input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-ui.input-label for="password" :value="__('Password')" />

            <x-ui.text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-ui.input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-zipzap-red shadow-sm focus:ring-zipzap-red" name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-slate-600 hover:text-zipzap-red rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-zipzap-red" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-ui.primary-button class="ms-3">
                {{ __('Log in') }}
            </x-ui.primary-button>
        </div>
    </form>
</x-guest-layout>
