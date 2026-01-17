<?php

namespace App\Enums;

enum Input: string
{
    case TEXT = 'text';
    case NUMBER = 'number';
    case SELECT = 'select';
    case RANGE = 'range';
    case CHECKBOX = 'checkbox';

}
