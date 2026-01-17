<?php

namespace App\Data;

use App\Models\Team;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ResourceTemplateData extends Data
{
    public function __construct(
        public string $name,
        public string $plural_name,
        public int $team_id,
        /*
         * @var array<ResourceTemplatePropertyData>|null
         */
        public mixed $properties = null,
        public Team|Optional|null $team = null,
        public int|Optional|null $id = null,
    ) {
    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('properties', 'team', 'id')->toArray();
    }

    public function nestProperties(): static
    {
        $groups = [];

        collect($this->properties)->each(function ($property) use (&$groups) {
            if (empty($property->parent_id)) {
                $groups[$property->id] = $property->toArray();
                $groups[$property->id]['properties'] = [];
            } else {
                $groups = $this->addPropertyToGroup($property, $groups);
            }
        });

        $this->properties = $groups;

        $this->properties = $this->removeKeys(collect($this->properties));

        return $this;
    }

    private function addPropertyToGroup($property, $groups)
    {
        $parentId = $property->parent_id;

        if (isset($groups[$parentId])) {
            $groups[$parentId]['properties'][$property->id] = $property->toArray();
            $groups[$parentId]['properties'][$property->id]['data_provider_endpoint_id'] = $property->data_provider_endpoint_id;

            return $groups;
        }

        // TODO: implement recursive search for parent_id
    }

    private function removeKeys($properties)
    {
        return $properties->map(function ($property) {
            if (array_key_exists('properties', $property)) {
                $property['properties'] = $this->removeKeys(collect($property['properties']));
            }

            return $property;
        })->values()->toArray();
    }

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'plural_name' => ['required', 'string', 'max:255'],
            'properties' => ['required', 'array'],
            'properties.*.label' => ['required', 'string', 'max:255'],
            'properties.*.key' => ['required', 'string', 'max:255'],
            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
        ];
    }
}
