<?php

namespace App\Enum;

enum Difficulty: string
{
    case EASY = 'easy';
    case MEDIUM = 'medium';
    case HARD = 'hard';
    case INSANE = 'insane';

    public function label(): string
    {
        return match ($this) {
            self::EASY => 'Facile',
            self::MEDIUM => 'Moyen',
            self::HARD => 'Difficile',
            self::INSANE => 'Expert',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EASY => 'success',
            self::MEDIUM => 'info',
            self::HARD => 'warning',
            self::INSANE => 'danger',
        };
    }
}
