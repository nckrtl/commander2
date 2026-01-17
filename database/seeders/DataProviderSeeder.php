<?php

namespace Database\Seeders;

use App\Data\DataProviderData;
use App\Data\DataProviderHeaderData;
use App\Models\DataProvider;
use Illuminate\Database\Seeder;

class DataProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DataProvider::factory()->create(
            (new DataProviderData(
                name: 'Forge',
                category: 'Server management',
                icon: '/images/data-providers/forge.svg',
                base_url: 'https://forge.laravel.com/api',
                credentials_config: [
                    'headers' => [
                        new DataProviderHeaderData(
                            label: 'API key',
                            key: 'Authorization',
                            prefix: 'Bearer',
                        ),
                    ],
                ],
            ))->toDatabaseRecordArray()
        );

        DataProvider::factory()->create(
            (new DataProviderData(
                name: 'Ploi',
                category: 'Server management',
                icon: '/images/data-providers/ploi.svg',
                base_url: 'https://ploi.io/api',
                credentials_config: [
                    'headers' => [
                        new DataProviderHeaderData(
                            label: 'API key',
                            key: 'Authorization',
                            prefix: 'Bearer',
                        ),
                    ],
                ],
            ))->toDatabaseRecordArray()
        );

        DataProvider::factory()->create(
            (new DataProviderData(
                name: 'Hetzner',
                category: 'Server provider',
                icon: '/images/data-providers/hetzner.svg',
                base_url: 'https://api.hetzner.cloud',
                credentials_config: [
                    'headers' => [
                        new DataProviderHeaderData(
                            label: 'API key',
                            key: 'Authorization',
                            prefix: 'Bearer',
                        ),
                    ],
                ],
            ))->toDatabaseRecordArray()
        );

        DataProvider::factory()->create(
            (new DataProviderData(
                name: 'Oh Dear',
                category: 'Server provider',
                icon: '/images/data-providers/oh-dear.svg',
                base_url: 'https://ohdear.app/api',
                credentials_config: [
                    'headers' => [
                        new DataProviderHeaderData(
                            label: 'API key',
                            key: 'Authorization',
                            prefix: 'Bearer',
                        ),
                    ],
                ],
            ))->toDatabaseRecordArray()
        );
    }
}
