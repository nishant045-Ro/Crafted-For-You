{{-- Shared create/edit form for personalization options. Expects $option. --}}

<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Option</h2>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="name" class="label">Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" required maxlength="80"
                           value="{{ old('name', $option->name) }}" placeholder="e.g. Handwritten note"
                           class="input @error('name') input-error @enderror">
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="label">URL slug</label>
                    <input type="text" name="slug" id="slug" maxlength="90"
                           value="{{ old('slug', $option->slug) }}" class="input font-mono @error('slug') input-error @enderror">
                    <p class="hint">Leave empty to generate from the name.</p>
                    @error('slug') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="label">Description</label>
                    <textarea name="description" id="description" rows="3" maxlength="500"
                              class="input @error('description') input-error @enderror">{{ old('description', $option->description) }}</textarea>
                    @error('description') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="type" class="label">Type <span class="text-rose-500">*</span></label>
                    <select name="type" id="type" required class="input @error('type') input-error @enderror">
                        @foreach ([
                            'message' => 'Message / note written by hand',
                            'name' => 'Name, embroidered or printed',
                            'photo' => 'Printed photograph',
                            'date' => 'Important date',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $option->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="hint">The builder only asks for text input, so pick a text-based type.</p>
                    @error('type') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Pricing &amp; order</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="label">Price (Rs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required
                           value="{{ old('price', $option->price ?? 0) }}"
                           class="input @error('price') input-error @enderror">
                    @error('price') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="label">Sort order <span class="text-rose-500">*</span></label>
                    <input type="number" name="sort_order" id="sort_order" min="0" max="999" required
                           value="{{ old('sort_order', $option->sort_order ?? 0) }}"
                           class="input @error('sort_order') input-error @enderror">
                    @error('sort_order') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="max_length" class="label">Max characters</label>
                    <input type="number" name="max_length" id="max_length" min="1" max="2000"
                           value="{{ old('max_length', $option->max_length) }}"
                           class="input @error('max_length') input-error @enderror">
                    <p class="hint">Leave empty for no limit. The builder uses this for its counter.</p>
                    @error('max_length') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card space-y-4 p-6">
            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $option->is_active ?? true))
                       class="h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                <span class="text-sm text-bark-800">Active in the builder</span>
            </label>

            <button class="btn btn-primary w-full">{{ $option->exists ? 'Save changes' : 'Create option' }}</button>
            <a href="{{ route('admin.personalizations.index') }}" class="btn btn-ghost w-full">Cancel</a>
        </section>
    </div>
</div>
