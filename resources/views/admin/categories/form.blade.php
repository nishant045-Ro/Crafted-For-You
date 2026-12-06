@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'New Category')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            All categories
        </a>
        <h1 class="mt-2 font-display text-3xl text-bark-900">
            {{ $category->exists ? 'Edit category' : 'New category' }}
        </h1>
    </div>
</div>

<form method="POST"
      action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      class="mt-8 grid gap-6 lg:grid-cols-[1fr_20rem]">
    @csrf
    @if ($category->exists) @method('PUT') @endif

    <div class="space-y-6">
        <section class="card p-6">
            <div class="space-y-4">
                <div>
                    <label for="name" class="label">Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" required maxlength="80"
                           value="{{ old('name', $category->name) }}" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="label">URL slug</label>
                    <input type="text" name="slug" id="slug" maxlength="90"
                           value="{{ old('slug', $category->slug) }}"
                           class="input font-mono @error('slug') input-error @enderror">
                    <p class="hint">Leave empty to generate from the name.</p>
                    @error('slug') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="label">Description</label>
                    <textarea name="description" id="description" rows="4" maxlength="1000"
                              class="input @error('description') input-error @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Image</h2>

            @if ($category->image)
                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}"
                     class="mt-4 aspect-square w-full rounded-2xl bg-parchment object-cover">
            @endif

            <div class="mt-4">
                <label for="image" class="label">Image path</label>
                <input type="text" name="image" id="image" maxlength="255"
                       value="{{ old('image', $category->image) }}"
                       placeholder="images/categories/candles.jpg" class="input font-mono text-xs">
            </div>
        </section>

        <section class="card space-y-4 p-6">
            <div>
                <label for="sort_order" class="label">Sort order <span class="text-rose-500">*</span></label>
                <input type="number" name="sort_order" id="sort_order" min="0" max="999" required
                       value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                       class="input @error('sort_order') input-error @enderror">
                @error('sort_order') <p class="error">{{ $message }}</p> @enderror
            </div>

            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $category->is_active ?? true))
                       class="h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                <span class="text-sm text-bark-800">Active</span>
            </label>

            <button class="btn btn-primary w-full">{{ $category->exists ? 'Save changes' : 'Create category' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost w-full">Cancel</a>
        </section>
    </div>
</form>

@endsection
