<?php

namespace App\Data;

use App\Enums\WebsiteStatus;
use Spatie\LaravelData\Data;

class WebsiteData extends Data
{
    public function __construct(
        public string $url,
        public WebsiteStatus $status,
        public ?string $domainProvider = null,
        public ?string $dnsProvider = null,
        public ?string $githubRepository = null,
        public ?SiteHealthData $health = null,
        public ?int $users = 0,
        public ?int $visitors = 0,
        public ?int $emails_sent = 0,
        public ?int $open_pull_requests = 0,
        public ?int $open_issues = 0,
        public ?int $jobs_in_queue = 0,
        public ?int $errors_past_24_hours = 0,
        public ?float $uptime = 0,
        public int $response_time = 0,
    ) {
    }
}
