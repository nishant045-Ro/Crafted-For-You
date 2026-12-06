<x-guest-layout :title="__('Log in')">
    <p class="eyebrow">{{ __('Welcome back') }}</p>
    <h1 class="section-title mt-1">{{ __('Log in to your account') }}</h1>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
            <span class="text-sm text-bark-600">{{ __('Remember me') }}</span>
        </label>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            @if (Route::has('password.request'))
                <a class="link text-sm" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <p class="mt-6 border-t border-bark-100 pt-5 text-center text-sm text-bark-600">
        {{ __('New to Crafted For You?') }}
        <a class="link" href="{{ route('register') }}">{{ __('Create an account') }}</a>
    </p>
</x-guest-layout>
