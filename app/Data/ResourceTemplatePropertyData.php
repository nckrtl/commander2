<?php

namespace App\Data;

use App\Enums\ResourcePropertyType;
use App\Models\ResourceTemplate;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ResourceTemplatePropertyData extends Data
{
    public function __construct(
        public string $label,
        public string $key,
        public ResourcePropertyType $type,
        public int $resource_template_id,
        public ResourceTemplate|Optional|null $resourceTemplate = null,
        public ?int $parent_id = null,
        public ?ResourcePropertyDataProviderConfigData $config = null,
        public ?int $data_provider_credential_id = null,
        public ?int $data_provider_endpoint_id = null,
        public bool|Optional $open = false,
        public int|Optional|string|null $id = null,
        /*
         * @var array<ResourceTemplatePropertyData>|null
         */
        public array|Optional|null $properties = null,
        public Optional|string|int|float|array|null $value = null,
    ) {
    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('resourceTemplate', 'properties', 'open', 'id', 'value')->toArray();
    }
}
