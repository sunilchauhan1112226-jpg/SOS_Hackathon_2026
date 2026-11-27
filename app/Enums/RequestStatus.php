<?php
namespace App\Enums;

enum RequestStatus: string
{
    case Pending   = 'pending';
    case Matched   = 'matched';
    case Partial   = 'partial';
    case Fulfilled = 'fulfilled';
    case Cancelled = 'cancelled';
    case Expired   = 'expired';
}
