<?php

namespace App\Enums;

enum ServiceStatus: string
{
    case DISEWA = 'disewa';
    case DIKEMBALIKAN = 'dikembalikan';

    public function label(): string
    {
        return match ($this) {
            self::DISEWA => 'Disewa',
            self::DIKEMBALIKAN => 'Dikembalikan',
        };
    }

    public function badgeClass() {
        return match ($this) {
            self::DISEWA => 'bg-primary-subtle text-primary border border-primary-subtle py-2 px-3 badge rounded-fill',
            self::DIKEMBALIKAN => 'bg-success-subtle text-success border border-success-subtle py-2 px-3 badge rounded-fill',
        };
    }
}
