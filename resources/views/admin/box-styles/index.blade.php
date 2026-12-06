@extends('layouts.admin')

@section('title', 'Box Styles')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Gift box builder</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Box styles</h1>
        <p class="mt-1.5 text-sm text-bark-500">The materials and finishes customers can choose from.</p>
    </div>

    <a href="{{ route('admin.box-styles.create') }}" class="btn btn-primary btn-sm">New box style</a>
</div>

<div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($boxStyles as $boxStyle)
        <div class="card overflow-hidden {{ $boxStyle->is_active ? '' : 'opacity-70' }}">
            <div class="aspect-[16/10] overflow-hidden bg-parchment">
                @if ($boxStyle->image)
                    <img src="{{ asset($boxStyle->image) }}" alt="{{ $boxStyle->name }}" class="h-full w-full object-cover">
                @endif
            </div>

            <div class="p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-display text-lg text-bark-900">{{ $boxStyle->name }}</p>
                        @if ($boxStyle->material)
                            <p class="text-xs text-bark-500">{{ $boxStyle->material }}</p>
                        @endif
                    </div>
                    <span class="chip shrink-0 {{ $boxStyle->is_active ? 'bg-leaf-100 text-leaf-700' : 'bg-bark-100 text-bark-500' }}">
                        {{ $boxStyle->is_active ? 'Active' : 'Hidden' }}
                    </span>
                </div>

                <p class="mt-2.5 line-clamp-2 text-sm text-bark-600">{{ $boxStyle->description }}</p>

                <dl class="mt-4 flex items-center justify-between border-t border-bark-100 pt-3.5 text-sm">
                    <div>
                        <dt class="text-xs text-bark-500">Extra charge</dt>
                        <dd class="font-semibold text-clay-700">
                            {{ $boxStyle->price_adjustment > 0 ? '+'.money($boxStyle->price_adjustment) : 'Included' }}
                        </dd>
                    </div>
                    <div class="text-right">
                        <dt class="text-xs text-bark-500">Used in carts</dt>
                        <dd class="font-semibold text-bark-800">{{ $boxStyle->cart_items_count }}</dd>
                    </div>
                </dl>

                <div class="mt-4 flex items-center gap-1">
                    <form method="POST" action="{{ route('admin.box-styles.toggle', $boxStyle) }}">
                        @csrf
                        <button class="btn btn-ghost btn-xs">{{ $boxStyle->is_active ? 'Hide' : 'Show' }}</button>
                    </form>

                    <a href="{{ route('admin.box-styles.edit', $boxStyle) }}" class="btn btn-ghost btn-xs">Edit</a>

                    <form method="POST" action="{{ route('admin.box-styles.destroy', $boxStyle) }}"
                          onsubmit="return confirm('Delete this box style?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-ghost btn-xs text-rose-600">Delete</button>
                    </form>

                    <span class="ml-auto text-[0.7rem] text-bark-400">#{{ $boxStyle->sort_order }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($boxStyles->isEmpty())
    <div class="card mt-6 px-6 py-16 text-center text-sm text-bark-500">
        No box styles yet. Add at least one so the gift box builder can run.
    </div>
@endif

@endsection
