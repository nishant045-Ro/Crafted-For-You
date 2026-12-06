{{-- Shared create/edit form for artisans. --}}

<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Workshop</h2>

            <div class="mt-5 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="shop_name" class="label">Shop name <span class="text-rose-500">*</span></label>
                        <input type="text" name="shop_name" id="shop_name" required maxlength="100"
                               value="{{ old('shop_name', $artisan->shop_name) }}"
                               class="input @error('shop_name') input-error @enderror">
                        @error('shop_name') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="name" class="label">Maker name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" required maxlength="100"
                               value="{{ old('name', $artisan->name) }}"
                               class="input @error('name') input-error @enderror">
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="slug" class="label">URL slug</label>
                    <input type="text" name="slug" id="slug" maxlength="120"
                           value="{{ old('slug', $artisan->slug) }}" class="input font-mono @error('slug') input-error @enderror">
                    <p class="hint">Leave empty to generate from the shop name.</p>
                    @error('slug') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="bio" class="label">About the maker</label>
                    <textarea name="bio" id="bio" rows="5" maxlength="2000"
                              class="input @error('bio') input-error @enderror">{{ old('bio', $artisan->bio) }}</textarea>
                    @error('bio') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Contact</h2>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="location" class="label">Location</label>
                    <input type="text" name="location" id="location" maxlength="80"
                           value="{{ old('location', $artisan->location) }}" placeholder="e.g. Bhaktapur"
                           class="input @error('location') input-error @enderror">
                    @error('location') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="label">Phone</label>
                    <input type="text" name="phone" id="phone" maxlength="20"
                           value="{{ old('phone', $artisan->phone) }}" placeholder="98XXXXXXXX"
                           class="input @error('phone') input-error @enderror">
                    @error('phone') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Photo</h2>

            @if ($artisan->photo)
                <img src="{{ asset($artisan->photo) }}" alt="{{ $artisan->shop_name }}"
                     class="mt-4 aspect-square w-full rounded-2xl bg-parchment object-cover">
            @endif

            <div class="mt-4">
                <label for="photo" class="label">Photo path</label>
                <input type="text" name="photo" id="photo" maxlength="255"
                       value="{{ old('photo', $artisan->photo) }}"
                       placeholder="images/artisans/sita-gurung.jpg"
                       class="input font-mono text-xs @error('photo') input-error @enderror">
                @error('photo') <p class="error">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="card space-y-4 p-6">
            <div>
                <label for="years_experience" class="label">Years of experience <span class="text-rose-500">*</span></label>
                <input type="number" name="years_experience" id="years_experience" min="0" max="80" required
                       value="{{ old('years_experience', $artisan->years_experience ?? 0) }}"
                       class="input @error('years_experience') input-error @enderror">
                @error('years_experience') <p class="error">{{ $message }}</p> @enderror
            </div>

            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_verified" value="1"
                       @checked(old('is_verified', $artisan->is_verified))
                       class="h-4 w-4 rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                <span class="text-sm text-bark-800">Verified maker</span>
            </label>

            <button class="btn btn-primary w-full">{{ $artisan->exists ? 'Save changes' : 'Create artisan' }}</button>
            <a href="{{ route('admin.artisans.index') }}" class="btn btn-ghost w-full">Cancel</a>
        </section>
    </div>
</div>
