<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ResourcePropertyTypeData extends Data
{
    public function __construct(
        public string $type,
        public string $label,
    ) {
    }
}
