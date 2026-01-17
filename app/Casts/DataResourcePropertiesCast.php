<?php

namespace App\Casts;

use App\Data\ResourcePropertyData;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class DataResourcePropertiesCast implements CastsAttributes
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

        if (array_key_exists('config', $properties) && array_key_exists('value', $properties)) {
            return $properties;
        }

        foreach ($properties as $key => $property) {
            if (is_array($property) && ! array_key_exists('value', $property) && ! array_key_exists('config', $property)) {
                $property = array_map(function ($item) {

                    foreach ($item as $key => $value) {

                        if (is_array($value) && $key !== 'config') {

                            $item[$key] = $this->convertPropertiesRecursively($value);

                            return $item;
                        }

                    }

                    $item['config'] = ResourcePropertyData::from($item['config']);

                    return $item;
                }, $property);

                $convertedProperties[$key] = $property;
            } else {
                $convertedProperties[$key]['value'] = $property['value'];
                $convertedProperties[$key]['config'] = ResourcePropertyData::from($property['config']);
            }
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
