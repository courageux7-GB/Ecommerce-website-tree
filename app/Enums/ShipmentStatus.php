<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case Pending = 'pending';
    case Preparing = 'preparing';
    case Dispatched = 'dispatched';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Returned = 'returned';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendente',
            self::Preparing => 'Em preparação',
            self::Dispatched => 'Expedido',
            self::InTransit => 'Em trânsito',
            self::Delivered => 'Entregue',
            self::Returned => 'Devolvido',
        };
    }
}
