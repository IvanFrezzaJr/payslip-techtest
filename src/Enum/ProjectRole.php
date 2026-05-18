<?php

namespace App\Enum;

enum ProjectRole: string
{
    case DEVELOPER = 'developer';
    case DESIGNER = 'designer';
    case MANAGER = 'manager';
    case SALESPERSON = 'salesperson';
}