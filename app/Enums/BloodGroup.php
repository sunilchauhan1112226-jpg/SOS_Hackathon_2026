<?php

namespace App\Enums;

enum BloodGroup: string
{
    case APos  = 'A+';
    case ANeg  = 'A-';
    case BPos  = 'B+';
    case BNeg  = 'B-';
    case ABPos = 'AB+';
    case ABNeg = 'AB-';
    case OPos  = 'O+';
    case ONeg  = 'O-';

    /** Blood groups this group can donate to. */
    public function canDonateTo(): array
    {
        return match ($this) {
            self::ONeg  => self::cases(),
            self::OPos  => [self::OPos, self::APos, self::BPos, self::ABPos],
            self::ANeg  => [self::ANeg, self::APos, self::ABNeg, self::ABPos],
            self::APos  => [self::APos, self::ABPos],
            self::BNeg  => [self::BNeg, self::BPos, self::ABNeg, self::ABPos],
            self::BPos  => [self::BPos, self::ABPos],
            self::ABNeg => [self::ABNeg, self::ABPos],
            self::ABPos => [self::ABPos],
        };
    }

    /** Blood groups that can donate to this group (the recipient). */
    public function canReceiveFrom(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $donor) => in_array($this, $donor->canDonateTo(), true)
        ));
    }

    /** Convert an array of enum cases to plain strings, e.g. for whereIn(). */
    public static function values(?array $groups = null): array
    {
        return array_map(
            fn (self $g) => $g->value,
            $groups ?? self::cases()
        );
    }
}
