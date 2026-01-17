<?php

namespace App\Http\Controllers;

use App\Data\ResourceTemplateData;
use App\Enums\ResourcePropertyType;
use App\Models\ResourceTemplate;
use Illuminate\Http\Request;

class ResourceTemplateEditController extends Controller
{
    public function __invoke(Request $request, ResourceTemplate $resourceTemplate)
    {
        return inertia('App/Resources/Templates/EditTemplate', [
            'resourceTemplate' => ResourceTemplateData::from($resourceTemplate->load('properties'))->nestProperties(),
            'propertyTypes' => ResourcePropertyType::all(),
            'dataProviderCredentials' => $request->user()->currentTeam->dataProviderCredentialsAsDtos(),
        ]);
    }
}
