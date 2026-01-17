<?php

namespace App\Http\Controllers;

use App\Data\ResourceTemplatePropertyData;
use App\Enums\ResourcePropertyType;
use App\Http\Requests\DataResourceTemplateUpdateRequest;
use App\Models\Resource;
use App\Models\ResourceTemplate;
use App\Models\ResourceTemplateProperty;

class ResourceTemplateUpdateController extends Controller
{
    public function __invoke(DataResourceTemplateUpdateRequest $request, ResourceTemplate $resourceTemplate)
    {
        $resourceTemplateData = $request->getData()->except('team');

        ray($resourceTemplateData);

        $oldResourceTemplateProperties = $resourceTemplate->properties;

        $propertyIdsCreatedOrUpdated = $this->createUpdateProperties($resourceTemplate, $resourceTemplateData->properties);

        $resourceTemplate->properties()->whereNotIn('id', $propertyIdsCreatedOrUpdated)->delete();

        $resourceTemplate->update($resourceTemplateData->except('properties')->except('team')->toArray());

        Resource::where('resource_template_id', $resourceTemplate->id)->get()->each(function (Resource $dataResource) use ($oldResourceTemplateProperties) {
            $dataResource->updatePropertiesConfig($oldResourceTemplateProperties);
        });

        return redirect()->route('resources.templates.list');
    }

    private function createUpdateProperties(ResourceTemplate $resourceTemplate, array $templateProperties, $propertyIdsHandled = []): array
    {
        foreach ($templateProperties as $property) {
            $templateProperty = ResourceTemplateProperty::find($property['id']);
            $propertyData = ResourceTemplatePropertyData::from($property)->except('resourceTemplate')->except('properties');

            if (! $templateProperty) {
                $propertyData->resource_template_id = $resourceTemplate->id;
                $templateProperty = ResourceTemplateProperty::create(
                    $propertyData->toArray()
                );
            } else {
                $templateProperty->update(
                    $propertyData->except('resourceTemplate')->except('properties')->toArray()
                );
            }

            $propertyIdsHandled[] = $templateProperty->id;

            if (
                array_key_exists('properties', $property) &&
                ! empty($property['properties']) &&
                count($property['properties']) > 0 &&
                $templateProperty->type === ResourcePropertyType::GROUP
            ) {
                $propertyIdsHandled = $this->createUpdateProperties($resourceTemplate, $property['properties'], $propertyIdsHandled);
            }
        }

        return $propertyIdsHandled;
    }
}
