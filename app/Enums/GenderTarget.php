<?php

namespace App\Enums;

enum GenderTarget: string
{
    case Men = 'men';
    case Women = 'women';
    case Unisex = 'unisex';
    case Kids = 'kids';

    public function label(): string
    {
        return match ($this) {
            self::Men => 'Pria',
            self::Women => 'Wanita',
            self::Unisex => 'Unisex',
            self::Kids => 'Anak-anak',
        };
    }
}
