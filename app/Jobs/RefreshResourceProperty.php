<?php

namespace App\Jobs;

use App\Models\ResourceProperty;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RefreshResourceProperty implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public ResourceProperty $property)
    {

    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $responseData = $this->getEndpointResponse();

        if (! is_array($responseData)) {
            logger('Error fetching property ID'.$this->property->id.': '.$responseData);

            return;
        }

        $keyPath = explode('.', $this->property->config->dataKey);

        ray($keyPath);
        ray($responseData);

        foreach ($keyPath as $key) {
            if (is_array($responseData) && array_key_exists($key, $responseData)) {
                $responseData = $responseData[$key];
            } else {
                $responseData = null; // path does not exist
            }
        }

        $this->property->value = $responseData ?? $this->property->value;
        $this->property->save();
    }

    private function getEndpointResponse()
    {
        $url = $this->property->endpointUrl();

        $dataProviderCredential = $this->property->dataProviderCredential;

        ray($dataProviderCredential);

        $cacheKey = Str::slug($url);

        if (! Cache::has($cacheKey)) {
            $response = Http::withHeaders($dataProviderCredential->headers())->get($url);

            Cache::put($cacheKey, $response->json(), now()->addMinutes(1));
        }

        return Cache::get($cacheKey);
    }
}
