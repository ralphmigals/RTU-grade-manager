<?php

namespace App;

enum CalendarSourceType: string
{
    case Ics = 'ics';
    case Apple = 'apple';
    case Google = 'google';

    /**
     * Get the human readable calendar source label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Ics => 'ICS fails',
            self::Apple => 'iPhone kalendārs',
            self::Google => 'Google kalendārs',
        };
    }
}
