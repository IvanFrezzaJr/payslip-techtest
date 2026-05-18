<?php

namespace App\Enum;

enum EmployeePosition: string
{
    case CONTRACTOR = 'contractor';
    case EMPLOYEE = 'employee';
    case MANAGER = 'manager';
    case DIRECTOR = 'director';
}