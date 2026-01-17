<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class Setup extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'livtoff:setup {appName} {appUrl} {databaseName} {runMigrations} {secureSite}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function promptForMissingArgumentsUsing(): array
    {
        $tld = Process::run('herd tld')->output();

        return [
            'appName' => fn () => text(
                label: 'What would you like the app name to be?',
            ),
            'appUrl' => fn () => text(
                label: 'What would you like the app url to be?',
                default: basename(base_path()).'.'.$tld,
                validate: fn (string $value) => match (true) {
                    $this->isValidDomain($value) => 'The domain is invalid',
                    default => null
                }
            ),
            'databaseName' => fn () => text(
                label: 'What would you like the database name to be?',
                default: basename(base_path()),
            ),
            'runMigrations' => fn () => select(
                label: 'Would you like to run the migrations?',
                options: ['yes', 'no'],
                default: 'yes',
            ),
            'secureSite' => fn () => select(
                label: 'Would you like to secure the site?',
                options: ['yes', 'no'],
                default: 'yes',
            ),
        ];
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $fileContent = File::get(base_path('.env.example'));
        $newFileContent = str_replace('Raptor', trim($this->argument('appName')), $fileContent);
        $newFileContent = str_replace('raptor.livtoff.test', trim($this->argument('appUrl')), $newFileContent);
        $newFileContent = str_replace('CACHE_PREFIX=raptor', 'CACHE_PREFIX='.Str::slug(trim($this->argument('appName')), '_'), $newFileContent);
        str_replace('DB_DATABASE=information_schema', 'DB_DATABASE='.trim($this->argument('databaseName')), $newFileContent);

        if ($this->argument('runMigrations') === 'yes') {
            Artisan::call('migrate --force');
        }

        if ($this->argument('secureSite') === 'yes') {
            $this->info('Prompting for the password to secure the site:');
            Process::run('herd secure');
        }

        Artisan::call('key:generate');
    }

    private function isValidDomain($domain)
    {
        // Add possible schemes
        if (! preg_match("/^http(s)?:\/\//", (string) $domain)) {
            $domain = 'http://'.$domain;
        }

        return (bool) filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME);
    }

    private function databaseDoesNotExist()
    {
        $databaseName = trim($this->argument('databaseName'));

        return empty(DB::select("SHOW DATABASES LIKE '$databaseName'"));
    }
}
