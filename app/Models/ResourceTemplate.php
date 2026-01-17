<?php

namespace App\Models;

use App\Casts\DataResourceTemplatePropertiesCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceTemplate extends Model
{
    use HasFactory;

    // protected $casts = [
    //     'properties' => DataResourceTemplatePropertiesCast::class,
    // ];

    protected $guarded = [];

    public function properties()
    {
        return $this->hasMany(ResourceTemplateProperty::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
