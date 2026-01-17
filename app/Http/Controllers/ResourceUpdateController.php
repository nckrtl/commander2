<?php

namespace App\Http\Controllers;

use App\Data\ResourcePropertyData;
use App\Enums\ResourcePropertyType;
use App\Http\Requests\ResourceUpdateRequest;
use App\Models\Resource;
use App\Models\ResourceProperty;

class ResourceUpdateController extends Controller
{
    public function __invoke(ResourceUpdateRequest $request, Resource $resource)
    {
        $resourceData = $request->getData();

        $propertyIdsCreatedOrUpdated = $this->createUpdateProperties($resource, $resourceData->properties);

        $resource->properties()->whereNotIn('id', $propertyIdsCreatedOrUpdated)->delete();

        $resource->update($resourceData
            ->except('resourceTemplate')
            ->except('properties')
            ->except('id')
            ->toArray());

        return redirect()->route('resources.list');
    }

    private function createUpdateProperties(Resource $resource, array $resourceProperties, $propertyIdsHandled = []): array
    {
        foreach ($resourceProperties as $property) {
            $resourceProperty = ResourceProperty::find($property['id']);
            $propertyData = ResourcePropertyData::from($property)->except('resourceTemplateProperty')->except('properties');

            if (! $resourceProperty) {
                $propertyData->resource_id = $resource->id;
                $resourceProperty = ResourceProperty::create(
                    $propertyData->toArray()
                );
            } else {
                $resourceProperty->update(
                    $propertyData->toArray()
                );
            }

            $propertyIdsHandled[] = $resourceProperty->id;

            if (array_key_exists('properties', $property) && count($property['properties']) > 0 && $resourceProperty->type === ResourcePropertyType::GROUP) {
                $propertyIdsHandled = $this->createUpdateProperties($resource, $property['properties'], $propertyIdsHandled);
            }
        }

        return $propertyIdsHandled;
    }
}
