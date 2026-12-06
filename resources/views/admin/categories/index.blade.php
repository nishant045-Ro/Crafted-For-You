@extends('layouts.admin')

@section('title', 'Categories')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Catalogue</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Categories</h1>
        <p class="mt-1.5 text-sm text-bark-500">{{ $categories->count() }} categories</p>
    </div>

    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">New category</a>
</div>

<div class="card mt-6 overflow-hidden">
    @if ($categories->isEmpty())
        <p class="px-6 py-16 text-center text-sm text-bark-500">No categories yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="border-b border-bark-200 bg-parchment/40 text-xs uppercase tracking-wider text-bark-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Category</th>
                        <th class="px-5 py-3.5 font-semibold">Slug</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Products</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Order</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-bark-100">
                    @foreach ($categories as $category)
                        <tr class="transition hover:bg-parchment/30">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-parchment">
                                        @if ($category->image)
                                            <img src="{{ asset($category->image) }}" alt="" class="h-full w-full object-cover">
                                        @endif
                                    </span>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="block truncate font-medium text-bark-900 transition hover:text-clay-700">
                                            {{ $category->name }}
                                        </a>
                                        @if ($category->description)
                                            <p class="truncate text-xs text-bark-500">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3.5 font-mono text-xs text-bark-400">{{ $category->slug }}</td>
                            <td class="px-5 py-3.5 text-right text-bark-700">{{ $category->products_count }}</td>
                            <td class="px-5 py-3.5 text-right text-bark-700">{{ $category->sort_order }}</td>

                            <td class="px-5 py-3.5">
                                <span class="chip {{ $category->is_active ? 'bg-leaf-100 text-leaf-700' : 'bg-bark-100 text-bark-500' }}">
                                    {{ $category->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <form method="POST" action="{{ route('admin.categories.toggle', $category) }}">
                                        @csrf
                                        <button class="btn btn-ghost btn-xs">{{ $category->is_active ? 'Hide' : 'Show' }}</button>
                                    </form>

                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-ghost btn-xs">Edit</a>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          onsubmit="return confirm('Delete this category?')">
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
