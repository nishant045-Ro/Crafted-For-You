@extends('layouts.admin')

@section('title', 'Personalization Options')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Gift box builder</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Personalization</h1>
        <p class="mt-1.5 text-sm text-bark-500">
            What a customer can add to a gift box, e.g. a handwritten note or an embroidered name.
        </p>
    </div>

    <a href="{{ route('admin.personalizations.create') }}" class="btn btn-primary btn-sm">New option</a>
</div>

<div class="card mt-6 overflow-hidden">
    @if ($options->isEmpty())
        <p class="px-6 py-16 text-center text-sm text-bark-500">No personalization options yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="border-b border-bark-200 bg-parchment/40 text-xs uppercase tracking-wider text-bark-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Option</th>
                        <th class="px-5 py-3.5 font-semibold">Type</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Price</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Max length</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Used</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-bark-100">
                    @foreach ($options as $option)
                        <tr class="transition hover:bg-parchment/30">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.personalizations.edit', $option) }}"
                                   class="block font-medium text-bark-900 transition hover:text-clay-700">
                                    {{ $option->name }}
                                </a>
                                <p class="font-mono text-xs text-bark-400">{{ $option->slug }}</p>
                            </td>

                            <td class="px-5 py-3.5">
                                <span class="chip bg-bark-100 text-bark-600">{{ $option->type_label }}</span>
                            </td>

                            <td class="px-5 py-3.5 text-right text-bark-700">{{ money($option->price) }}</td>
                            <td class="px-5 py-3.5 text-right text-bark-500">{{ $option->max_length ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-right text-bark-700">{{ $option->cart_items_count }}</td>

                            <td class="px-5 py-3.5">
                                <span class="chip {{ $option->is_active ? 'bg-leaf-100 text-leaf-700' : 'bg-bark-100 text-bark-500' }}">
                                    {{ $option->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <form method="POST" action="{{ route('admin.personalizations.toggle', $option) }}">
                                        @csrf
                                        <button class="btn btn-ghost btn-xs">{{ $option->is_active ? 'Hide' : 'Show' }}</button>
                                    </form>

                                    <a href="{{ route('admin.personalizations.edit', $option) }}" class="btn btn-ghost btn-xs">Edit</a>

                                    <form method="POST" action="{{ route('admin.personalizations.destroy', $option) }}"
                                          onsubmit="return confirm('Delete this option?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-ghost btn-xs text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
