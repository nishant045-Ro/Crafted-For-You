<?php

namespace App\Services;

use App\Models\BoxSize;
use App\Models\BoxStyle;
use App\Models\CartItemContent;
use App\Models\PersonalizationOption;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GiftBoxService
{
    /**
     * Resolve and price a gift box configuration.
     *
     * @param  array<int, int>  $contents  product_id => quantity
     * @return array{box_size: BoxSize, box_style: BoxStyle|null, personalization: PersonalizationOption|null, contents: Collection, contents_total: float, extras_total: float, unit_price: float, item_count: int, capacity: int, fits: bool, overflow: int}
     */
    public function build(
        int $boxSizeId,
        ?int $boxStyleId = null,
        ?int $personalizationId = null,
        array $contents = []
    ): array {
        $boxSize = BoxSize::active()->findOrFail($boxSizeId);
        $boxStyle = $boxStyleId ? BoxStyle::active()->find($boxStyleId) : null;
        $personalization = $personalizationId ? PersonalizationOption::active()->find($personalizationId) : null;

        $contents = $this->resolveContents($contents);

        $itemCount = (int) $contents->sum('quantity');
        $contentsTotal = (float) $contents->sum('line_total');
        $extrasTotal = (float) $boxSize->base_price
            + (float) ($boxStyle?->price_adjustment ?? 0)
            + (float) ($personalization?->price ?? 0);

        return [
            'box_size' => $boxSize,
            'box_style' => $boxStyle,
            'personalization' => $personalization,
            'contents' => $contents,
            'contents_total' => $contentsTotal,
            'extras_total' => $extrasTotal,
            'unit_price' => $extrasTotal + $contentsTotal,
            'item_count' => $itemCount,
            'capacity' => (int) $boxSize->capacity,
            'fits' => $itemCount <= (int) $boxSize->capacity,
            'overflow' => max(0, $itemCount - (int) $boxSize->capacity),
        ];
    }

    /**
     * Hydrate a product_id => quantity map into priced rows.
     */
    public function resolveContents(array $contents): Collection
    {
        $quantities = collect($contents)
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn (int $quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            return collect();
        }

        return Product::active()
            ->whereIn('id', $quantities->keys())
            ->get()
            ->map(function (Product $product) use ($quantities) {
                $quantity = min((int) $quantities->get($product->id), $product->stock);

                return (object) [
                    'product' => $product,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->image,
                    'quantity' => $quantity,
                    'unit_price' => $product->current_price,
                    'line_total' => $product->current_price * $quantity,
                ];
            })
            ->values();
    }

    /**
     * Persist a gift box as a cart line, replacing any identical configuration.
     */
    public function addToCart(
        \App\Models\Cart $cart,
        int $boxSizeId,
        ?int $boxStyleId,
        ?int $personalizationId,
        array $contents,
        int $quantity = 1,
        ?string $personalizationText = null,
        ?string $recipientName = null,
        ?string $giftMessage = null,
        ?string $notes = null
    ) {
        $summary = $this->build($boxSizeId, $boxStyleId, $personalizationId, $contents);

        $item = DB::transaction(function () use ($cart, $summary, $boxStyleId, $personalizationId, $personalizationText, $recipientName, $giftMessage, $notes, $quantity) {
            $item = $cart->items()->create([
                'item_type' => \App\Models\CartItem::TYPE_GIFT_BOX,
                'product_id' => null,
                'quantity' => $quantity,
                'unit_price' => $summary['unit_price'],
                'box_size_id' => $summary['box_size']->id,
                'box_style_id' => $boxStyleId,
                'personalization_option_id' => $personalizationId,
                'personalization_text' => $personalizationText,
                'recipient_name' => $recipientName,
                'gift_message' => $giftMessage,
                'notes' => $notes,
            ]);

            foreach ($summary['contents'] as $content) {
                $item->contents()->create([
                    'product_id' => $content->product_id,
                    'quantity' => $content->quantity,
                    'unit_price' => $content->unit_price,
                ]);
            }

            return $item;
        });

        $cart->load('items');

        return $item;
    }

    public function contentsOf(\App\Models\CartItem $item): array
    {
        return $item->contents
            ->mapWithKeys(fn (CartItemContent $content) => [$content->product_id => $content->quantity])
            ->all();
    }
}
