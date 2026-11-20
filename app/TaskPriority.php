<?php

namespace App;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    /**
     * Get the human readable priority label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Low => 'Zema',
            self::Medium => 'Vidēja',
            self::High => 'Augsta',
        };
    }
}
