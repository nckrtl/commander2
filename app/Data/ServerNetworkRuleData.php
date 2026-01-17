<?php

namespace App\Data;

use App\Enums\NetworkProtocol;
use Spatie\LaravelData\Data;

class ServerNetworkRuleData extends Data
{
    public function __construct(
        public NetworkProtocol $protocol,
        public int $port,
        public bool $allow
    ) {
    }
}
