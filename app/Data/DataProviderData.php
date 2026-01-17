<?php

namespace App\Data;

use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class DataProviderData extends Data
{
    public function __construct(
        public string $name,
        public string|Optional $category,
        public string $icon,
        public string $base_url,
        public array|Optional $credentials_config,
        public array|Optional|Collection $endpoints = [],
        public int|Optional|null $id = null,
    ) {
    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('endpoints')->toArray();
    }
}
