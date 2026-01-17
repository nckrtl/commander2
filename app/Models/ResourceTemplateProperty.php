<?php

namespace App\Models;

use App\Data\ResourcePropertyDataProviderConfigData;
use App\Enums\ResourcePropertyType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceTemplateProperty extends Model
{
    use HasFactory;

    protected $casts = [
        'config' => ResourcePropertyDataProviderConfigData::class,
        'type' => ResourcePropertyType::class,
    ];

    protected $guarded = [];
}
