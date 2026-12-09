<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum Dibayar',
            self::Paid => 'Lunas',
            self::Failed => 'Gagal',
            self::Refunded => 'Dikembalikan',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Unpaid => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Paid => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::Failed => 'bg-rose-50 text-rose-800 border-rose-200',
            self::Refunded => 'bg-zinc-100 text-zinc-700 border-zinc-200',
        };
    }
}
