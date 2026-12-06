<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Artisan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'shop_name',
        'slug',
        'bio',
        'location',
        'phone',
        'photo',
        'years_experience',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'years_experience' => 'integer',
        ];
    }

    public static function booted(): void
    {
        static::creating(function (Artisan $artisan) {
            $artisan->slug ??= static::uniqueSlug($artisan->shop_name ?: $artisan->name);
        });
    }

    /**
     * Build a slug that is not already taken by another workshop.
     */
    public static function uniqueSlug(string $source): string
    {
        $base = Str::slug($source) ?: 'artisan';
        $slug = $base;
        $suffix = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
