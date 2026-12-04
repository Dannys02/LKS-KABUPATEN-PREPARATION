<?php

namespace App\Enums;

enum StatusRental: string
{
    case DISEWA = 'disewa';
    case DIKEMBALIKAN = 'dikembalikan';

    public function label(): string {
        return match ($this) {
            self::DISEWA => 'disewa',
            self::DIKEMBALIKAN => 'dikembalikan',
        };
    }

    public function badgeClass() {
        return match ($this) {
            self::DISEWA => 'badge bg-primary-subtle text-primary border border-primary-subtle py-2 px-4',
            self::DIKEMBALIKAN => 'badge bg-success-subtle text-success border border-success-subtle py-2 px-4',
        };
    }
}
