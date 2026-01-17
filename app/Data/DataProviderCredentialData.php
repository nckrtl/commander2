<?php

namespace App\Data;

use App\Models\Team;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class DataProviderCredentialData extends Data
{
    public function __construct(
        public string $name,
        public array|Optional $credentials,
        public int $data_provider_id,
        public int $team_id,
        public DataProviderData|Optional|null $dataProvider = null,
        public Team|Optional|null $team = null,
        public int|Optional|null $id = null,
    ) {
    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('dataProvider', 'team')->toArray();
    }
}
