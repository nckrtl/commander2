<?php

namespace App\Enums;

enum ServerStatus: string
{
    case RUNNING = 'running';
    case STOPPED = 'stopped';
    case MAINTENANCE = 'maintenance';
    case PROVISIONING = 'provisioning';
}
