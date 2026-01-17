<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class PropertyDiplayOptionsData extends Data
{
    public function __construct(
        public ?string $prefix = null,
        public ?string $suffix = null,
    ) {
    }
}
