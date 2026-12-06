<x-guest-layout :title="__('Verify email')">
    <p class="eyebrow">{{ __('Almost done') }}</p>
    <h1 class="section-title mt-1">{{ __('Verify your email address') }}</h1>
    <p class="mt-2 text-sm text-bark-600">
        {{ __('Thanks for signing up! Please confirm your email address by clicking the link we just sent you, so we can send order updates.') }}
    </p>

    @if (session('status') === 'verification-link-sent')
        <p class="mt-4 rounded-xl border border-leaf-200 bg-leaf-50 px-4 py-3 text-sm font-medium text-leaf-800">
            {{ __('A new verification link is on its way to your inbox.') }}
        </p>
    @endif

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-secondary-button>{{ __('Resend email') }}</x-secondary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link text-sm">{{ __('Log out') }}</button>
        </form>
    </div>
</x-guest-layout>
