<?php

namespace App\Http\Controllers;

use App\Data\RelationshipData;
use App\Data\ResourceData;
use App\Enums\ResourcePropertyType;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceEditController extends Controller
{
    public function __invoke(Request $request, Resource $resource)
    {
        $resources = $request->user()->currentTeam->resources()->with(['resourceTemplate'])->get()->filter(function ($resource) {
            return $resource->id !== $resource->id;
        })->map(function ($resource) {
            return new RelationshipData(
                id: 'resource'.':'.$resource->id,
                label: $resource->label,
                type: $resource->resourceTemplate->name,
            );
        });

        $credentials = $request->user()->currentTeam->dataProviderCredentials()->with('dataProvider')->get()->map(function ($credential) {
            return new RelationshipData(
                id: 'dataProviderCredential'.':'.$credential->id,
                label: $credential->name.' - '.$credential->dataProvider->name,
                type: 'API credential',
            );
        });

        ray(ResourceData::from($resource->load(['resourceTemplate.properties', 'properties']))->except('resourceTemplate')->nestProperties());

        return inertia('App/Resources/Edit', [
            'resource' => ResourceData::from($resource->load(['resourceTemplate.properties', 'properties']))->except('resourceTemplate')->nestProperties(removeKeys: false),
            'relationships' => $resources->concat($credentials)->toArray(),
            'propertyTypes' => ResourcePropertyType::all(),
            'dataProviderCredentials' => $request->user()->currentTeam->dataProviderCredentialsAsDtos(),
        ]);
    }
}
