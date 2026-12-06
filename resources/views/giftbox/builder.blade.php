@extends('layouts.app')

@section('title', 'Build a Personalized Gift Box — '.config('crafted.name'))
@section('description', 'Choose your handmade items, pick a box size and style, and add a personal message. We pack it by hand and deliver it.')

@section('content')

<section class="border-b border-bark-200/70 bg-parchment/50">
    <div class="wrap py-12">
        <p class="eyebrow">Gift box builder</p>
        <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">Build a gift box, your way</h1>
        <p class="mt-3 max-w-2xl text-bark-600">
            Pick your handmade items, choose a box size that fits, decide how it should look,
            and tell us the message to write inside. We handle the rest.
        </p>
    </div>
</section>

@php
    $builderData = [
        'sizes' => $boxSizes->map(fn ($s) => [
            'id' => $s->id, 'name' => $s->name, 'label' => $s->label,
            'base' => (float) $s->base_price, 'capacity' => (int) $s->capacity,
            'dimensions' => $s->dimensions, 'description' => $s->description,
        ])->values(),
        'styles' => $boxStyles->map(fn ($s) => [
            'id' => $s->id, 'name' => $s->name, 'description' => $s->description,
            'material' => $s->material, 'adj' => (float) $s->price_adjustment, 'image' => asset($s->image),
        ])->values(),
        'personalizations' => $personalizations->map(fn ($p) => [
            'id' => $p->id, 'name' => $p->name, 'description' => $p->description,
            'type' => $p->type, 'typeLabel' => $p->type_label,
            'price' => (float) $p->price, 'maxLength' => $p->max_length,
        ])->values(),
        'products' => $products->map(fn ($p) => [
            'id' => $p->id, 'name' => $p->name, 'price' => $p->current_price,
            'stock' => $p->stock, 'image' => asset($p->image),
            'category' => $p->category?->name, 'categorySlug' => $p->category?->slug,
        ])->values(),
        'initial' => [
            'size' => (int) $selectedSizeId,
            'style' => $selectedStyleId ? (int) $selectedStyleId : null,
            'personalization' => $selectedPersonalizationId ? (int) $selectedPersonalizationId : null,
            'contents' => collect($contents)->map(fn ($v, $k) => [(int) $k => (int) $v])->collapse()->all(),
        ],
    ];
@endphp

<div class="wrap py-10"
     x-data="giftBoxBuilder(@js($builderData))"
     @keydown.escape.window="reset()">

    <form method="POST" action="{{ route('giftbox.store') }}"
          x-ref="form"
          class="grid gap-10 lg:grid-cols-[1fr_23rem]">
        @csrf

        <div class="space-y-10">

            {{-- ============================ STEP 1: ITEMS ============================ --}}
            <section class="card p-6 sm:p-8">
                <header class="flex items-start gap-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-clay-600 font-display text-sm text-cream">1</span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-2xl text-bark-900">Choose your items</h2>
                        <p class="mt-1 text-sm text-bark-600">
                            Add as many handmade pieces as you like. How many fit depends on the box size you pick next.
                        </p>
                    </div>
                </header>

                {{-- Category pills + search --}}
                <div class="mt-6 flex flex-wrap items-center gap-2">
                    <button type="button" @click="filterCategory('all')"
                            class="chip transition"
                            :class="category === 'all'
                                ? 'bg-clay-600 text-cream'
                                : 'border border-bark-200 bg-white text-bark-700 hover:border-clay-300'">
                        All
                    </button>
                    @foreach ($categories as $categoryItem)
                        <button type="button" @click="filterCategory('{{ $categoryItem->slug }}')"
                                class="chip transition"
                                :class="category === '{{ $categoryItem->slug }}'
                                    ? 'bg-clay-600 text-cream'
                                    : 'border border-bark-200 bg-white text-bark-700 hover:border-clay-300'">
                            {{ $categoryItem->name }}
                        </button>
                    @endforeach

                    <div class="relative ml-auto w-full sm:w-56">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-bark-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input type="search" x-model="search" placeholder="Filter items"
                               class="input py-2 pl-9 text-sm">
                    </div>
                </div>

                {{-- Product grid --}}
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <template x-for="product in visibleProducts" :key="product.id">
                        <div class="flex items-center gap-3 rounded-2xl border p-3 transition"
                             :class="qty(product.id) > 0
                                 ? 'border-clay-400 bg-clay-50/60'
                                 : 'border-bark-200 bg-white hover:border-bark-300'">

                            <img :src="product.image" :alt="product.name" class="h-16 w-16 shrink-0 rounded-xl bg-parchment object-cover">

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-bark-900" x-text="product.name"></p>
                                <p class="mt-0.5 text-xs text-bark-500">
                                    <span x-text="product.category"></span> &middot;
                                    <span class="font-semibold text-clay-700" x-text="format(product.price)"></span>
                                </p>
                            </div>

                            <div class="flex shrink-0 items-center gap-1">
                                <button type="button" @click="decrement(product.id)"
                                        x-show="qty(product.id) > 0"
                                        class="grid h-8 w-8 place-items-center rounded-full border border-bark-300 text-bark-700 transition hover:border-clay-400 hover:text-clay-700"
                                        aria-label="Remove one">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                    </svg>
                                </button>

                                <span x-show="qty(product.id) > 0" x-text="qty(product.id)"
                                      class="w-7 text-center text-sm font-bold text-clay-700"></span>

                                <button type="button" @click="increment(product.id)"
                                        class="grid h-8 w-8 place-items-center rounded-full bg-clay-600 text-cream transition hover:bg-clay-700 disabled:opacity-40"
                                        :disabled="qty(product.id) >= Math.min(product.stock, 20)"
                                        aria-label="Add one">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <p x-show="visibleProducts.length === 0" class="mt-6 text-sm text-bark-500">
                    No items match that filter.
                </p>

                {{-- Hidden inputs, one per selected product --}}
                <template x-for="entry in Object.entries(contents)" :key="'input-' + entry[0]">
                    <input type="hidden" x-bind:name="'contents[' + entry[0] + ']'" x-bind:value="entry[1]">
                </template>
            </section>

            {{-- ============================ STEP 2: SIZE ============================ --}}
            <section class="card p-6 sm:p-8">
                <header class="flex items-start gap-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-clay-600 font-display text-sm text-cream">2</span>
                    <div>
                        <h2 class="font-display text-2xl text-bark-900">Pick a box size</h2>
                        <p class="mt-1 text-sm text-bark-600">The price below is the box itself. Your items are added on top.</p>
                    </div>
                </header>

                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <template x-for="size in sizes" :key="size.id">
                        <label class="relative cursor-pointer rounded-2xl border p-4 transition"
                               :class="sizeId === size.id
                                   ? 'border-clay-500 bg-clay-50 ring-2 ring-clay-500/25'
                                   : 'border-bark-200 bg-white hover:border-bark-300'">
                            <input type="radio" name="box_size_id" class="sr-only"
                                   :value="size.id" x-model.number="sizeId">

                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-display text-lg text-bark-900" x-text="size.name"></p>
                                    <p class="mt-0.5 text-xs font-medium text-clay-700" x-text="size.label"></p>
                                </div>
                                <span class="shrink-0 font-display text-lg text-clay-700" x-text="format(size.base)"></span>
                            </div>

                            <p class="mt-2 text-xs leading-relaxed text-bark-500" x-text="size.description"></p>
                            <p class="mt-2 text-[0.7rem] uppercase tracking-wider text-bark-400" x-text="size.dimensions"></p>

                            <span x-show="sizeId === size.id" x-cloak
                                  class="absolute right-3 top-3 grid h-5 w-5 place-items-center rounded-full bg-clay-600 text-cream">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                        </label>
                    </template>
                </div>
            </section>

            {{-- =========================== STEP 3: STYLE =========================== --}}
            <section class="card p-6 sm:p-8">
                <header class="flex items-start gap-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-clay-600 font-display text-sm text-cream">3</span>
                    <div>
                        <h2 class="font-display text-2xl text-bark-900">Choose the box style</h2>
                        <p class="mt-1 text-sm text-bark-600">How your gift should look when it arrives.</p>
                    </div>
                </header>

                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="style in styles" :key="style.id">
                        <label class="relative cursor-pointer overflow-hidden rounded-2xl border transition"
                               :class="styleId === style.id
                                   ? 'border-clay-500 bg-clay-50 ring-2 ring-clay-500/25'
                                   : 'border-bark-200 bg-white hover:border-bark-300'">
                            <input type="radio" name="box_style_id" class="sr-only"
                                   :value="style.id" x-model.number="styleId">

                            <img :src="style.image" :alt="style.name" class="aspect-[4/3] w-full bg-parchment object-cover">

                            <div class="p-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-semibold text-bark-900" x-text="style.name"></p>
                                    <span class="shrink-0 text-xs font-semibold text-clay-700"
                                          x-text="style.adj > 0 ? '+' + format(style.adj) : 'Included'"></span>
                                </div>
                                <p class="mt-1 text-xs text-bark-500" x-text="style.material"></p>
                            </div>

                            <span x-show="styleId === style.id" x-cloak
                                  class="absolute right-3 top-3 grid h-5 w-5 place-items-center rounded-full bg-clay-600 text-cream shadow-soft">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                        </label>
                    </template>
                </div>
            </section>

            {{-- ======================== STEP 4: PERSONALIZE ======================== --}}
            <section class="card p-6 sm:p-8">
                <header class="flex items-start gap-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-clay-600 font-display text-sm text-cream">4</span>
                    <div>
                        <h2 class="font-display text-2xl text-bark-900">Make it personal</h2>
                        <p class="mt-1 text-sm text-bark-600">Optional. This is the part they will remember.</p>
                    </div>
                </header>

                <div class="mt-6 space-y-4">
                    <template x-for="option in personalizations" :key="option.id">
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition"
                               :class="personalizationId === option.id
                                   ? 'border-clay-500 bg-clay-50 ring-2 ring-clay-500/25'
                                   : 'border-bark-200 bg-white hover:border-bark-300'">
                            <input type="radio" name="personalization_id" class="mt-1 h-4 w-4 border-bark-300 text-clay-600 focus:ring-clay-500"
                                   :value="option.id" x-model.number="personalizationId">

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-semibold text-bark-900" x-text="option.name"></p>
                                    <span class="chip shrink-0 bg-clay-100 text-clay-700"
                                          x-text="option.price > 0 ? '+' + format(option.price) : 'Free'"></span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-bark-500" x-text="option.description"></p>
                                <p class="mt-1 text-[0.7rem] uppercase tracking-wider text-bark-400" x-text="option.typeLabel"></p>
                            </div>
                        </label>
                    </template>

                    <p class="text-xs text-bark-500">
                        No personalization selected? That is fine. We will still include a blank kraft card.
                    </p>
                </div>

                {{-- Detail fields --}}
                <div class="mt-6 space-y-5 border-t border-bark-100 pt-6" x-show="personalizationId !== null" x-cloak>
                    @if ($personalizations->contains('type', 'name'))
                        <div>
                            <label for="recipient_name" class="label">Name to engrave</label>
                            <input type="text" name="recipient_name" id="recipient_name" x-model="recipientName"
                                   maxlength="100" placeholder="e.g. Aisha" class="input">
                        </div>
                    @endif

                    <div>
                        <label for="personalization_text" class="label">
                            Your message
                            <span class="font-normal text-bark-400">
                                (we will write it by hand)
                            </span>
                        </label>
                        <textarea name="personalization_text" id="personalization_text" rows="3"
                                  x-model="personalizationText"
                                  :maxlength="maxLength || 500"
                                  placeholder="Happy birthday! Wishing you a beautiful year ahead."
                                  class="input"></textarea>
                        <p class="mt-1.5 text-xs text-bark-500">
                            <span x-text="(personalizationText || '').length"></span>
                            <span x-show="maxLength">/<span x-text="maxLength"></span></span>
                            characters
                        </p>
                    </div>
                </div>

                <div class="mt-6 space-y-5 border-t border-bark-100 pt-6">
                    <div>
                        <label for="gift_message" class="label">Note for the delivery (optional)</label>
                        <input type="text" name="gift_message" id="gift_message" maxlength="500"
                               placeholder="e.g. Leave with the neighbour, ring the doorbell twice"
                               class="input">
                    </div>

                    <div>
                        <label for="notes" class="label">Anything our makers should know? (optional)</label>
                        <textarea name="notes" id="notes" rows="2" maxlength="500"
                                  placeholder="e.g. She is allergic to strong scents, please keep the candle unscented."
                                  class="input"></textarea>
                    </div>
                </div>
            </section>
        </div>

        {{-- ============================ SUMMARY PANEL ============================ --}}
        <aside class="lg:sticky lg:top-32 lg:self-start">
            <div class="card overflow-hidden">
                <div class="border-b border-bark-100 bg-parchment/50 px-6 py-5">
                    <h2 class="font-display text-xl text-bark-900">Your gift box</h2>
                    <p class="mt-1 text-xs text-bark-500" x-text="sizeName()"></p>
                </div>

                {{-- Capacity meter --}}
                <div class="border-b border-bark-100 px-6 py-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-bark-700">Items in box</span>
                        <span :class="overflow > 0 ? 'font-semibold text-rose-600' : 'text-bark-600'"
                              x-text="itemCount + ' / ' + capacity()"></span>
                    </div>

                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-bark-200">
                        <div class="h-full rounded-full transition-all duration-300"
                             :class="overflow > 0 ? 'bg-rose-500' : 'bg-clay-500'"
                             :style="`width: ${Math.min(100, capacity() ? (itemCount / capacity()) * 100 : 0)}%`"></div>
                    </div>

                    <p class="mt-2 text-xs" :class="overflow > 0 ? 'text-rose-600' : 'text-bark-500'">
                        <span x-show="overflow > 0" x-text="'This box is ' + overflow + ' item(s) too full. Choose a bigger size.'"></span>
                        <span x-show="overflow === 0 && itemCount === 0">Add at least one item to continue.</span>
                        <span x-show="overflow === 0 && itemCount > 0" x-text="'Fits nicely with ' + (capacity() - itemCount) + ' space(s) left.'"></span>
                    </p>
                </div>

                {{-- Selected items --}}
                <div class="max-h-64 overflow-y-auto px-6 py-4">
                    <template x-if="itemCount === 0">
                        <p class="py-6 text-center text-sm text-bark-400">No items picked yet.</p>
                    </template>

                    <ul class="space-y-3">
                        <template x-for="entry in Object.entries(contents)" :key="entry[0]">
                            <li class="flex items-center gap-3">
                                <img :src="productFor(entry[0])?.image" alt="" class="h-11 w-11 shrink-0 rounded-lg bg-parchment object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm text-bark-800" x-text="productFor(entry[0])?.name"></p>
                                    <p class="text-xs text-bark-500">
                                        <span x-text="entry[1]"></span> &times;
                                        <span x-text="format(productFor(entry[0])?.price || 0)"></span>
                                    </p>
                                </div>
                                <p class="shrink-0 text-sm font-semibold text-bark-800"
                                   x-text="format((productFor(entry[0])?.price || 0) * entry[1])"></p>
                            </li>
                        </template>
                    </ul>
                </div>

                {{-- Price breakdown --}}
                <div class="space-y-2 border-t border-bark-100 bg-parchment/30 px-6 py-5 text-sm">
                    <div class="flex justify-between text-bark-600">
                        <span>Box (<span x-text="sizeName()"></span>)</span>
                        <span x-text="format(sizeBase())"></span>
                    </div>
                    <div class="flex justify-between text-bark-600" x-show="styleAdj() > 0">
                        <span>Style: <span x-text="styleName()"></span></span>
                        <span x-text="format(styleAdj())"></span>
                    </div>
                    <div class="flex justify-between text-bark-600" x-show="personalizationPrice() > 0">
                        <span x-text="personalizationName()"></span>
                        <span x-text="format(personalizationPrice())"></span>
                    </div>
                    <div class="flex justify-between text-bark-600">
                        <span>Items (<span x-text="itemCount"></span>)</span>
                        <span x-text="format(itemsTotal())"></span>
                    </div>

                    <div class="!mt-4 flex items-center justify-between border-t border-bark-200 pt-4">
                        <span class="font-semibold text-bark-900">Box total</span>
                        <span class="font-display text-2xl text-clay-700" x-text="format(unitPrice())"></span>
                    </div>

                    <p class="text-right text-[0.7rem] text-bark-500">
                        Delivery calculated at checkout
                    </p>
                </div>

                {{-- Quantity + submit --}}
                <div class="space-y-3 border-t border-bark-100 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <label for="box_quantity" class="text-sm font-medium text-bark-700">How many boxes?</label>
                        <input type="number" name="quantity" id="box_quantity" x-model.number="quantity"
                               min="1" max="20" class="input w-24 py-2 text-center text-sm">
                    </div>

                    <button type="submit" class="btn btn-primary w-full" :disabled="!canSubmit()">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12A1.125 1.125 0 0 1 19.75 22H4.25a1.125 1.125 0 0 1-1.12-1.493l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        Add to cart
                    </button>

                    <button type="button" @click="reset()" class="btn btn-ghost btn-sm w-full"
                            x-show="itemCount > 0">
                        Clear selection
                    </button>

                    <p class="text-center text-xs text-bark-500">
                        Free delivery over {{ money(config('crafted.shipping.free_threshold')) }}
                    </p>
                </div>
            </div>
        </aside>
    </form>
</div>

@endsection

@push('scripts')
<script>
    function giftBoxBuilder(data) {
        return {
            sizes: data.sizes,
            styles: data.styles,
            personalizations: data.personalizations,
            products: data.products,

            sizeId: data.initial.size,
            styleId: data.initial.style,
            personalizationId: data.initial.personalization,
            contents: { ...data.initial.contents },
            quantity: 1,
            category: 'all',
            search: '',
            recipientName: '',
            personalizationText: '',

            /* ----------------------------- lookups ----------------------------- */
            productFor(id) {
                return this.products.find((p) => p.id === Number(id));
            },
            sizeRecord() {
                return this.sizes.find((s) => s.id === this.sizeId) || this.sizes[0];
            },
            styleRecord() {
                return this.styles.find((s) => s.id === this.styleId) || null;
            },
            personalizationRecord() {
                return this.personalizations.find((p) => p.id === this.personalizationId) || null;
            },

            /* ---------------------------- getters ----------------------------- */
            qty(id) {
                return this.contents[id] || 0;
            },
            get itemCount() {
                return Object.values(this.contents).reduce((sum, n) => sum + Number(n), 0);
            },
            capacity() {
                return this.sizeRecord()?.capacity || 0;
            },
            get overflow() {
                return Math.max(0, this.itemCount - this.capacity());
            },
            sizeBase() {
                return this.sizeRecord()?.base || 0;
            },
            styleAdj() {
                return this.styleRecord()?.adj || 0;
            },
            personalizationPrice() {
                return this.personalizationRecord()?.price || 0;
            },
            itemsTotal() {
                return Object.entries(this.contents).reduce((sum, [id, n]) => {
                    const product = this.productFor(id);
                    return sum + (product ? product.price * Number(n) : 0);
                }, 0);
            },
            get unitPrice() {
                return this.sizeBase() + this.styleAdj() + this.personalizationPrice() + this.itemsTotal;
            },
            get maxLength() {
                return this.personalizationRecord()?.maxLength || null;
            },
            get visibleProducts() {
                const term = this.search.trim().toLowerCase();
                return this.products.filter((product) => {
                    const matchesCategory = this.category === 'all' || product.categorySlug === this.category;
                    const matchesSearch = !term
                        || product.name.toLowerCase().includes(term)
                        || (product.category || '').toLowerCase().includes(term);
                    return matchesCategory && matchesSearch;
                });
            },
            canSubmit() {
                return this.itemCount > 0 && this.overflow === 0 && this.sizeId && this.quantity > 0;
            },

            /* ---------------------------- labels ---------------------------- */
            sizeName() {
                return this.sizeRecord()?.name || 'No box selected';
            },
            styleName() {
                return this.styleRecord()?.name || '';
            },
            personalizationName() {
                return this.personalizationRecord()?.name || '';
            },
            format(amount) {
                return 'Rs ' + Math.round(Number(amount) || 0).toLocaleString('en-US');
            },

            /* ---------------------------- actions ---------------------------- */
            increment(id) {
                const product = this.productFor(id);
                if (!product) return;
                const max = Math.min(product.stock, 20);
                if (this.qty(id) >= max) return;
                this.contents = { ...this.contents, [id]: this.qty(id) + 1 };
            },
            decrement(id) {
                const next = this.qty(id) - 1;
                const updated = { ...this.contents };
                if (next <= 0) {
                    delete updated[id];
                } else {
                    updated[id] = next;
                }
                this.contents = updated;
            },
            filterCategory(slug) {
                this.category = slug;
            },
            reset() {
                this.contents = {};
                this.search = '';
                this.category = 'all';
            },
        };
    }
</script>
@endpush
