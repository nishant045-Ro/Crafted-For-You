@extends('layouts.app')

@section('title', __('Your profile'))

@section('content')
<div class="wrap py-10 sm:py-14">

    <p class="eyebrow">{{ __('Your account') }}</p>
    <h1 class="section-title mt-1">{{ __('Profile') }}</h1>
    <p class="mt-2 max-w-2xl text-sm text-bark-600">
        {{ __('Update the details we use for your orders and delivery updates.') }}
    </p>

    <div class="mt-8 grid max-w-3xl gap-6">
        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
        @include('profile.partials.delete-user-form')
    </div>

</div>
@endsection
