<?php

namespace App\Http\Controllers;

use App\Enums\DataResourceType;
use App\Models\DataProviderCredential;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $dataProviders = DataProviderCredential::where('team_id', $request->user()->currentTeam->id)
            ->with('dataProvider')->get()
            ->groupBy('data_provider_id')
            ->map(function ($credentials) {
                return $credentials->first()->dataProvider->keyMetrics();
            });

        $dataProviderCredentials = $request->user()->currentTeam->dataProviderCredentials()->with('resources')->get();

        $serverResources = $dataProviderCredentials->map(function ($credential) {
            return $credential->resources->filter(function ($resource) {
                return $resource->type === DataResourceType::SERVER;
            });
        })->flatten(1)->unique('id');

        $websiteResources = $dataProviderCredentials->map(function ($credential) {
            return $credential->resources->filter(
                fn ($resource) => $resource->type === DataResourceType::WEBSITE
            );
        })->flatten(1);

        ray($dataProviders, $serverResources, $websiteResources);

        return inertia('App/Dashboard', [
            'dataProviders' => $dataProviders->values()->toArray(),
            'servers' => $serverResources->values()->toArray(),
            'websites' => $websiteResources->values()->toArray(),
        ]);
    }
}
