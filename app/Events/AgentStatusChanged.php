<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AgentStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(

        public User $agent,

        public string $status
    ) {}

    // fisrt wrote by me then make sure code works to check this used cluade

    public function broadcastOn(): array
    {
        $this->agent->loadMissing('departments');

        $channels = $this->agent->departments

            ->map(fn($dept) => new PresenceChannel("department.{$dept->id}"))
            ->all();

        $channels[] = new PrivateChannel('admin.status');

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'agent.status';
    }

    public function broadcastWith(): array
    {
        return [
            'id'     => $this->agent->id,


            'name'   => $this->agent->name,

            
            'status' => $this->status,
        ];
    }
}
