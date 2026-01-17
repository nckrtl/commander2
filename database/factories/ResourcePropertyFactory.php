<?php

namespace Database\Factories;

use App\Enums\ResourcePropertyType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResourceProperty>
 */
class ResourcePropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => 'Name',
            'key' => 'name',
            'value' => null,
            'type' => ResourcePropertyType::TEXT,
            'config' => null,
            'parent_id' => null,
            'resource_id' => 1,
            'data_provider_endpoint_id' => null,
            'resource_template_property_id' => null,
        ];
    }
}
