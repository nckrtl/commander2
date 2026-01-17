<?php

namespace App\Enums;

enum UrlParameterValueType: string
{
    case TEXT = 'text';
    case NUMBER = 'number';
    case DATETIME = 'datetime';
}
