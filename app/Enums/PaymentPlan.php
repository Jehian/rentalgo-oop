<?php

namespace App\Enums;

enum PaymentPlan: string
{
    case Full = 'full';
    case DownPayment = 'dp';

    public function label(): string
    {
        return match ($this) {
            self::Full => 'Bayar Lunas',
            self::DownPayment => 'DP',
        };
    }
}
