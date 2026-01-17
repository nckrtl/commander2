<?php

namespace App\Models;

use App\Enums\DataResourceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Resource extends Model
{
    use HasFactory;

    protected $casts = [
        'type' => DataResourceType::class,
    ];

    protected $guarded = [];

    public function credentials()
    {
        return $this->hasMany(DataProviderCredential::class);
    }

    public function properties()
    {
        return $this->hasMany(ResourceProperty::class);
    }

    public function parent()
    {
        return $this->belongsTo(Resource::class);
    }

    public function children()
    {
        return $this->hasMany(Resource::class);
    }

    public function dataProviderCredentials()
    {
        return $this->belongsToMany(DataProviderCredential::class, 'data_provider_credential_data_resource');
    }

    public function resourceTemplate()
    {
        return $this->belongsTo(ResourceTemplate::class);
    }

    public function updatePropertiesConfig($oldResourceTemplateProperties = new Collection())
    {
        $this->properties()->with('resourceTemplateProperty')->get()->each(function (ResourceProperty $property) use ($oldResourceTemplateProperties) {
            if ($property->resourceTemplateProperty === null) {
                $property->delete();

                return;
            }

            $property->updateConfig($oldResourceTemplateProperties->find($property->resource_template_property_id));
        });

        $this->resourceTemplate->properties->each(function ($resourceTemplateProperty) {
            if (! $this->properties->pluck('resource_template_property_id')->contains($resourceTemplateProperty->id)) {
                $this->properties()->create([
                    'key' => $resourceTemplateProperty->key,
                    'label' => $resourceTemplateProperty->label,
                    'value' => null,
                    'type' => $resourceTemplateProperty->type,
                    'config' => $resourceTemplateProperty->config,
                    'data_provider_credential_id' => $resourceTemplateProperty->data_provider_credential_endpoint_id,
                    'data_provider_endpoint_id' => $resourceTemplateProperty->data_provider_endpoint_id,
                    'resource_id' => $this->id,
                    'resource_template_property_id' => $resourceTemplateProperty->id,
                ]);
            }
        });
    }

    public function refreshPropertyValues()
    {
        $this->properties->each(function ($property) {
            $property->refreshValue();
        });
    }
}
