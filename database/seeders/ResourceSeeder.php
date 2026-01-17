<?php

namespace Database\Seeders;

use App\Data\ResourceData;
use App\Data\ResourcePropertyData;
use App\Models\Resource;
use App\Models\ResourceTemplate;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $forgeResource = Resource::factory()->create(
            (new ResourceData(
                name: 'Forge 1',
                resource_template_id: ResourceTemplate::find(1)->id,
            ))->toDatabaseRecordArray(),
        );

        ResourceTemplate::find(1)->properties->each(function ($property) use ($forgeResource) {
            $forgeResource->properties()->create(
                (new ResourcePropertyData(
                    label: $property->label,
                    key: $property->key,
                    value: match (true) {
                        $property->key === 'hetzner_id' => 48421476,
                        $property->key === 'forge_id' => 796029,
                        $property->key === 'provider' => 'dataProviderCredential:3',
                        $property->key === 'manager' => 'dataProviderCredential:1',
                        default => null,
                    },
                    type: $property->type,
                    config: $property->config,
                    parent_id: $property->parent_id,
                    resource_id: $forgeResource->id,
                    resource_template_property_id: $property->id,
                    data_provider_credential_id: $property->data_provider_credential_id,
                    data_provider_endpoint_id: $property->data_provider_endpoint_id,
                ))->toDatabaseRecordArray(),
            );
        });
    }
}
