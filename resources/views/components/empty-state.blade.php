@props(['icon' => 'box', 'title', 'message' => null, 'action' => null, 'actionLabel' => null])

@php
    $icons = [
        'box' => 'M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16',
        'cart' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12A1.125 1.125 0 0 1 19.75 22H4.25a1.125 1.125 0 0 1-1.12-1.493l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z',
        'search' => 'm21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z',
        'orders' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12A1.125 1.125 0 0 1 19.75 22H4.25a1.125 1.125 0 0 1-1.12-1.493l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-3xl border border-dashed border-bark-300 bg-parchment/40 px-6 py-16 text-center']) }}>
    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white text-bark-400 shadow-soft">
        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$icon] ?? $icons['box'] }}" />
        </svg>
    </span>

    <h3 class="mt-5 font-display text-xl text-bark-900">{{ $title }}</h3>

    @if ($message)
        <p class="mt-2 max-w-md text-sm leading-relaxed text-bark-600">{{ $message }}</p>
    @endif

    @if ($action && $actionLabel)
        <a href="{{ $action }}" class="btn btn-primary mt-6">{{ $actionLabel }}</a>
    @endif
</div>
