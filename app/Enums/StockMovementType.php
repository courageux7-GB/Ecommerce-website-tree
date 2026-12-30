<?php

namespace App\Enums;

enum StockMovementType: string
{
    case OrderDebit = 'order_debit';
    case OrderCancel = 'order_cancel';
    case ManualAdjust = 'manual_adjust';
    case Restock = 'restock';
}
