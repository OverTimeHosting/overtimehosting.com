<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class HomepageSettingsUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $settings;

    public function __construct($settings)
    {
        $this->settings = $settings;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('homepage-settings');
    }
}
