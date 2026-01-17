<?php

namespace App\Http\Controllers;

use App\Models\DataProviderEndpoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DataProviderEndpointFetchController extends Controller
{
    public function __invoke(Request $request)
    {
        $dataProviderEnpoint = DataProviderEndpoint::find($request->endpoint);

        if (! $dataProviderEnpoint) {
            return response()->json([
                'message' => 'Endpoint not found ',
            ], 404);
        }

        if ($dataProviderEnpoint->team_id && $dataProviderEnpoint->team_id !== $request->user()->currentTeam->id) {
            return response()->json([
                'message' => 'Endpoint not allowed',
            ], 404);
        }

        $dataProviderCredential = $request->user()->currentTeam->dataProviderCredentials()->where('data_provider_id', $dataProviderEnpoint->data_provider_id)->first();

        if (! $dataProviderCredential) {
            return response()->json([
                'message' => 'Credential not found, or not allowed.',
            ], 404);
        }

        $endpoint = $dataProviderEnpoint->endpoint;

        foreach ($dataProviderEnpoint->config as $config) {
            $endpoint = str_replace('{'.$config['key'].'}', $request->input('urlPlaceholders')[$config['key']], $endpoint);
        }

        // ray($dataProviderCredential->dataProvider->base_url.$endpoint);
        // ray($dataProviderCredential->headers());

        $request = Http::withHeaders($dataProviderCredential->headers())->get($dataProviderCredential->dataProvider->base_url.$endpoint);

        return response()->json($request->json());
    }
}
