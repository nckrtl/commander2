<?php

namespace App\Models;

use App\Data\EndpointParametersData;
use App\Data\ResourceData;
use App\Data\ResourcePropertyDataProviderConfigData;
use App\Enums\ResourcePropertyType;
use App\Jobs\RefreshResourceProperty;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceProperty extends Model
{
    use HasFactory;

    protected $casts = [
        'config' => ResourcePropertyDataProviderConfigData::class,
        'type' => ResourcePropertyType::class,
    ];

    protected $guarded = [];

    public function resourceTemplateProperty()
    {
        return $this->belongsTo(ResourceTemplateProperty::class);
    }

    public function parent()
    {
        return $this->belongsTo(ResourceProperty::class, 'parent_id');
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function dataProviderCredential()
    {
        return $this->belongsTo(DataProviderCredential::class);
    }

    public function dataProviderEndpoint()
    {
        return $this->belongsTo(DataProviderEndpoint::class);
    }

    public function updateConfig($previousResourceTemplatePropertyVersion)
    {
        if (! $this->resourceTemplateProperty) {
            return;
        }

        //Only update properties that have the same properties as the previous version of the related resource template property

        if ($previousResourceTemplatePropertyVersion->key === $this->key) {
            $this->key = $this->resourceTemplateProperty->key;
        }

        if ($previousResourceTemplatePropertyVersion->label === $this->label) {
            $this->label = $this->resourceTemplateProperty->label;
        }

        if ($previousResourceTemplatePropertyVersion->type === $this->type) {
            $this->type = $this->resourceTemplateProperty->type;
        }

        if ($previousResourceTemplatePropertyVersion->config === $this->config) {
            $this->config = $this->resourceTemplateProperty->config;
        }

        if ($previousResourceTemplatePropertyVersion->parent_id === $this->parent?->resource_template_property_id) {
            $this->parent_id = ResourceProperty::where('resource_id', $this->resource_id)->where('resource_template_property_id', $this->resourceTemplateProperty->parent_id)->first()?->id;
        }

        if ($previousResourceTemplatePropertyVersion->data_provider_credential_id === $this->data_provider_credential_id) {
            $this->data_provider_credential_id = $this->resourceTemplateProperty->data_provider_credential_id;
        }

        if ($previousResourceTemplatePropertyVersion->data_provider_endpoint_id === $this->data_provider_endpoint_id) {
            $this->data_provider_endpoint_id = $this->resourceTemplateProperty->data_provider_endpoint_id;
        }

        $this->save();
    }

    public function endpointUrl()
    {
        if (! $this->data_provider_endpoint_id) {
            return null;
        }

        return $this->dataProviderEndpoint->url(
            EndpointParametersData::from([
                'url' => $this->config->resolvedUrlParameters(
                    ResourceData::from($this->resource->load('properties'))->nestProperties(withValuesOnly: true)
                ),
            ])
        );
    }

    public function refreshValue()
    {
        if (! $this->data_provider_credential_id && ! $this->data_provider_endpoint_id) {
            return;
        }

        dispatch(new RefreshResourceProperty($this));
    }
}
