<?php

namespace App\Enum;

enum SessionMode: string
{
    case ONLINE = 'online';
    case ONSITE = 'onsite';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'En ligne',
            self::ONSITE => 'En salle',
        };
    }
}
