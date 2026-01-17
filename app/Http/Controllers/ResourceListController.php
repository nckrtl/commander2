<?php

namespace App\Http\Controllers;

use App\Data\ResourceData;
use App\Models\Resource;

class ResourceListController extends Controller
{
    public function __invoke()
    {
        $resources = Resource::with('resourceTemplate', 'properties')->get()->map(function ($dataResource) {
            return ResourceData::from($dataResource);
        });

        return inertia('App/Resources/List', [
            'resources' => $resources->toArray(),
        ]);
    }
}
