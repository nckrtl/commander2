<?php

namespace App\Http\Controllers;

use App\Http\Requests\DataResourceTemplateStoreRequest;
use App\Models\ResourceTemplate;

class ResourceTemplateStoreController extends Controller
{
    public function __invoke(DataResourceTemplateStoreRequest $request)
    {
        $data = $request->getData();
        $data->team_id = $request->user()->currentTeam->id;

        ResourceTemplate::create($data->except('team')->toArray());

        return redirect()->route('resources.templates.list');
    }
}
