<?php

namespace App\Data;

use App\Enums\PropertySourceType;
use Spatie\LaravelData\Data;

class PropertySourceData extends Data
{
    public function __construct(
        public PropertySourceType $type,
        public ?SourceConfigData $source = null
    ) {
    }
}
