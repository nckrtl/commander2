<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceCredential extends Model
{
    use HasFactory;

    protected $table = 'data_provider_credential_resource';

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function dataProviderCredential(): BelongsTo
    {
        return $this->belongsTo(DataProviderCredential::class);
    }
}
