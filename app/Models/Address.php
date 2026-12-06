<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'recipient_name',
        'phone',
        'province',
        'district',
        'municipality',
        'ward_no',
        'street',
        'postal_code',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->street,
            $this->municipality,
            $this->ward_no ? 'Ward '.$this->ward_no : null,
            $this->district,
            $this->province,
            $this->postal_code,
        ])->filter()->implode(', ');
    }

    public function toSnapshot(): array
    {
        return [
            'recipient_name' => $this->recipient_name,
            'phone' => $this->phone,
            'province' => $this->province,
            'district' => $this->district,
            'municipality' => $this->municipality,
            'ward_no' => $this->ward_no,
            'street' => $this->street,
            'postal_code' => $this->postal_code,
            'full' => $this->full_address,
        ];
    }
}
