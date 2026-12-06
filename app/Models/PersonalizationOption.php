<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PersonalizationOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'price',
        'max_length',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'max_length' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public static function booted(): void
    {
        static::creating(function (PersonalizationOption $option) {
            $option->slug ??= Str::slug($option->name);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'message' => 'Written message',
            'name' => 'Name engraving',
            'photo' => 'Photo print',
            'date' => 'Important date',
            default => ucfirst($this->type),
        };
    }
}
