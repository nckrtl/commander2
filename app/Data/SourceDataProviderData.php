<?php

namespace App\Data;

class SourceDataProviderData extends SourceConfigData
{
    public function __construct(
        public int $resource_credential_id,
        public string $endpoint,
        public string $dataKey,
        public ?array $valueModifiers = []
    ) {
    }
}
