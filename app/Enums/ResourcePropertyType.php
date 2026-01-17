<?php

namespace App\Enums;

use App\Data\ResourcePropertyTypeData;
use App\Data\TextConfigData;

enum ResourcePropertyType: string
{
    case TEXT = 'text';
    case NUMBER = 'number';
    case BOOLEAN = 'boolean';
    case GROUP = 'group';
    case RELATIONSHIP = 'relationship';

    public static function all(): array
    {
        $types = [];

        foreach (self::toArray() as $type) {
            $types[] = new ResourcePropertyTypeData(type: $type->value, label: $type->getLabelByType($type));
        }

        return $types;
    }

    public static function toArray(): array
    {
        return [
            self::TEXT,
            self::NUMBER,
            self::BOOLEAN,
            self::GROUP,
            self::RELATIONSHIP,
        ];
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::TEXT => 'Text',
            self::NUMBER => 'Number',
            self::BOOLEAN => 'Boolean',
            self::GROUP => 'Group',
            self::RELATIONSHIP => 'Relationship',
        };
    }

    public static function getLabelByType($type): string
    {
        return match ($type) {
            self::TEXT => 'Text',
            self::NUMBER => 'Number',
            self::BOOLEAN => 'Boolean',
            self::GROUP => 'Group',
            self::RELATIONSHIP => 'Relationship',
        };
    }

    // public static function propertyConfiguration($propertyType)
    // {
    //     return match ($propertyType) {
    //         self::TEXT => new TextConfigData(),
    //         self::NUMBER => new NumberConfigData(),
    //         self::BOOLEAN => new BooleanConfigData(),
    //     };
    // }
}
