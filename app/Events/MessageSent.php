<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel ("conversation.{$this->message->conversation_id}");
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    // i wrote the code but got lots of error then use cluade 

    public function broadcastWith(): array
    {
        return [
            'id'              => $this->message->id,

            'conversation_id' => $this->message->conversation_id,

            'sender_type'     => $this->message->sender_type,

            'sender_id'       => $this->message->sender_id,


            'body'            => $this->message->body,

            'created_at'      => $this->message->created_at,
        ];
    }
}
