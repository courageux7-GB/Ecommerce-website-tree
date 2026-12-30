<?php

namespace App\Services\Stock;

use App\Enums\StockMovementType;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class StockService
{
    public function checkAvailability(ProductVariant $variant, int $quantity): bool
    {
        return $variant->is_active && $variant->stock_quantity >= $quantity;
    }

    public function debitForOrder(ProductVariant $variant, int $quantity, Model $reference, ?int $userId = null): StockMovement
    {
        $locked = ProductVariant::query()->whereKey($variant->id)->lockForUpdate()->firstOrFail();

        if (! $locked->is_active || $locked->stock_quantity < $quantity) {
            throw new RuntimeException("Stock insuficiente para {$locked->sku} (disponível: {$locked->stock_quantity}).");
        }

        $before = $locked->stock_quantity;
        $after = $before - $quantity;

        $locked->update(['stock_quantity' => $after]);

        return StockMovement::create([
            'product_variant_id' => $locked->id,
            'type' => StockMovementType::OrderDebit,
            'quantity_delta' => -$quantity,
            'stock_before' => $before,
            'stock_after' => $after,
            'reference_type' => $reference->getMorphClass(),
            'reference_id' => $reference->getKey(),
            'user_id' => $userId,
            'note' => 'Débito automático de encomenda',
        ]);
    }

    public function restockForCancellation(ProductVariant $variant, int $quantity, Model $reference, ?int $userId = null): StockMovement
    {
        $locked = ProductVariant::query()->whereKey($variant->id)->lockForUpdate()->firstOrFail();

        $before = $locked->stock_quantity;
        $after = $before + $quantity;

        $locked->update(['stock_quantity' => $after]);

        return StockMovement::create([
            'product_variant_id' => $locked->id,
            'type' => StockMovementType::OrderCancel,
            'quantity_delta' => $quantity,
            'stock_before' => $before,
            'stock_after' => $after,
            'reference_type' => $reference->getMorphClass(),
            'reference_id' => $reference->getKey(),
            'user_id' => $userId,
            'note' => 'Reposição por cancelamento de encomenda',
        ]);
    }

    public function adjustStock(ProductVariant $variant, int $delta, StockMovementType $type, ?int $userId = null, ?string $note = null): StockMovement
    {
        $locked = ProductVariant::query()->whereKey($variant->id)->lockForUpdate()->firstOrFail();

        $before = $locked->stock_quantity;
        $after = max(0, $before + $delta);

        $locked->update(['stock_quantity' => $after]);

        return StockMovement::create([
            'product_variant_id' => $locked->id,
            'type' => $type,
            'quantity_delta' => $after - $before,
            'stock_before' => $before,
            'stock_after' => $after,
            'user_id' => $userId,
            'note' => $note,
        ]);
    }
}
