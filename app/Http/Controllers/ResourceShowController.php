<?php

namespace App\Http\Controllers;

use App\Data\ResourceData;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceShowController extends Controller
{
    public function __invoke(Request $request, Resource $resource)
    {
        return inertia('App/Resources/Show', [
            'resource' => ResourceData::from($resource->load('resourceTemplate', 'properties'))->hydrateProperties()->nestProperties(withValuesOnly: true),
        ]);
    }
}
