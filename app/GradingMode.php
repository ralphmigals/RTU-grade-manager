<?php

namespace App;

enum GradingMode: string
{
    case Points = 'points';
    case PassFail = 'pass_fail';

    /**
     * Get the human readable grading mode label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Points => 'Atzīme (no punktiem)',
            self::PassFail => 'Ieskaites (izpildīts / neizpildīts)',
        };
    }
}
