<?php

namespace App\Data;

use App\Enums\ResourcePropertyType;
use App\Models\Resource;
use App\Models\ResourceTemplateProperty;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ResourcePropertyData extends Data
{
    public function __construct(
        public string $label,
        public string $key,
        public ResourcePropertyType $type,
        public int $resource_id,
        public Resource|Optional|null $resource = null,
        public ?int $parent_id = null,
        public ?ResourcePropertyDataProviderConfigData $config = null,
        public ?int $data_provider_credential_id = null,
        public ?int $data_provider_endpoint_id = null,
        public bool|Optional $open = false,
        public int|Optional|string|null $id = null,
        /*
         * @var array<string, ResourcePropertyData> $array
         */
        public array|Optional|null $properties = null,
        public Optional|string|int|float|array|null $value = null,
        public ?int $resource_template_property_id = null,
        public ResourceTemplateProperty|Optional|null $resourceTemplateProperty = null,
    ) {
    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('resource', 'properties', 'resourceTemplateProperty')->toArray();
    }
}
