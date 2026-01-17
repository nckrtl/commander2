<?php

namespace App\Data;

use App\Models\Team;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UserData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public int $current_team_id,
        public Team|Optional|null $currentTeam = null,
        public int|Optional|null $id = null,
        public string|Optional|null $password = null,
    ) {
    }

    public function toDatabaseRecordArray(): array
    {
        return $this->except('currentTeam', 'id')->toArray();
    }
}
