<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CartItem extends Model
{
    public const TYPE_PRODUCT = 'product';

    public const TYPE_GIFT_BOX = 'gift_box';

    protected $fillable = [
        'cart_id',
        'item_type',
        'product_id',
        'quantity',
        'unit_price',
        'box_size_id',
        'box_style_id',
        'personalization_option_id',
        'personalization_text',
        'personalization_photo',
        'recipient_name',
        'gift_message',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function boxSize()
    {
        return $this->belongsTo(BoxSize::class);
    }

    public function boxStyle()
    {
        return $this->belongsTo(BoxStyle::class);
    }

    public function personalizationOption()
    {
        return $this->belongsTo(PersonalizationOption::class);
    }

    public function contents()
    {
        return $this->hasMany(CartItemContent::class);
    }

    public function isGiftBox(): bool
    {
        return $this->item_type === self::TYPE_GIFT_BOX;
    }

    public function isProduct(): bool
    {
        return $this->item_type === self::TYPE_PRODUCT;
    }

    public function getLineTotalAttribute(): float
    {
        return (float) $this->unit_price * (int) $this->quantity;
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->isGiftBox()) {
            return $this->boxSize?->name.' Gift Box';
        }

        return $this->product?->name ?? 'Removed item';
    }

    public function getDisplayImageAttribute(): ?string
    {
        return $this->isGiftBox()
            ? $this->boxStyle?->image
            : $this->product?->image;
    }

    public function getContentsCountAttribute(): int
    {
        return (int) $this->contents->sum('quantity');
    }

    public function getConfigurationAttribute(): array
    {
        if (! $this->isGiftBox()) {
            return [];
        }

        return [
            'box_size' => $this->boxSize?->name,
            'box_style' => $this->boxStyle?->name,
            'personalization' => $this->personalizationOption?->name,
            'personalization_text' => $this->personalization_text,
            'recipient_name' => $this->recipient_name,
            'gift_message' => $this->gift_message,
            'contents' => $this->contents->map(fn (CartItemContent $content) => [
                'product_id' => $content->product_id,
                'name' => $content->product?->name,
                'quantity' => $content->quantity,
                'unit_price' => (float) $content->unit_price,
            ])->all(),
        ];
    }
}
