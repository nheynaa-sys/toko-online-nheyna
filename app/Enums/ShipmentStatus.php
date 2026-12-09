<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case Preparing = 'preparing';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';

    public function label(): string
    {
        return match ($this) {
            self::Preparing => 'Disiapkan',
            self::InTransit => 'Dalam Perjalanan',
            self::Delivered => 'Terkirim',
        };
    }
}
