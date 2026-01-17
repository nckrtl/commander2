<?php

namespace App\Console\Commands;

use App\Models\Team;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Str;

use function Laravel\Prompts\search;
use function Laravel\Prompts\text;

class MakeUser extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:user {team} {email} {name} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function promptForMissingArgumentsUsing(): array
    {
        return [
            'team' => fn () => search(
                label: 'Select a team:',
                options: fn ($value) => strlen($value) > 0
                    ? Team::where('name', 'like', "%{$value}%")->pluck('name', 'id')->all()
                    : ['New team']
            ),
            'email' => fn () => text(
                label: 'Email:',
                validate: fn (string $value) => match (true) {
                    User::where('email', $value)->exists() => 'The email address is already in use',
                    default => null
                }
            ),
            'name' => ['Name:', 'John Doe'],
            'password' => fn () => text(
                label: 'Password:',
                hint: 'Leave empty to let the user choose their own password',
            ),
        ];
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $user = User::create([
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => $this->argument('password') ?? Str::random(16),
        ]);

        if ($this->argument('team') === 'New team') {
            $team = Team::create([
                'name' => $this->argument('name').'\'s Team',
            ]);
            $team->owner()->associate($user);
        } else {
            $team = Team::find($this->argument('team'));
            $team->users()->attach($user);
        }

        $user->currentTeam()->associate($team)->save();

        $this->info($user->name.' has been created and added to team '.$team->name);
    }
}
