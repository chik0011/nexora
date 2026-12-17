<?php

declare(strict_types=1);

namespace App\Enum;

enum CustomerType: string
{
    case Company = "company";
    case Individual = "individual";
}
