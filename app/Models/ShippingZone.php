<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    protected $fillable = [
        'name',
        'code',
        'country_codes',
        'postal_code_prefixes',
        'excluded_districts',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'country_codes' => 'array',
            'postal_code_prefixes' => 'array',
            'excluded_districts' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function rates(): HasMany
    {
        return $this->hasMany(ShippingRate::class);
    }
}
