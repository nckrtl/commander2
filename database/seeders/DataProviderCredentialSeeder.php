<?php

namespace Database\Seeders;

use App\Data\DataProviderCredentialData;
use App\Enums\DataProviderCredentialStatus;
use App\Models\DataProvider;
use App\Models\DataProviderCredential;
use App\Models\Team;
use Illuminate\Database\Seeder;

class DataProviderCredentialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DataProviderCredential::factory()->create(
            (new DataProviderCredentialData(
                name: 'Forge - Main',
                credentials: ['headers' => ['Authorization' => config('app.forge_api_key')]],
                data_provider_id: DataProvider::where('name', 'Forge')->first()->id,
                team_id: Team::first()->id,
            ))->toDatabaseRecordArray()
        );

        DataProviderCredential::factory()->create(
            (new DataProviderCredentialData(
                name: 'Ploi - Main',
                credentials: ['headers' => ['Authorization' => config('app.ploi_api_key')]],
                data_provider_id: DataProvider::where('name', 'Ploi')->first()->id,
                team_id: Team::first()->id,
            ))->toDatabaseRecordArray()
        );

        DataProviderCredential::factory()->create(
            (new DataProviderCredentialData(
                name: 'Hetzner - Main',
                credentials: ['headers' => ['Authorization' => config('app.hetzner_api_key')]],
                data_provider_id: DataProvider::where('name', 'Hetzner')->first()->id,
                team_id: Team::first()->id,
            ))->toDatabaseRecordArray()
        );

        DataProviderCredential::factory()->create(
            (new DataProviderCredentialData(
                name: 'Oh Dear - Main',
                credentials: ['headers' => ['Authorization' => config('app.oh_dear_api_key')]],
                data_provider_id: DataProvider::where('name', 'Oh Dear')->first()->id,
                team_id: Team::first()->id,
            ))->toDatabaseRecordArray()
        );
    }
}
