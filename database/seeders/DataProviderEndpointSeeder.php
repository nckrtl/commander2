<?php

namespace Database\Seeders;

use App\Data\DataProviderEndpointData;
use App\Data\DataProviderEndpointParameterData;
use App\Data\UrlParameterOptionData;
use App\Enums\RequestType;
use App\Enums\UrlParameterType;
use App\Enums\UrlParameterValueFormat;
use App\Enums\UrlParameterValueType;
use App\Models\DataProvider;
use App\Models\DataProviderEndpoint;
use Illuminate\Database\Seeder;

class DataProviderEndpointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createForgeEndpoints();
        $this->createHetznerEndpoints();
        $this->createOhDearEndpoints();
    }

    private function createForgeEndpoints(): void
    {
        DataProviderEndpoint::factory()->create(
            (new DataProviderEndpointData(
                name: 'Get server',
                type: RequestType::GET,
                endpoint: '/v1/servers/{serverId}',
                config: [
                    new DataProviderEndpointParameterData(
                        label: 'Server ID',
                        key: 'serverId',
                        parameterType: UrlParameterType::URL,
                        valueType: UrlParameterValueType::NUMBER,
                        required: true,
                    ),
                ],
                data_provider_id: DataProvider::where('name', 'Forge')->first()->id,
            ))->toDatabaseRecordArray()
        );

        DataProviderEndpoint::factory()->create(
            (new DataProviderEndpointData(
                name: 'Get site',
                type: RequestType::GET,
                endpoint: '/v1/servers/{serverId}/sites/{siteId}',
                config: [
                    new DataProviderEndpointParameterData(
                        label: 'Server ID',
                        key: 'serverId',
                        parameterType: UrlParameterType::URL,
                        valueType: UrlParameterValueType::NUMBER,
                        required: true,
                    ),
                    new DataProviderEndpointParameterData(
                        label: 'Site ID',
                        key: 'siteId',
                        parameterType: UrlParameterType::URL,
                        valueType: UrlParameterValueType::NUMBER,
                        required: true,
                    ),
                ],
                data_provider_id: DataProvider::where('name', 'Forge')->first()->id,
            ))->toDatabaseRecordArray()
        );
    }

    private function createHetznerEndpoints(): void
    {
        DataProviderEndpoint::factory()->create(
            (new DataProviderEndpointData(
                name: 'Get server',
                type: RequestType::GET,
                endpoint: '/v1/servers/{serverId}',
                config: [
                    new DataProviderEndpointParameterData(
                        label: 'Server ID',
                        key: 'serverId',
                        parameterType: UrlParameterType::URL,
                        valueType: UrlParameterValueType::NUMBER,
                        required: true,
                    ),
                ],
                data_provider_id: DataProvider::where('name', 'Hetzner')->first()->id,
            ))->toDatabaseRecordArray()
        );

        DataProviderEndpoint::factory()->create(
            (new DataProviderEndpointData(
                name: 'Get server metrics',
                type: RequestType::GET,
                endpoint: '/v1/servers/{serverId}/metrics',
                config: [
                    new DataProviderEndpointParameterData(
                        label: 'Server ID',
                        key: 'serverId',
                        parameterType: UrlParameterType::URL,
                        valueType: UrlParameterValueType::NUMBER,
                        required: true,
                    ),
                    new DataProviderEndpointParameterData(
                        label: 'Type',
                        key: 'type',
                        parameterType: UrlParameterType::QUERY,
                        valueType: UrlParameterValueType::TEXT,
                        required: true,
                        options: [
                            new UrlParameterOptionData(
                                value: 'cpu',
                                label: 'CPU',
                            ),
                            new UrlParameterOptionData(
                                value: 'disk',
                                label: 'Disk',
                            ),
                            new UrlParameterOptionData(
                                value: 'network',
                                label: 'Network',
                            ),
                        ],
                    ),
                    new DataProviderEndpointParameterData(
                        label: 'From',
                        key: 'from',
                        parameterType: UrlParameterType::QUERY,
                        valueType: UrlParameterValueType::DATETIME,
                        required: true,
                        format: UrlParameterValueFormat::ISO8601,
                    ),
                ],
                data_provider_id: DataProvider::where('name', 'Hetzner')->first()->id,
            ))->toDatabaseRecordArray()
        );
    }

    private function createOhDearEndpoints(): void
    {
        DataProviderEndpoint::factory()->create(
            (new DataProviderEndpointData(
                name: 'Get site',
                type: RequestType::GET,
                endpoint: '/sites/{siteId}',
                config: [
                    new DataProviderEndpointParameterData(
                        label: 'Site ID',
                        key: 'siteId',
                        parameterType: UrlParameterType::URL,
                        valueType: UrlParameterValueType::TEXT,
                        required: true,
                    ),
                ],
                data_provider_id: DataProvider::where('name', 'Oh Dear')->first()->id,
            ))->toDatabaseRecordArray()
        );
    }
}
