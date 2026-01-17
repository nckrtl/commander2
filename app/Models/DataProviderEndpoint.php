<?php

namespace App\Models;

use App\Data\EndpointParametersData;
use App\Enums\RequestType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataProviderEndpoint extends Model
{
    use HasFactory;

    protected $casts = [
        'config' => 'array',
        'type' => RequestType::class,
    ];

    protected $guarded = [];

    public function dataProvider()
    {
        return $this->belongsTo(DataProvider::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function url(EndpointParametersData $parameters)
    {
        $url = $this->dataProvider->base_url.$this->endpoint;

        foreach ($parameters->url as $key => $value) {
            $url = str_replace('{'.$key.'}', $value, $url);
        }

        return $url;
    }
}
