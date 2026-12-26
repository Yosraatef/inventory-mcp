<?php

namespace App\Enums;

enum StockMovementType: string
{
    case Incoming = 'in';
    case Outgoing = 'out';
}
