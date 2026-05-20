<?php

namespace App\Enums;

enum RepairTypeEnum: string
{
    case COMPANY = 'company';
    case DEALER  = 'dealer';

    public function label(): string
    {
        return match($this) {
            self::COMPANY => 'Company',
            self::DEALER  => 'Dealer',
        };
    }
}
