<?php

namespace Database\Seeders;

use App\Data\ResourcePropertyDataProviderConfigData;
use App\Data\ResourceTemplateData;
use App\Data\ResourceTemplatePropertyData;
use App\Enums\ResourcePropertyType;
use App\Models\DataProvider;
use App\Models\DataProviderCredential;
use App\Models\DataProviderEndpoint;
use App\Models\ResourceTemplate;
use App\Models\ResourceTemplateProperty;
use App\Models\Team;
use Illuminate\Database\Seeder;

class ResourceTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hetznerDataProviderCredentialId = DataProviderCredential::where('data_provider_id', DataProvider::where('name', 'Hetzner')->first()->id)->first()->id;
        $hetznerGetServerEndpointId = DataProviderEndpoint::where('name', 'Get server')->where('data_provider_id', DataProvider::where('name', 'Hetzner')->first()->id)->first()->id;

        $template = ResourceTemplate::factory()->create(
            (new ResourceTemplateData(
                name: 'Server',
                plural_name: 'Servers',
                team_id: Team::first()->id,
            ))->toDatabaseRecordArray()
        );

        $serviceIdsGroup = ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Service provider ids',
                key: 'service_provider_ids',
                type: ResourcePropertyType::GROUP,
                resource_template_id: $template->id,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Hetzner ID',
                key: 'hetzner_id',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $serviceIdsGroup->id,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Forge ID',
                key: 'forge_id',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $serviceIdsGroup->id,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Provider',
                key: 'provider',
                type: ResourcePropertyType::RELATIONSHIP,
                resource_template_id: $template->id,
            ))->toDatabaseRecordArray()
        );

        $networkGroup = ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Network',
                key: 'network',
                type: ResourcePropertyType::GROUP,
                resource_template_id: $template->id,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'IPv4 address',
                key: 'ipv4_address',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $networkGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.public_net.ipv4.ip',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'IPv6 address',
                key: 'ipv6_address',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $networkGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.public_net.ipv6.ip',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        $specsGroup = ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Specs',
                key: 'specs',
                type: ResourcePropertyType::GROUP,
                resource_template_id: $template->id,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'CPUs',
                key: 'cpus',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $specsGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.server_type.cores',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Ram',
                key: 'ram',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $specsGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.server_type.memory',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Disk',
                key: 'disk',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $specsGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.server_type.disk',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        $locationGroup = ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Location',
                key: 'location',
                type: ResourcePropertyType::GROUP,
                resource_template_id: $template->id,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Datacenter',
                key: 'datacenter',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $locationGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.datacenter.location.city',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Country',
                key: 'country',
                type: ResourcePropertyType::TEXT,
                resource_template_id: $template->id,
                parent_id: $locationGroup->id,
                config: new ResourcePropertyDataProviderConfigData(
                    dataKey: 'server.datacenter.location.country',
                    urlParameters: [
                        'serverId' => 'service_provider_ids.hetzner_id',
                    ],
                ),
                data_provider_credential_id: $hetznerDataProviderCredentialId,
                data_provider_endpoint_id: $hetznerDataProviderCredentialId,
            ))->toDatabaseRecordArray()
        );

        ResourceTemplateProperty::factory()->create(
            (new ResourceTemplatePropertyData(
                label: 'Manager',
                key: 'manager',
                type: ResourcePropertyType::RELATIONSHIP,
                resource_template_id: $template->id,
            ))->toDatabaseRecordArray()
        );
    }
}
