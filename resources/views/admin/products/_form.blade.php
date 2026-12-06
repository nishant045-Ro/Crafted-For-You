{{-- Shared create/edit form for products. --}}

@php
    $isEdit = $product->exists;
@endphp

<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">

    {{-- ------------------------------ MAIN FIELDS ------------------------------ --}}
    <div class="space-y-6">

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Basics</h2>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="name" class="label">Product name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" required maxlength="150"
                           value="{{ old('name', $product->name) }}"
                           class="input @error('name') input-error @enderror">
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="sku" class="label">SKU <span class="text-rose-500">*</span></label>
                        <input type="text" name="sku" id="sku" required maxlength="40"
                               value="{{ old('sku', $product->sku) }}"
                               class="input font-mono @error('sku') input-error @enderror">
                        @error('sku') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="slug" class="label">URL slug</label>
                        <input type="text" name="slug" id="slug" maxlength="170"
                               value="{{ old('slug', $product->slug) }}"
                               class="input font-mono @error('slug') input-error @enderror">
                        <p class="hint">Leave empty to generate from the name.</p>
                        @error('slug') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="short_description" class="label">Short description</label>
                    <input type="text" name="short_description" id="short_description" maxlength="255"
                           value="{{ old('short_description', $product->short_description) }}"
                           class="input @error('short_description') input-error @enderror">
                    @error('short_description') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="label">Full description</label>
                    <textarea name="description" id="description" rows="6" maxlength="5000"
                              class="input @error('description') input-error @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Pricing &amp; stock</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="price" class="label">Price (Rs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required
                           value="{{ old('price', $product->price ?? 0) }}"
                           class="input @error('price') input-error @enderror">
                    @error('price') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sale_price" class="label">Sale price (Rs)</label>
                    <input type="number" name="sale_price" id="sale_price" step="0.01" min="0"
                           value="{{ old('sale_price', $product->sale_price) }}"
                           class="input @error('sale_price') input-error @enderror">
                    <p class="hint">Must be lower than the price.</p>
                    @error('sale_price') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stock" class="label">Stock <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" id="stock" min="0" required
                           value="{{ old('stock', $product->stock ?? 0) }}"
                           class="input @error('stock') input-error @enderror">
                    @error('stock') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="weight_grams" class="label">Weight (grams)</label>
                    <input type="number" name="weight_grams" id="weight_grams" min="0"
                           value="{{ old('weight_grams', $product->weight_grams) }}"
                           class="input @error('weight_grams') input-error @enderror">
                    @error('weight_grams') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lead_time_days" class="label">Lead time (days) <span class="text-rose-500">*</span></label>
                    <input type="number" name="lead_time_days" id="lead_time_days" min="0" max="60" required
                           value="{{ old('lead_time_days', $product->lead_time_days ?? 2) }}"
                           class="input @error('lead_time_days') input-error @enderror">
                    @error('lead_time_days') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="dimensions" class="label">Dimensions</label>
                    <input type="text" name="dimensions" id="dimensions" maxlength="60"
                           value="{{ old('dimensions', $product->dimensions) }}"
                           placeholder="e.g. 20 x 15 x 10 cm" class="input @error('dimensions') input-error @enderror">
                    @error('dimensions') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Placement</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="label">Category <span class="text-rose-500">*</span></label>
                    <select name="category_id" id="category_id" required
                            class="input @error('category_id') input-error @enderror">
                        <option value="">Choose a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="artisan_id" class="label">Artisan</label>
                    <select name="artisan_id" id="artisan_id" class="input @error('artisan_id') input-error @enderror">
                        <option value="">No artisan (house-made)</option>
                        @foreach ($artisans as $artisan)
                            <option value="{{ $artisan->id }}" @selected((int) old('artisan_id', $product->artisan_id) === $artisan->id)>
                                {{ $artisan->shop_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('artisan_id') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </div>

    {{-- -------------------------------- SIDEBAR ------------------------------- --}}
    <div class="space-y-6">

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Visibility</h2>

            <div class="mt-4 space-y-3">
                <label class="flex cursor-pointer items-start gap-3">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $product->is_active ?? true))
                           class="mt-0.5 h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                    <span>
                        <span class="block text-sm text-bark-800">Active</span>
                        <span class="block text-xs text-bark-500">Visible in the shop and builder</span>
                    </span>
                </label>

                <label class="flex cursor-pointer items-start gap-3">
                    <input type="checkbox" name="is_featured" value="1"
                           @checked(old('is_featured', $product->is_featured))
                           class="mt-0.5 h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                    <span>
                        <span class="block text-sm text-bark-800">Featured</span>
                        <span class="block text-xs text-bark-500">Show on the home page</span>
                    </span>
                </label>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Image</h2>

            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                     class="mt-4 aspect-square w-full rounded-2xl bg-parchment object-cover">
            @endif

            <div class="mt-4">
                <label for="image" class="label">Image path</label>
                <input type="text" name="image" id="image" maxlength="255"
                       value="{{ old('image', $product->image) }}"
                       placeholder="images/products/example.jpg" class="input font-mono text-xs @error('image') input-error @enderror">
                <p class="hint">Path relative to <code>public/</code>, e.g. <code>images/products/sandalwood-soy-candle.jpg</code>.</p>
                @error('image') <p class="error">{{ $message }}</p> @enderror
            </div>
        </section>

        {{-- Submit --}}
        <section class="card space-y-3 p-6">
            <button type="submit" class="btn btn-primary w-full">
                {{ $isEdit ? 'Save changes' : 'Create product' }}
            </button>

            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost w-full">Cancel</a>

            @if ($isEdit)
                <p class="pt-1 text-center text-xs text-bark-400">
                    Last updated {{ $product->updated_at->diffForHumans() }}
                </p>
            @endif
        </section>
    </div>
</div>
