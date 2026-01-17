<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StatsUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $stats = [];

    /**
     * Create a new event instance.
     */
    public function __construct()
    {
        $this->stats = [
            'visitors' => random_int(100, 1000),
            'pageViews' => random_int(100, 1000),
            'bounceRate' => random_int(100, 1000),
            'sessionDuration' => random_int(100, 1000),
            'signUps' => random_int(100, 1000),
        ];
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('stats'),
        ];
    }
}
