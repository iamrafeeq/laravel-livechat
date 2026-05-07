<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_type',
        'sender_id',
        'body',
        'attachments',
        'read_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'read_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    // sender_id is a string (guest_id or user id depending on sender_type)
    public function sender()
    {
        return match ($this->sender_type) {
            'guest' => $this->belongsTo(Guest::class, 'sender_id', 'guest_id'),
            'agent' => $this->belongsTo(User::class, 'sender_id'),
            default => null,
        };
    }
}
