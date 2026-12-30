<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    protected $fillable = [
        'quote_id',
        'product_variant_id',
        'product_name',
        'variant_label',
        'sku',
        'quantity',
        'requested_unit_price',
        'proposed_unit_price',
    ];

    protected function casts(): array
    {
        return [
            'requested_unit_price' => 'decimal:2',
            'proposed_unit_price' => 'decimal:2',
        ];
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id')->withTrashed();
    }
}
