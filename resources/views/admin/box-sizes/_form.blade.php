{{-- Shared create/edit form for box sizes. --}}

<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Box size</h2>

            <div class="mt-5 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" required maxlength="40"
                               value="{{ old('name', $boxSize->name) }}" placeholder="e.g. Petite"
                               class="input @error('name') input-error @enderror">
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="label" class="label">Short label</label>
                        <input type="text" name="label" id="label" maxlength="40"
                               value="{{ old('label', $boxSize->label) }}" placeholder="e.g. 3 items"
                               class="input @error('label') input-error @enderror">
                        @error('label') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="slug" class="label">URL slug</label>
                    <input type="text" name="slug" id="slug" maxlength="50"
                           value="{{ old('slug', $boxSize->slug) }}" class="input font-mono @error('slug') input-error @enderror">
                    <p class="hint">Leave empty to generate from the name.</p>
                    @error('slug') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="label">Description</label>
                    <textarea name="description" id="description" rows="3" maxlength="500"
                              class="input @error('description') input-error @enderror">{{ old('description', $boxSize->description) }}</textarea>
                    @error('description') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Capacity &amp; price</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="capacity" class="label">Capacity (items) <span class="text-rose-500">*</span></label>
                    <input type="number" name="capacity" id="capacity" min="1" max="50" required
                           value="{{ old('capacity', $boxSize->capacity ?? 3) }}"
                           class="input @error('capacity') input-error @enderror">
                    <p class="hint">Max product units a customer can pack.</p>
                    @error('capacity') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="base_price" class="label">Base price (Rs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="base_price" id="base_price" step="0.01" min="0" required
                           value="{{ old('base_price', $boxSize->base_price ?? 0) }}"
                           class="input @error('base_price') input-error @enderror">
                    @error('base_price') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="label">Sort order <span class="text-rose-500">*</span></label>
                    <input type="number" name="sort_order" id="sort_order" min="0" max="999" required
                           value="{{ old('sort_order', $boxSize->sort_order ?? 0) }}"
                           class="input @error('sort_order') input-error @enderror">
                    @error('sort_order') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="dimensions" class="label">Dimensions</label>
                <input type="text" name="dimensions" id="dimensions" maxlength="60"
                       value="{{ old('dimensions', $boxSize->dimensions) }}"
                       placeholder="e.g. 20 x 15 x 10 cm" class="input @error('dimensions') input-error @enderror">
                @error('dimensions') <p class="error">{{ $message }}</p> @enderror
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card space-y-4 p-6">
            <h2 class="font-display text-lg text-bark-900">Settings</h2>

            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $boxSize->is_active ?? true))
                       class="h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                <span class="text-sm text-bark-800">Active in the builder</span>
            </label>

            <button class="btn btn-primary w-full">{{ $boxSize->exists ? 'Save changes' : 'Create box size' }}</button>
            <a href="{{ route('admin.box-sizes.index') }}" class="btn btn-ghost w-full">Cancel</a>
        </section>
    </div>
</div>
