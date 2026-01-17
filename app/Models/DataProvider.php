<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;
Use Illuminate\Database\Eloquent\Relations\HasMany;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;

class DataProvider extends Model
{
    use HasFactory;
    use HasRelationships;

    protected $casts = [
        'credentials_config' => 'array',
    ];

    public function credentials(): HasMany
    {
        return $this->hasMany(DataProviderCredential::class);
    }

    public function dataResources(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations($this->credentials(), (new DataProviderCredential())->resources());
    }

    public function endpoints(): HasMany
    {
        return $this->hasMany(DataProviderEndpoint::class);
    }

    public function keyMetrics(): static
    {
        $keyMetrics = '';

        $resources = $this->dataResources()->get()->groupBy('type');

        foreach ($resources as $type => $resource) {
            $keyMetrics .= $resource->count().' '.$type.', ';
        }

        $this->keyMetrics = $keyMetrics;

        return $this;
    }

    public function headerPrefix(string $headerKey): string
    {
        return collect($this->credentials_config['headers'])->firstWhere('key', $headerKey)['prefix'] ?? '';
    }
}
