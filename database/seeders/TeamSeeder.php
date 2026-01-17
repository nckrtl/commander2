<?php

namespace Database\Seeders;

use App\Data\UserData;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ray((new UserData(
            name: 'Nick',
            email: 'nick@platform11.nl',
            current_team_id: 1,
            password: bcrypt('password'),
        ))->toArray());

        Team::factory()->create([
            'name' => 'Platform11',
            'personal_team' => true,
        ])->belongsTo(User::factory()->create(
            (new UserData(
                name: 'Nick',
                email: 'nick@platform11.nl',
                current_team_id: 1,
                password: bcrypt('password'),
            ))->toDatabaseRecordArray()
        ));
    }
}
