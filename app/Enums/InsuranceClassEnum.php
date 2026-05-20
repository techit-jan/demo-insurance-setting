<?php

namespace App\Enums;

enum InsuranceClassEnum: string
{
    case VMI1     = 'VMI1';
    case VMI2     = 'VMI2';
    case VMI2_PLUS = 'VMI2+';
    case VMI3     = 'VMI3';
    case VMI3_PLUS = 'VMI3+';

    public function label(): string
    {
        return match($this) {
            self::VMI1      => 'VMI 1',
            self::VMI2      => 'VMI 2',
            self::VMI2_PLUS => 'VMI 2+',
            self::VMI3      => 'VMI 3',
            self::VMI3_PLUS => 'VMI 3+',
        };
    }
}
