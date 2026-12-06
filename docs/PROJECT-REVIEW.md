# Crafted For You — Project Review & Improvement Plan

**Reviewed:** December 2026
**Scope:** Laravel 12 storefront + admin panel, 190 files / ~10,600 lines, 67 automated tests
**Verdict:** A strong, genuinely original sixth-semester project. The gift-box builder, server-side pricing and order workflow are the right things to be proud of. The main risks are a few real checkout bugs (now fixed), simulated payments presented as real, and a UI that is already good but still relies on illustration placeholders instead of product photography.

---

## TL;DR (Nepali)

- Project **ramro cha** — gift box builder, server-side pricing, order workflow ra admin panel sabai solid chan.
- **Checkout ko payment method bug** bhetiyo (form le `0/1/2` pathauthyo, backend le `cod/esewa/khalti` khojthyo) — **fix gariye ko cha**.
- **Admin le order cancel garda stock restore hudaina thiyo** — **fix gariye ko cha**.
- **`/admin` nai kholidaina thiyo** — `public/admin/` ma euta purano Bootstrap template le Laravel route shadow gareko thiyo. Template `public/` bata hataye pachhi admin panel ramrari khulcha.
- **Shop ko "minimum price" filter** sale price lai ignore garthyo — **fix gariye ko cha**.
- **4 new regression tests** thapiye — total **67 tests pass**.
- UI aajhai "attractive" banauna: **real product photos** ✅ (43 photos add gariye), **better typography (Fraunces/Playfair + Inter/Manrope)**, **scroll reveal + micro-interactions**, **testimonials/reviews**, **cart drawer**, **sticky mobile CTA**, **free-shipping progress bar**.
- Presentation ko lagi: gift box builder lai centre ma rakhera **5–6 minute demo script** practice garnus. Viva ma "price tampering kasari rokchhau?" ra "stock consistency kasari maintain garchhau?" sodhne chances high chan — answers tala cha.

---

## 1. Scorecard

| Area | Score | Comment |
| --- | --- | --- |
| Originality / problem fit | 9 / 10 | A configurable gift box is a much better fit for a handmade business than a generic product grid. |
| Feature completeness | 8.5 / 10 | Browse → build → cart → checkout → track → admin is a complete loop. |
| Code quality | 8 / 10 | Clear controllers, form requests, service class, scopes and relationships. Some unused imports and dead variables. |
| Security | 7.5 / 10 | Good authorization, CSRF, validation and escaped output. Simulated payments and a text-path image field need attention. |
| UI / UX | 8 / 10 | Cohesive design system and thoughtful copy. Needs real imagery, stronger typography and more motion/social proof to feel premium. |
| Testing | 8.5 / 10 | 67 tests and 239 assertions is excellent for this level. Add browser tests for the checkout form itself. |
| Documentation | 9 / 10 | The PDF/HTML documentation, diagrams and slides are well above average. |
| Demo readiness | 7.5 / 10 | Checkout was broken before this review. Rehearse the flow and reset the database before the defence. |

---

## 2. What is already strong (say this in the viva)

1. **The core idea is differentiated.** Most e-commerce projects are a product list plus a cart. This one has a composition problem: a box = size + style + contents + personalization, with capacity and price rules.
2. **Pricing is server-authoritative.** `GiftBoxService` recalculates everything. The browser is only a preview. This is the single best technical talking point in the project.
3. **The order model is a workflow, not a status field.** `pending → crafting → packed → shipped → delivered` plus `cancelled`, with allowed transitions and an audit trail in `order_status_histories`.
4. **Guest carts merge into customer carts on login**, including gift-box contents. That is a subtle feature most student projects skip.
5. **Admin CRUD is complete** for products, categories, artisans, box sizes, box styles, personalization options and orders, with soft deletes and restore.
6. **Validation lives in form requests**, not in controllers. `StoreGiftBoxRequest` even re-checks capacity and personalization length server-side.
7. **The design system is cohesive.** Cream/kraft/terracotta, serif headings, custom buttons, badges, cards, empty states and flash messages all share one language.
8. **Tests are meaningful**, not placeholder. They cover authorization, stock changes, order cancellation, guest cart merge, the builder and admin flows.

---

## 3. Bugs found and fixed in this review

| # | Severity | Where | Problem | Status |
| --- | --- | --- | --- | --- |
| 1 | **P0 — checkout broken** | `resources/views/checkout/index.blade.php` | Payment radios submitted `0`, `1`, `2` because the array was numerically keyed, but `PlaceOrderRequest` only accepts `cod`, `esewa`, `khalti`. Every real checkout failed validation. | **Fixed** — array is now keyed by the payment slug. |
| 2 | P1 — stock leak | `app/Http/Controllers/Admin/OrderController.php` | Customer cancellation restored stock; admin cancellation did not. Stock disappeared permanently when the shop cancelled an order. | **Fixed** — `Order::restoreStock()` is now shared by both paths. |
| 3 | P1 — wrong filter | `app/Http/Controllers/ShopController.php` | `min_price` matched the list price and let **any** product with a sale price through, even if its effective price was below the minimum. | **Fixed** — compares `sale_price` when present, otherwise `price`. |
| 4 | P2 — dead UI state | `resources/views/checkout/index.blade.php` | Address card highlight used a plain `onchange` handler, which writes to `window`, not the Alpine component. The selected card never updated. | **Fixed** — radios now use `x-model.number`. |
| 5 | P2 — test gap | `tests/Feature/CheckoutTest.php` | Tests posted `payment_method` directly, so they never caught the broken form. | **Fixed** — added a test that asserts the rendered radio values. |
| 6 | P2 — honesty | `CheckoutController` | eSewa/Khalti orders are marked `paid` immediately with a generated transaction id. No gateway is called. | **Open** — either integrate a sandbox or label the UI "Demo payment". |
| 7 | P2 — race condition | `CheckoutController`, `CartController` | Stock is checked and decremented in separate steps. Two simultaneous checkouts can oversell the last item. | **Open** — use a transaction + `lockForUpdate()` or an atomic `decrement` guarded by `where('stock', '>=', $qty)`. |
| 8 | P2 — admin usability | `resources/views/admin/products/_form.blade.php` | Product image is a free-text path such as `images/products/x.svg`. A non-technical admin cannot add a product. | **Open** — add a file upload with preview (store on the `public` disk). |
| 9 | P3 — data integrity | `database/migrations/..._create_carts_table.php` | No unique index on `user_id` or `session_id`. `firstOrCreate` can create duplicate carts under concurrent requests. | **Open** — add unique indexes (with care for the nullable columns). |
| 10 | P3 — noise | `HomeController`, `ShopController` | `$priceBounds` and `stats['boxes']` are computed but never used. | **Open** — remove or use them. |
| 11 | P3 — style | whole `app/` | `vendor/bin/pint --test` reports 30 files, mostly unused imports and spacing. | **Open** — run `vendor/bin/pint` once, then keep it in CI. |
| 12 | P3 — docs vs code | `package.json` | The documentation says Tailwind 4, but the build uses Tailwind 3 via PostCSS; `@tailwindcss/vite` is installed but unused. | **Open** — either migrate fully to Tailwind 4 or update the docs and remove the unused package. |
| 13 | **P0 — admin unreachable** | `public/admin/` | A downloaded "Dark Bootstrap Admin" template lived in `public/admin/`, so the web server served `public/admin/index.html` instead of the Laravel `/admin` route. The entire custom admin panel was invisible in a browser. | **Fixed** — the unused template was moved to `_unused-templates/` outside `public/`. |

All fixes are covered by tests. Current suite: **67 passed, 239 assertions**.

### 3.1 Visual polish applied in the same pass

| Change | Where | Why |
| --- | --- | --- |
| **Real product photography** (26 images) | `public/images/products/*.jpg`, `ProductSeeder` | SVG illustrations do not sell a physical product. Every catalogue item now has a photo. |
| **Real category, artisan and hero photography** (17 images) | `public/images/{categories,artisans,brand}`, seeders, `home.blade.php` | Makes the storefront feel like a real brand instead of a wireframe. |
| **Custom 404 page** | `resources/views/errors/404.blade.php` | Replaces the default Laravel dark error screen with an on-brand page and useful links. |
| **Missing brand assets** | `public/images/brand/logo.svg`, `favicon.svg` | The admin layout referenced both files, but they did not exist (broken logo and favicon). |
| **Favicon** | `layouts/app.blade.php`, `layouts/guest.blade.php` | Now points at the small favicon instead of the 1200×800 hero illustration. |
| **Image credits** | `docs/IMAGE-CREDITS.md` | Documents the Pexels source of every photo, which matters for academic honesty. |

All photos are free Pexels stock images used as demo placeholders. Replace them with your own product photos before a real launch — the filenames and seeder paths are already set up so a straight overwrite is enough.

---

## 4. The "very attractive UI" upgrade blueprint

The current UI is already clean and consistent. To move from "good student project" to "this looks like a real brand", focus on **imagery, typography, motion and social proof** — in that order.

### 4.1 Visual identity

| Change | Why it matters | Effort |
| --- | --- | --- |
| Replace Georgia with a real display face: **Fraunces**, **Playfair Display** or **DM Serif Display** | Georgia is a safe fallback, but a real serif instantly looks designed. Pair with **Inter**, **Manrope** or **Plus Jakarta Sans** for body text. | 1–2 hours |
| Self-host the fonts in `public/fonts` and declare `@font-face` | The demo may run without internet. Self-hosting also avoids a flash of fallback text. | 1 hour |
| Add a consistent 4/8-point spacing rhythm | The current pages are close; a strict scale makes everything feel calmer. | 2 hours |
| Add one accent gradient (clay → amber) and use it only on primary CTAs and highlights | Too many gradients look cheap; one signature gradient looks intentional. | 1 hour |
| Use real photography for products, artisans and the hero | **This is the single biggest visual upgrade.** SVG illustrations are charming but they do not sell a physical product. | **Done** — 26 product, 9 category, 6 artisan, hero and process photos added from Pexels (see `docs/IMAGE-CREDITS.md`). |

**Photography sources:** Unsplash, Pexels, or AI-generated images. Keep a consistent aspect ratio (4:5 or 1:1), warm natural light, and a neutral background. Add `loading="lazy"` and explicit `width`/`height` to avoid layout shift.

### 4.2 Home page, section by section

1. **Hero**
   - Full-bleed lifestyle image on the right (or as a background with a cream gradient overlay).
   - Add two floating cards: "4.9/5 from 120 gifters" and "Packed by hand in Lalitpur".
   - Add a subtle animated gradient blob behind the headline.
   - Keep the current headline — it is good. Add a small "Free delivery over Rs 5,000" pill under the CTAs.
   - Add a trust row: `Secure checkout · Handmade in Nepal · Delivery in 2–5 days`.

2. **Trust strip** (new, directly under the hero)
   - Four small items with icons: `Verified artisans`, `Plastic-free packaging`, `Free delivery over Rs 5,000`, `Support local makers`.
   - A thin marquee of artisan shop names also works well and adds motion.

3. **Categories**
   - Use real category photos and a consistent 4:5 crop.
   - Add a hover overlay with the category name and item count.
   - Consider a horizontal scroll on mobile instead of a tall grid.

4. **Gift-box builder teaser**
   - This is the signature feature — give it the most dramatic treatment.
   - Show a 3-step visual: "Pick items → Choose box → Add a message" with small product thumbnails.
   - Add a "from Rs 400 + items" price anchor and a "Build yours in 2 minutes" microcopy.

5. **Featured products**
   - Add a "Quick view" button on hover (modal with image, price, short description and add-to-cart).
   - Add a wishlist heart (localStorage is enough for a project).
   - Show a small "Only 3 left" urgency badge where stock is low.

6. **How it works**
   - Keep the four steps, but use real photos or a short looping video instead of the SVG.
   - Add connector lines/arrows between steps.

7. **Artisans**
   - Use portraits, not illustrations.
   - Add a short quote from each maker ("I have been weaving for 18 years").
   - Add a "Meet all makers" CTA.

8. **Testimonials** (new)
   - Three cards with a name, location, star rating and a short quote.
   - This is the cheapest way to add social proof and fill the page with warmth.

9. **Instagram / gallery strip** (new)
   - Six square images with a hover overlay. Link to `#` for the project.
   - Makes the brand feel alive.

10. **Final CTA**
    - Keep the clay panel, but add a real photo or a gift-box illustration and a stronger headline.
    - Add a secondary "Talk to us" link (mailto or WhatsApp).

11. **Footer**
    - Add a newsletter input with a success message (store the email in a `newsletter_subscribers` table if you want it to be real).
    - Add payment method icons (eSewa, Khalti, COD) and social icons.
    - Add a "Made in Nepal" badge.

### 4.3 Shop and product page

- **Filters:** show active filters as removable chips above the grid. Replace the "minimum price" select with a dual-range slider if you have time. Add a "Clear all" link.
- **Sort:** keep the select, but style it as a pill.
- **Grid:** add a subtle stagger animation when products load.
- **Product card:** add a hover overlay with "View details" and a wishlist heart. Keep the image zoom.
- **Product page:** add a thumbnail gallery (3–4 images), a sticky "Add to cart" bar on mobile, a delivery estimate ("Order today, delivered by ..."), and a "You may also like" row.
- **Empty states:** the current empty state is good; add a "Clear filters" button and a link to the gift-box builder.

### 4.4 Cart and checkout

- **Cart drawer:** a slide-over panel that opens when "Add to cart" is clicked. It reduces friction and feels modern. Keep the full cart page as a fallback.
- **Free-shipping progress bar:** show how much more the customer needs to spend. Example:

```blade
@php
    $threshold = (float) config('crafted.shipping.free_threshold');
    $progress = $threshold > 0 ? min(100, ($cart->subtotal / $threshold) * 100) : 100;
@endphp

<div class="mt-3">
    <div class="h-2 overflow-hidden rounded-full bg-bark-200">
        <div class="h-full rounded-full bg-clay-500 transition-all duration-500"
             style="width: {{ $progress }}%"></div>
    </div>
    <p class="mt-1.5 text-xs text-bark-500">
        @if ($cart->subtotal >= $threshold)
            You unlocked free delivery.
        @else
            Add {{ money($threshold - $cart->subtotal) }} more for free delivery.
        @endif
    </p>
</div>
```

- **Checkout:** use a 3-step progress indicator (Cart → Delivery → Payment). Show a summary that stays visible. Add inline validation messages under each field.
- **Order success:** a small confetti burst and a "What happens next" timeline. This is memorable in a demo.

### 4.5 Micro-interactions and motion

Add motion sparingly, and respect `prefers-reduced-motion`.

```css
/* resources/css/app.css */
@media (prefers-reduced-motion: no-preference) {
    [data-reveal] {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    [data-reveal].is-visible {
        opacity: 1;
        transform: none;
    }
}
```

```js
// resources/js/app.js
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

document.querySelectorAll('[data-reveal]').forEach((el) => observer.observe(el));
```

Then add `data-reveal` to section headings and cards. Keep the stagger subtle (e.g., `style="transition-delay: {{ $loop->index * 60 }}ms"`).

Other cheap wins:

- Button hover: a soft lift and a slight shine sweep.
- Navbar: add a shadow and a slightly more opaque background after scrolling.
- Cards: `hover:-translate-y-1` is already there; add a border colour change.
- Images: a blur-up placeholder or a subtle zoom on hover.
- Page transitions: the View Transitions API (progressive enhancement) gives a polished feel in Chrome.

### 4.6 Admin panel

- Add a real chart (Chart.js or ApexCharts) for revenue and orders; the current CSS bar chart is fine but limited.
- Add a date-range filter and a "This month / Last 30 days" toggle.
- Add CSV export for orders and products.
- Add bulk actions (activate, deactivate, delete).
- Add an image upload with drag-and-drop and a preview.
- Add an activity log ("Admin X changed order Y from pending to crafting").
- Add empty states and skeleton loaders for tables.

### 4.7 Tools and libraries that fit this stack

| Need | Suggestion |
| --- | --- |
| Fonts | Fraunces / Playfair Display + Inter / Manrope (self-hosted) |
| Icons | Lucide (already using Heroicons-style SVGs; pick one set and stay consistent) |
| Motion | CSS transitions + IntersectionObserver; GSAP only if you want a hero timeline |
| Carousel | Swiper (testimonials, Instagram strip) |
| Charts | Chart.js or ApexCharts |
| Confetti | `canvas-confetti` |
| Image zoom | `medium-zoom` or a small CSS transform |
| Toasts | Keep the current flash messages; add Alpine transitions |

---

## 5. Features that would impress an evaluator

Pick **two or three**, not all of them. Depth beats breadth.

1. **Product reviews and ratings.** The `products` table already has `rating_avg` and `rating_count`; add a `reviews` table, a "Write a review" form on delivered orders, and moderation in the admin panel. This turns the empty rating UI into a real feature.
2. **Coupon codes.** The `orders.discount` column already exists. Add a `coupons` table, a promo field in the cart, and server-side validation (percentage/fixed, minimum spend, expiry, usage limit).
3. **Wishlist.** A `wishlists` table or a localStorage list. Add a heart on product cards and a wishlist page.
4. **Real eSewa/Khalti sandbox.** Integrate the sandbox, verify the signature, and update `payment_status` only after a successful callback. This is the most impressive "real world" addition.
5. **Email notifications.** Order confirmation, status updates and a password reset. Use Mailtrap for the demo and show the inbox.
6. **Invoice PDF.** Generate a PDF invoice with `barryvdh/laravel-dompdf` from the order page.
7. **Delivery tracking number.** Add a `tracking_number` field and show it on the order timeline.
8. **Artisan dashboard.** Let an artisan log in and see their products and orders. This fits the "support local makers" story.
9. **Search suggestions.** A small JSON endpoint that returns product names and categories as the user types.
10. **Nepali / English localization.** Add `lang/ne` and a language switcher. Even a partial translation shows maturity.
11. **PWA / offline.** A manifest and a service worker make the store installable. Nice for a demo, but optional.
12. **Analytics.** Track product views and "add to cart" events, then show "most viewed" in the admin dashboard.

---

## 6. Security and robustness checklist

- [x] CSRF protection on all POST/PATCH/DELETE forms.
- [x] Authorization: `auth` + `admin` middleware, ownership checks on orders and addresses.
- [x] Form request validation for every write path.
- [x] Mass-assignment protection via `$fillable`.
- [x] Escaped Blade output (no raw user HTML).
- [x] Password hashing and Breeze rate limiting on login.
- [ ] Stock updates inside a transaction with row locks (prevents overselling).
- [ ] Unique indexes on `carts.user_id` and `carts.session_id`.
- [ ] Real payment verification, or a clear "demo payment" label.
- [ ] Uploaded image validation (MIME, size, dimensions) if you add file uploads.
- [ ] `APP_DEBUG=false` and a strong `APP_KEY` in any deployed demo.
- [ ] Security headers (CSP, `X-Frame-Options`, `Referrer-Policy`) via middleware.
- [ ] Throttle cart/checkout endpoints to prevent abuse.
- [ ] `noindex` on admin pages and a `robots.txt`.

---

## 7. Performance checklist

- [ ] Add `withCount('products')` on the home page instead of `$category->products()->count()` inside the loop (removes 6 queries).
- [ ] Cache the navigation categories and footer categories (`Cache::remember`).
- [ ] Avoid creating a cart row for every visitor on every page; only create it when something is added.
- [ ] Add indexes for `products.is_active`, `orders.status`, `cart_items.cart_id` (some already exist).
- [ ] Use `select()` to fetch only the columns a page needs.
- [ ] Compress and resize product images (WebP, max 1200px).
- [ ] Add `loading="lazy"` and explicit dimensions to all images (mostly done).
- [ ] Run `php artisan config:cache`, `route:cache` and `view:cache` for the demo (then clear them while developing).
- [ ] Consider `php artisan optimize` before the presentation.

---

## 8. Code quality and DevOps

- Run `vendor/bin/pint` and commit the result. Add it to a pre-commit hook or CI.
- Add **Larastan** (`phpstan/larastan`) at level 5. It will catch type errors and dead code.
- Add a **GitHub Actions** workflow that runs `composer install`, `npm ci`, `npm run build` and `php artisan test` on every push. A green badge in the README looks professional.
- Add **Laravel Dusk** or Pest browser tests for the real checkout flow (the bug in section 3 would have been caught).
- Extract order placement into a service or action class (`PlaceOrder`) to keep the controller thin.
- Use events/listeners for order confirmation emails and admin notifications.
- Add `declare(strict_types=1)` and return types to new code.
- Add factories for every model, not only `User`.
- Consider a `Money` value object instead of floats for prices (the current `decimal:2` casts are fine for a project, but a value object is a good talking point).

---

## 9. Demo and viva playbook

### 6-minute demo script

1. **Home (45s).** "This is a marketplace for handmade gifts. The differentiator is the gift-box builder — you are not buying a fixed box."
2. **Shop (45s).** Filter by category and price. Point out that the filter uses the price the customer actually pays.
3. **Product (30s).** Show the artisan story and the "add this inside a gift box" link.
4. **Gift-box builder (2 min).** This is the star. Add items, show the capacity meter turn red when the box is too full, change the box size, pick a style, add a message, and point out that the total updates live. Then say: "The browser is only a preview; the server recalculates every price."
5. **Cart and checkout (45s).** Show the free-shipping progress, choose an address, choose a payment method, place the order.
6. **Order timeline (30s).** Show the status history and the gift-box snapshot.
7. **Admin (45s).** Dashboard stats, move the order from pending to crafting, show the audit trail, and show the low-stock list.
8. **Close (15s).** "The project solves configuration, trustworthy pricing, production visibility and an audit trail — the four things a handmade gift business actually needs."

### Likely viva questions

**Q: How do you stop a customer from changing the price in the browser?**
A: The browser only displays an estimate. On submit, `GiftBoxService::build()` loads the box size, style, personalization and products from the database and recalculates the unit price. The posted price is never read.

**Q: How do you stop a customer from putting 20 items in a 3-item box?**
A: `StoreGiftBoxRequest` calls the same service and rejects the request when `item_count > capacity`. The browser meter is only a convenience.

**Q: What happens to a guest's cart when they log in?**
A: `MergeGuestCart` listens to the `Login` event, finds the guest cart by the remembered session key, and merges each line into the user's cart. Gift-box contents are copied too.

**Q: How is stock kept consistent?**
A: Stock is decremented inside the checkout transaction and restored on cancellation. (Mention the remaining race-condition improvement if asked: row locks or atomic decrements.)

**Q: Why soft deletes for products?**
A: Orders keep a snapshot, but the admin may want to restore a product. Soft deletes preserve the row and its relationships.

**Q: Why an audit table instead of just a status column?**
A: The status column tells you where an order is now; the history tells you who moved it, when, and why. That matters for customer support and accountability.

**Q: What would you do with one more month?**
A: Real eSewa/Khalti sandbox integration, product reviews, coupon codes, email notifications, and browser tests for the checkout flow. Keep it to three or four items and explain the priority.

**Q: What are the limitations?**
A: Payments are simulated, email is logged, there are no reviews/coupons/wishlist yet, and stock updates need row locking under high concurrency. Be honest — examiners respect a clear limitations slide.

---

## 10. Three-week improvement roadmap

### Week 1 — make it bulletproof and beautiful

- [ ] Re-test the full checkout flow in the browser (the payment fix).
- [x] Replace the hero and product illustrations with real photos (at least the hero, categories and top 8 products).
- [ ] Add the display font + body font.
- [ ] Add scroll-reveal animations and the free-shipping progress bar.
- [ ] Add the trust strip and a testimonials section.
- [x] Add a custom 404 page.
- [ ] Run `vendor/bin/pint` and fix the warnings.

### Week 2 — add one impressive feature

Choose **one**:

- [ ] Product reviews (uses the existing rating columns).
- [ ] Coupon codes (uses the existing `discount` column).
- [ ] eSewa/Khalti sandbox integration.
- [ ] Email notifications + invoice PDF.

Add tests for it. Update the documentation and slides.

### Week 3 — polish and rehearse

- [ ] Add the admin chart/date filter and CSV export if time allows.
- [ ] Add `robots.txt`, OG image, favicon and meta tags.
- [ ] Reset the database and reseed before the demo.
- [ ] Run the 6-minute demo three times, including a failure path (empty cart, out-of-stock item).
- [ ] Prepare a "Limitations & Future Work" slide.
- [ ] Prepare a one-page cheat sheet of the architecture and the key files.

---

## 11. Final pre-submission checklist

- [ ] `php artisan test` passes (67+ tests).
- [ ] `npm run build` succeeds and the manifest is present.
- [ ] `.env.example` is up to date; no secrets are committed.
- [ ] The demo database is seeded and the admin/customer accounts work.
- [ ] Checkout works end-to-end in a real browser.
- [ ] The gift-box builder rejects an overfull box.
- [ ] Admin can move an order through the full pipeline.
- [ ] Customer can cancel a pending order and stock is restored.
- [ ] Mobile layout is checked at 375px, 768px and 1440px.
- [ ] All images have `alt` text.
- [ ] The README explains how to run the project.
- [ ] The presentation has a clear "problem → solution → demo → limitations → future work" arc.

---

*Prepared as a review of the Crafted For You codebase. The bug fixes and tests described in section 3 are already applied in the working tree.*
