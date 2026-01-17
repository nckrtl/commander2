<?php

namespace App\Data;

use App\Enums\UrlParameterType;
use App\Enums\UrlParameterValueFormat;
use App\Enums\UrlParameterValueType;
use Spatie\LaravelData\Data;

class DataProviderEndpointParameterData extends Data
{
    public function __construct(
        public string $label,
        public string $key,
        public UrlParameterType $parameterType,
        public UrlParameterValueType $valueType,
        public bool $required,
        /*
         * @var array<UrlParameterOptionData>|null
         */
        public ?array $options = null,
        public ?UrlParameterValueFormat $format = null,
    ) {
    }
}
