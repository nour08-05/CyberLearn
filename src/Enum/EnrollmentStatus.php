<?php

namespace App\Enum;

enum EnrollmentStatus: string
{
    case CONFIRMED = 'confirmed';
    case WAITING_LIST = 'waiting_list';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::CONFIRMED => 'Confirmée',
            self::WAITING_LIST => "Liste d'attente",
            self::CANCELLED => 'Annulée',
            self::COMPLETED => 'Terminée',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CONFIRMED => 'success',
            self::WAITING_LIST => 'warning',
            self::CANCELLED => 'secondary',
            self::COMPLETED => 'primary',
        };
    }

    public function isActive(): bool
    {
        return \in_array($this, [self::CONFIRMED, self::WAITING_LIST, self::COMPLETED], true);
    }
}
