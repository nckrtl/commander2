<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class SiteHealthData extends Data
{
    public function __construct(
        public ?bool $database,
        public ?string $environment,
        public ?string $debugMode,
        public ?bool $horizon,
        public ?bool $redis,
        public ?int $diskSpace,
        public ?int $brokenLinks,
    ) {
    }
}
