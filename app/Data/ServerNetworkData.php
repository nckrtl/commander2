<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ServerNetworkData extends Data
{
    public function __construct(
        public ?string $ipv4,
        public ?string $ipv6,
        public ?array $rules,
        public ?int $usage,
    ) {
    }
}
