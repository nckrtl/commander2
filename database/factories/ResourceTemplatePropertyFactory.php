<?php

namespace Database\Factories;

use App\Enums\ResourcePropertyType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResourceTemplateProperty>
 */
class ResourceTemplatePropertyFactory extends Factory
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
            'type' => ResourcePropertyType::TEXT,
            'config' => null,
            'resource_template_id' => 1,
            'data_provider_endpoint_id' => null,
            'parent_id' => null,
        ];
    }
}
