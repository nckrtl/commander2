<?php

namespace App\Enums;

enum NetworkProtocol: string
{
    case TCP = 'tcp';
    case UDP = 'udp';
}
