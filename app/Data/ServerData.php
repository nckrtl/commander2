<?php

namespace App\Data;

use App\Enums\ServerStatus;
use App\Models\DataProvider;
use Illuminate\Support\Carbon;
use Spatie\LaravelData\Data;

class ServerData extends Data
{
    public function __construct(
        public ?int $cpus,
        public ?float $cpu_usage,
        public ?int $ram,
        public ?float $ram_usage,
        public ?int $disk,
        public ?float $disk_usage,
        public ?ServerOsData $os,
        public ?string $timezone,
        public ?ServerStatus $status,
        public ServerNetworkData $network,
        public ?Carbon $up_since,
        public ServerLocationData $location,
        public ?DataProvider $provider,
        public ?DataProvider $manager
    ) {
    }
}
