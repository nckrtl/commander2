<?php

namespace App\Http\Controllers;

use App\Data\ResourceTemplateData;
use App\Models\ResourceTemplate;
use Illuminate\Http\Request;

class ResourceTemplateListController extends Controller
{
    public function __invoke(Request $request)
    {
        $dataResourceTemplates = ResourceTemplate::with('properties')->get()->map(function ($dataResourceTemplate) {
            return ResourceTemplateData::from($dataResourceTemplate)->nestProperties();
        });

        return inertia('App/DataResourceTemplates/List', [
            'dataResourceTemplates' => $dataResourceTemplates,
        ]);
    }
}
