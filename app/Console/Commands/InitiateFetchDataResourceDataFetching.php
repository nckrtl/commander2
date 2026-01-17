<?php

namespace App\Console\Commands;

use App\Jobs\RefreshDataResourceProperties;
use App\Models\Resource;
use Illuminate\Console\Command;

class InitiateFetchDataResourceDataFetching extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:initiatie-data-resource-data-fetching';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dataResources = Resource::all();

        foreach ($dataResources as $dataResource) {
            dispatch(new RefreshDataResourceProperties($dataResource));
        }
    }
}
