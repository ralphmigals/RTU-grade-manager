<?php

namespace App;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    /**
     * Get the human readable task status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Todo => 'Jādara',
            self::InProgress => 'Processā',
            self::Done => 'Pabeigts',
        };
    }
}
