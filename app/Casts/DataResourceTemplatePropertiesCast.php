<?php

namespace App\Casts;

use App\Data\ResourceTemplatePropertyData;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class DataResourceTemplatePropertiesCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        $properties = json_decode($value, true);

        return $this->convertPropertiesRecursively($properties);
    }

    public function convertPropertiesRecursively($properties)
    {
        $convertedProperties = [];

        foreach ($properties as $key => $property) {
            if (array_key_exists('properties', $property) && is_array($property['properties'])) {
                $property['properties'] = array_map(function ($item) {
                    if (array_key_exists('properties', $item) && is_array($item['properties'])) {
                        $item['properties'] = $this->convertPropertiesRecursively($item['properties']);
                    }

                    return ResourceTemplatePropertyData::from($item);
                }, $property['properties']);
            }

            $convertedProperties[$key] = ResourceTemplatePropertyData::from($property);
        }

        return $convertedProperties;
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (is_array($value)) {
            $value = array_map(function ($item) {
                if (is_array($item)) {
                    return $item;
                }

                return $item->toArray();
            }, $value);
        }

        return json_encode($value);
    }
}
