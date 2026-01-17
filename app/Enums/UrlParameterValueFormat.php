<?php

namespace App\Enums;

enum UrlParameterValueFormat: string
{
    case ISO8601 = 'iso8601';

    public static function formats(UrlParameterValueType $type): ?array
    {
        return match ($type) {
            UrlParameterValueType::DATETIME => [
                UrlParameterValueFormat::ISO8601,
            ],
            default => null,
        };
    }
}
