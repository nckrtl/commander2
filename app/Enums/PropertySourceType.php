<?php

namespace App\Enums;

enum PropertySourceType: string
{
    case MANUAL = 'manual';
    case DATA_PROVIDER = 'data_provider';
}
