<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ServerLocationData extends Data
{
    public function __construct(
        public ?string $country,
        public ?string $dataCenterName,
    ) {
    }
}
