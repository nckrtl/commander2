<?php

namespace App\Models;

use App\Data\DataProviderCredentialData;
use App\Data\DataProviderData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Laravel\Jetstream\Events\TeamCreated;
use Laravel\Jetstream\Events\TeamDeleted;
use Laravel\Jetstream\Events\TeamUpdated;
use Laravel\Jetstream\Jetstream;
use Laravel\Jetstream\Team as JetstreamTeam;

class Team extends JetstreamTeam
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'personal_team',
    ];

    /**
     * The event map for the model.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => TeamCreated::class,
        'updated' => TeamUpdated::class,
        'deleted' => TeamDeleted::class,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'personal_team' => 'boolean',
        ];
    }

    /**
     * Get the owner of the team.
     *
     * @return BelongsTo<User, Team>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Jetstream::userModel(), 'user_id');
    }

    public function dataProviderCredentials()
    {
        return $this->hasMany(DataProviderCredential::class);
    }

    public function resourceTemplates(): HasMany
    {
        return $this->hasMany(ResourceTemplate::class);
    }

    public function resources(): HasManyThrough
    {
        return $this->hasManyThrough(Resource::class, ResourceTemplate::class);
    }

    public function dataProviderCredentialsAsDtos()
    {
        $dataProviderCredentials = $this->dataProviderCredentials()->with('dataProvider.endpoints')->get();

        $dataProviderCredentials->transform(function ($dataProviderCredential) {
            return DataProviderCredentialData::from($dataProviderCredential);
        });

        return $dataProviderCredentials;
    }
}
