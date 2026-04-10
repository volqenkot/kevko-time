<?php

namespace App\Enums;

enum WorkLogType: string
{
    case Work = 'work';
    case Vacation = 'vacation';
    case Sick = 'sick';
}
