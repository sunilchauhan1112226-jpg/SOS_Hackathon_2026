<?php

namespace App\Enums;

enum UserRole: string
{
    case Donor    = 'donor';
    case Seeker   = 'seeker';
    case Hospital = 'hospital';
    case Admin    = 'admin'; // <-- THIS MUST BE HERE

    public function label(): string
    {
        return match ($this) {
            self::Donor    => 'Donor',
            self::Seeker   => 'Receiver',
            self::Hospital => 'Hospital',
            self::Admin    => 'Administrator',
        };
    }
}
