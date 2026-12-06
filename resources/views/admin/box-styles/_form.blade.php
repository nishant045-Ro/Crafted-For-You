{{-- Shared create/edit form for box styles. --}}

<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Box style</h2>

            <div class="mt-5 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" required maxlength="60"
                               value="{{ old('name', $boxStyle->name) }}" placeholder="e.g. Rustic Kraft"
                               class="input @error('name') input-error @enderror">
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="material" class="label">Material</label>
                        <input type="text" name="material" id="material" maxlength="80"
                               value="{{ old('material', $boxStyle->material) }}" placeholder="e.g. Recycled cardboard"
                               class="input @error('material') input-error @enderror">
                        @error('material') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="slug" class="label">URL slug</label>
                    <input type="text" name="slug" id="slug" maxlength="70"
                           value="{{ old('slug', $boxStyle->slug) }}" class="input font-mono @error('slug') input-error @enderror">
                    <p class="hint">Leave empty to generate from the name.</p>
                    @error('slug') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="label">Description</label>
                    <textarea name="description" id="description" rows="3" maxlength="500"
                              class="input @error('description') input-error @enderror">{{ old('description', $boxStyle->description) }}</textarea>
                    @error('description') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Pricing &amp; order</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price_adjustment" class="label">Extra charge (Rs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price_adjustment" id="price_adjustment" step="0.01" min="0" required
                           value="{{ old('price_adjustment', $boxStyle->price_adjustment ?? 0) }}"
                           class="input @error('price_adjustment') input-error @enderror">
                    <p class="hint">Added on top of the box size price. Use 0 for no surcharge.</p>
                    @error('price_adjustment') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="label">Sort order <span class="text-rose-500">*</span></label>
                    <input type="number" name="sort_order" id="sort_order" min="0" max="999" required
                           value="{{ old('sort_order', $boxStyle->sort_order ?? 0) }}"
                           class="input @error('sort_order') input-error @enderror">
                    @error('sort_order') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Preview image</h2>

            @if ($boxStyle->image)
                <img src="{{ asset($boxStyle->image) }}" alt="{{ $boxStyle->name }}"
                     class="mt-4 aspect-[16/10] w-full rounded-2xl bg-parchment object-cover">
            @endif

            <div class="mt-4">
                <label for="image" class="label">Image path</label>
                <input type="text" name="image" id="image" maxlength="255"
                       value="{{ old('image', $boxStyle->image) }}"
                       placeholder="images/box-styles/rustic-kraft.svg"
                       class="input font-mono text-xs @error('image') input-error @enderror">
                @error('image') <p class="error">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="card space-y-4 p-6">
            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $boxStyle->is_active ?? true))
                       class="h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                <span class="text-sm text-bark-800">Active in the builder</span>
            </label>

            <button class="btn btn-primary w-full">{{ $boxStyle->exists ? 'Save changes' : 'Create box style' }}</button>
            <a href="{{ route('admin.box-styles.index') }}" class="btn btn-ghost w-full">Cancel</a>
        </section>
    </div>
</div>
