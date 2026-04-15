<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ActivityCompleted implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('manubu-feed'),
        ];
    }

    public function broadcastAs(): string
    {
        $eventType = $this->payload['event_type'] ?? 'completed';

        return match ($eventType) {
            'failed' => 'activity.failed',
            default => 'activity.completed',
        };
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}