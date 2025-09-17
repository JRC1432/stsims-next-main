<?php

namespace App\Events;

use App\Models\ScholarsProfile;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ScholarUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $profile;
    public $changes;
    public $previous;

    public function __construct(ScholarsProfile $profile, array $changes, array $previous)
    {
        $this->profile  = $profile;
        $this->changes  = $changes;
        $this->previous = $previous;
    }
}
