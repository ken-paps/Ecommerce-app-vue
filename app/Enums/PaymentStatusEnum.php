<?php

namespace App\Enums;

enum PaymentStatusEnum: string
{
    case PAID = 'Paid';
    case UNPAID = 'Unpaid';
}
