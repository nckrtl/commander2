<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DataProviderCredential extends Model
{
    use HasFactory;

     protected $casts = [
         'credentials' => 'encrypted:array',
     ];

    protected $hidden = [
        'credentials',
    ];

    public function dataProvider(): BelongsTo
    {
        return $this->belongsTo(DataProvider::class);
    }

    public function resources(): BelongsToMany
    {
        return $this->belongsToMany(Resource::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function headers(): array
    {
        return collect($this->credentials)['headers']->map(function ($headerValue, $headerKey) {
            if ($headerKey === 'Authorization') {
                return $this->dataProvider->headerPrefix('Authorization').$headerValue;
            }

            return $headerValue;
        })->toArray();
    }
}
