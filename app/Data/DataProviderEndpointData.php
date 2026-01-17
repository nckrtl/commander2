<?php

namespace App\Data;

use App\Enums\RequestType;
use App\Models\DataProvider;
use App\Models\Team;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class DataProviderEndpointData extends Data
{
    public function __construct(
        public string $name,
        public RequestType $type,
        public string $endpoint,
        /*
         * @var array<DataProviderEndpointParameterData>
         */
        public array $config,
        public int $data_provider_id,
        public DataProvider|Optional|null $dataProvider = null,
        public Team|Optional|null $team = null,
        public ?int $team_id = null,
        public int|Optional|null $id = null,
    ) {

    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('dataProvider', 'team', 'id')->toArray();
    }
}
