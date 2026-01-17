<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ServerOsData extends Data
{
    public function __construct(
        public ?string $name,
        public ?string $version,
    ) {
    }
}
