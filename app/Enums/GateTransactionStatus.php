<?php

namespace App\Enums;

enum GateTransactionStatus: string
{
    case Processing = 'Processing';
    case Completed = 'Completed';

    public static function options(): array
    {
        return [
            self::Processing->value => 'Processing',
            self::Completed->value => 'Completed',
        ];
    }
}
