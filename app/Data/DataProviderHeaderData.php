<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class DataProviderHeaderData extends Data
{
    public function __construct(
        public string $label,
        public string $key,
        public string $prefix
    ) {}
}
