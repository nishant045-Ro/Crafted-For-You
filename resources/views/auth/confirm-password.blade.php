<x-guest-layout :title="__('Confirm password')">
    <p class="eyebrow">{{ __('One more step') }}</p>
    <h1 class="section-title mt-1">{{ __('Confirm your password') }}</h1>
    <p class="mt-2 text-sm text-bark-600">
        {{ __('This is a secure area. Please confirm your password before continuing.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex justify-end pt-1">
            <x-primary-button>{{ __('Confirm') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
