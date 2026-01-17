<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DataProvider>
 */
class DataProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'icon' => '/images/providers/default.svg',
            'base_url' => fake()->url(),
            'category' => 'server',
            'credentials_config' => [
                'headers' => [
                    [
                        'label' => 'Api key',
                        'key' => 'Authorization',
                        'type' => 'string',
                        'prefix' => 'Bearer ',
                    ],
                ],
            ],
        ];
    }
}
