@props(['rating' => 0, 'count' => null, 'size' => 'sm'])

@php
    $value = round((float) $rating, 1);
    $full = (int) floor($value);
    $half = ($value - $full) >= 0.5;
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-1.5']) }}>
    <div class="flex items-center gap-0.5" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            @if ($i <= $full)
                <svg class="{{ $size === 'lg' ? 'h-5 w-5' : 'h-3.5 w-3.5' }} text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                </svg>
            @elseif ($half && $i === $full + 1)
                <svg class="{{ $size === 'lg' ? 'h-5 w-5' : 'h-3.5 w-3.5' }} text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                    <defs>
                        <linearGradient id="half-star-{{ $id = uniqid() }}">
                            <stop offset="50%" stop-color="currentColor" />
                            <stop offset="50%" stop-color="#E7E0D5" />
                        </linearGradient>
                    </defs>
                    <path fill="url(#half-star-{{ $id }})" fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                </svg>
            @else
                <svg class="{{ $size === 'lg' ? 'h-5 w-5' : 'h-3.5 w-3.5' }} text-bark-200" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                </svg>
            @endif
        @endfor
    </div>

    @if (! is_null($count))
        <span class="text-xs text-bark-500">({{ $count }})</span>
    @endif

    <span class="sr-only">{{ $value }} out of 5 stars</span>
</div>
