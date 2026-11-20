<?php

namespace App;

enum UserRole: string
{
    case Student = 'student';
    case Admin = 'admin';

    /**
     * Get the human readable role label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Student => 'RTU students',
            self::Admin => 'Administrators',
        };
    }
}
