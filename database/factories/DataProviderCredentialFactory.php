<?php

namespace Database\Factories;

use App\Models\DataProvider;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DataProviderCredential>
 */
class DataProviderCredentialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dataProvider = DataProvider::first();

        return [
            'name' => $dataProvider->name.' Credential '.$this->faker->unique()->numberBetween(1, 100),
            'credentials' => ['headers' => ['Authorization' => encrypt(config('app.hetzner_api_key'))]],
            'data_provider_id' => $dataProvider->id,
            'team_id' => Team::first()->id,
        ];
    }
}
