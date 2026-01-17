<?php

namespace App\Http\Controllers;

use App\Data\ResourceTemplateData;
use App\Enums\ResourcePropertyType;
use Illuminate\Http\Request;

class ResourceTemplateCreateController extends Controller
{
    public function __invoke(Request $request)
    {
        return inertia('App/Resources/Templates/CreateTemplate', [
            'resourceTemplate' => ResourceTemplateData::empty(),
            'propertyTypes' => ResourcePropertyType::all(),
            'dataProviderCredentials' => $request->user()->currentTeam->dataProviderCredentialsAsDtos(),
        ]);
    }
}
