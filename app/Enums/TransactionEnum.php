<?php

namespace App\Enums;

enum TransactionEnum: string
{
    case UNPAID  = 'UNPAID';
    case PAID    = 'PAID';
    case EXPIRED = 'EXPIRED';
    case FAILED  = 'FAILED';
}
