<?php

namespace App\Enums;

enum CompanyRequestStatus: string
{
    case CREATED = 'created';
    case UPDATED = 'updated';
    case DUPLICATE = 'duplicate';
}
