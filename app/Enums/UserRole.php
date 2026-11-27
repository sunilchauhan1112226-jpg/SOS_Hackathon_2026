<?php

namespace App\Enums;

enum UserRole: string
{
    case Donor    = 'donor';
    case Seeker   = 'seeker';
    case Hospital = 'hospital';
}
