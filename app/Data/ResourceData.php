<?php

namespace App\Data;

use App\Enums\ResourcePropertyType;
use App\Models\DataProviderCredential;
use App\Models\ResourceProperty;
use App\Models\ResourceTemplate;
use Illuminate\Support\Str;
use Spatie\LaravelData\Concerns\EmptyData;
use Spatie\LaravelData\Concerns\ValidateableData;
use Spatie\LaravelData\Contracts\ValidateableData as ValidateableDataContract;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ResourceData extends Data implements ValidateableDataContract
{
    use EmptyData;
    use ValidateableData;

    public function __construct(
        public string $name,
        /*
         * @var array<ResourcePropertyData>|null
         */
        public mixed $properties = null,
        public int|Optional|null $id = null,
        public ?int $resource_template_id = null,
        public ResourceTemplate|Optional|null $resourceTemplate = null,
    ) {

    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('id', 'properties', 'resourceTemplate')->toArray();
    }

    public function hydrateProperties(): static
    {
        $this->properties->transform(function (ResourceProperty $property) {
            $property->value = match ($property->type) {
                ResourcePropertyType::RELATIONSHIP => $this->hydrateRelationshipProperty($property),
                default => $property->value,
            };

            return $property;
        });

        return $this;
    }

    public function hydrateRelationshipProperty(ResourceProperty $property)
    {
        if (Str::contains($property->value, 'dataProviderCredential')) {
            $dataProviderCredentialId = Str::after($property->value, 'dataProviderCredential:');
            $dataProviderCredential = DataProviderCredentialData::from(DataProviderCredential::find($dataProviderCredentialId)->load('dataProvider'));

            return $dataProviderCredential;
        }

        return $property->value;
    }

    public function nestProperties($removeKeys = false, $withValuesOnly = false): static
    {
        $groups = [];

        collect($this->properties)->each(function ($property) use (&$groups, $withValuesOnly) {
            if (empty($property->parent_id)) {
                if ($withValuesOnly) {
                    $groups[$property->key] = $property->value ?? [];
                } else {
                    $groups[$property->key] = $property->toArray();
                    $groups[$property->key]['properties'] = [];
                }
            } else {
                $groups = $this->addPropertyToGroup($property, $groups, $withValuesOnly);
            }
        });

        $this->properties = $groups;

        if ($removeKeys) {
            $this->properties = $this->removeKeys(collect($this->properties));
        }

        return $this;
    }

    private function addPropertyToGroup($property, $groups, $withValuesOnly)
    {
        $parentKey = ResourceProperty::find($property->parent_id)->key;

        if (isset($groups[$parentKey])) {
            if ($withValuesOnly) {
                $groups[$parentKey][$property->key] = $property->value;
            } else {
                $groups[$parentKey]['properties'][$property->key] = $property->toArray();
                $groups[$parentKey]['properties'][$property->key]['data_provider_endpoint_id'] = $property->data_provider_endpoint_id;
            }

            return $groups;
        }

        // TODO: implement recursive search for parent_id
    }

    private function removeKeys($properties)
    {
        return $properties->map(function ($property) {
            if (is_array($property) && array_key_exists('properties', $property)) {
                $property['properties'] = $this->removeKeys(collect($property['properties']));
            }

            return $property;
        })->values()->toArray();
    }

    public function resolvePath($path)
    {
        $properties = $this->properties;

        foreach (explode('.', $path) as $key) {
            $properties = $properties[$key];
        }

        return $properties;
    }
}
