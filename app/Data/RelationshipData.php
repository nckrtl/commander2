<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class RelationshipData extends Data
{
    public function __construct(
        public string $id,
        public string $label,
        public string $type,
    ) {
    }
}
