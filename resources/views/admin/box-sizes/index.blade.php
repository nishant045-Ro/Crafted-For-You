@extends('layouts.admin')

@section('title', 'Box Sizes')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Gift box builder</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Box sizes</h1>
        <p class="mt-1.5 text-sm text-bark-500">
            The capacity of each size decides how many products a customer can fit in.
        </p>
    </div>

    <a href="{{ route('admin.box-sizes.create') }}" class="btn btn-primary btn-sm">New box size</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($boxSizes as $boxSize)
        <div class="card flex flex-col p-5 {{ $boxSize->is_active ? '' : 'opacity-70' }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="font-display text-xl text-bark-900">{{ $boxSize->name }}</p>
                    @if ($boxSize->label)
                        <p class="text-xs text-bark-500">{{ $boxSize->label }}</p>
                    @endif
                </div>
                <span class="chip {{ $boxSize->is_active ? 'bg-leaf-100 text-leaf-700' : 'bg-bark-100 text-bark-500' }}">
                    {{ $boxSize->is_active ? 'Active' : 'Hidden' }}
                </span>
            </div>

            <dl class="mt-4 space-y-1.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-bark-500">Capacity</dt>
                    <dd class="font-semibold text-bark-900">{{ $boxSize->capacity }} items</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-bark-500">Base price</dt>
                    <dd class="font-semibold text-clay-700">{{ money($boxSize->base_price) }}</dd>
                </div>
                @if ($boxSize->dimensions)
                    <div class="flex justify-between">
                        <dt class="text-bark-500">Size</dt>
                        <dd class="text-bark-700">{{ $boxSize->dimensions }}</dd>
                    </div>
                @endif
                <div class="flex justify-between">
                    <dt class="text-bark-500">Used in carts</dt>
                    <dd class="text-bark-700">{{ $boxSize->cart_items_count }}</dd>
                </div>
            </dl>

            <p class="mt-3 line-clamp-2 text-xs text-bark-500">{{ $boxSize->description }}</p>

            <div class="mt-auto flex items-center gap-1 pt-4">
                <form method="POST" action="{{ route('admin.box-sizes.toggle', $boxSize) }}">
                    @csrf
                    <button class="btn btn-ghost btn-xs">{{ $boxSize->is_active ? 'Hide' : 'Show' }}</button>
                </form>

                <a href="{{ route('admin.box-sizes.edit', $boxSize) }}" class="btn btn-ghost btn-xs">Edit</a>

                <form method="POST" action="{{ route('admin.box-sizes.destroy', $boxSize) }}"
                      onsubmit="return confirm('Delete this box size?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-ghost btn-xs text-rose-600">Delete</button>
                </form>

                <span class="ml-auto text-[0.7rem] text-bark-400">#{{ $boxSize->sort_order }}</span>
            </div>
        </div>
    @endforeach
</div>

@if ($boxSizes->isEmpty())
    <div class="card mt-6 px-6 py-16 text-center text-sm text-bark-500">
        No box sizes yet. Add at least one so the gift box builder can run.
    </div>
@endif

@endsection
