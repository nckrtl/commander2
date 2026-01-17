<?php

namespace App\Data;

use App\Enums\ResourcePropertyType;
use Spatie\LaravelData\Data;

class PropertyConfigData extends Data
{
    public function __construct(
        public string $key,
        public ResourcePropertyType $type,
        public PropertySourceData $source,
    ) {
    }
}
