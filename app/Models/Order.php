<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CRAFTING = 'crafting';

    public const STATUS_PACKED = 'packed';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'discount',
        'shipping_fee',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'transaction_id',
        'shipping_address',
        'customer_note',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'shipping_address' => 'array',
            'placed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->order_number ??= static::generateOrderNumber();
            $order->placed_at ??= now();
        });
    }

    public static function generateOrderNumber(): string
    {
        do {
            $number = 'CFY-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->latest('placed_at');
    }

    public function getStatusLabelAttribute(): string
    {
        return config('crafted.order_statuses.'.$this->status, ucfirst($this->status));
    }

    public function getStatusColorAttribute(): string
    {
        return config('crafted.status_colors.'.$this->status, 'gray');
    }

    public function getIsCancellableAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CRAFTING], true);
    }

    public function getIsCancellableByCustomerAttribute(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function getItemCountAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function getProgressPercentAttribute(): int
    {
        $flow = [self::STATUS_PENDING, self::STATUS_CRAFTING, self::STATUS_PACKED, self::STATUS_SHIPPED, self::STATUS_DELIVERED];
        $index = array_search($this->status, $flow, true);

        if ($index === false) {
            return 0;
        }

        return (int) round(($index / (count($flow) - 1)) * 100);
    }

    /**
     * Statuses an admin is allowed to move this order to next.
     */
    public function allowedTransitions(): array
    {
        $flow = [
            self::STATUS_PENDING => [self::STATUS_CRAFTING, self::STATUS_CANCELLED],
            self::STATUS_CRAFTING => [self::STATUS_PACKED, self::STATUS_CANCELLED],
            self::STATUS_PACKED => [self::STATUS_SHIPPED],
            self::STATUS_SHIPPED => [self::STATUS_DELIVERED],
            self::STATUS_DELIVERED => [],
            self::STATUS_CANCELLED => [],
        ];

        return $flow[$this->status] ?? [];
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    public function recordStatusChange(string $to, ?string $note = null, ?int $userId = null): OrderStatusHistory
    {
        $from = $this->status;

        $this->update(['status' => $to]);

        if ($to === self::STATUS_DELIVERED && $this->payment_method !== 'cod') {
            $this->update(['payment_status' => 'paid']);
        }

        return $this->statusHistories()->create([
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
            'changed_by' => $userId ?? auth()->id(),
        ]);
    }

    /**
     * Put every reserved product back on the shelf.
     *
     * Gift-box contents live in the configuration snapshot, not in a linked
     * table, so they have to be restored from there as well.
     */
    public function restoreStock(): void
    {
        $this->loadMissing('items');

        foreach ($this->items as $item) {
            $item->product?->increment('stock', $item->quantity);

            foreach ($item->configuration['contents'] ?? [] as $content) {
                $quantity = (int) ($content['quantity'] ?? 0);

                if ($quantity < 1) {
                    continue;
                }

                $product = isset($content['product_id'])
                    ? Product::find($content['product_id'])
                    : Product::where('name', $content['name'] ?? null)->first();

                $product?->increment('stock', $quantity);
            }
        }
    }
}
