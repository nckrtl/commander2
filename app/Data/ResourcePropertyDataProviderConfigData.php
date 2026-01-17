<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class ResourcePropertyDataProviderConfigData extends Data
{
    public function __construct(
        public ?string $dataKey,
        public ?array $urlParameters,
        public mixed $value = null,
    ) {
    }

    public function resolvedUrlParameters(ResourceData $resourceData): array
    {
        return collect($this->urlParameters)
            ->map(function ($parameter) use ($resourceData) {
                return $resourceData->resolvePath($parameter);
            })
            ->toArray();
    }
}
