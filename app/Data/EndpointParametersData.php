<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class EndpointParametersData extends Data
{
    public function __construct(
        public array $url = [],
    ) {
    }
}
