<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DataProviderEndpoint>
 */
class DataProviderEndpointFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Get server',
            'type' => 'GET',
            'endpoint' => '/api/v1/servers/{id}',
            'config' => [
                'required' => [
                    [
                        'label' => 'Server ID',
                        'key' => 'id',
                        'type' => 'string',
                    ],
                ],
            ],
            'data_provider_id' => \App\Models\DataProvider::where('name', 'Forge')->first()->id,
        ];
    }
}
