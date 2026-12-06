<x-guest-layout :title="__('Forgot password')">
    <p class="eyebrow">{{ __('Password help') }}</p>
    <h1 class="section-title mt-1">{{ __('Forgot your password?') }}</h1>
    <p class="mt-2 text-sm text-bark-600">
        {{ __('No problem. Tell us the email address on your account and we will send you a link to choose a new password.') }}
    </p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <a class="link text-sm" href="{{ route('login') }}">{{ __('Back to log in') }}</a>

            <x-primary-button>{{ __('Email reset link') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
