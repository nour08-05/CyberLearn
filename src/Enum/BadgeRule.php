<?php

namespace App\Enum;

enum BadgeRule: string
{
    case FIRST_SOLVE = 'first_solve';
    case SOLVES_TOTAL = 'solves_total';
    case SOLVES_IN_CATEGORY = 'solves_in_category';
    case TOTAL_POINTS = 'total_points';
    case COURSE_COMPLETED = 'course_completed';
    case FIRST_BLOOD = 'first_blood';
    case NO_HINT_SOLVES = 'no_hint_solves';

    public function label(): string
    {
        return match ($this) {
            self::FIRST_SOLVE => 'Premier défi résolu',
            self::SOLVES_TOTAL => 'Nombre de défis résolus',
            self::SOLVES_IN_CATEGORY => 'Défis résolus dans une catégorie',
            self::TOTAL_POINTS => 'Score total atteint',
            self::COURSE_COMPLETED => 'Cours terminés',
            self::FIRST_BLOOD => 'Premier à résoudre un défi',
            self::NO_HINT_SOLVES => 'Défis résolus sans indice',
        };
    }
}
