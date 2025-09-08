<?php

namespace Modules\Plugins\TemplateModule\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Plugins\TemplateModule\Models\TemplateItem;

class TemplateItemCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $templateItem;
    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(TemplateItem $templateItem, $user = null)
    {
        $this->templateItem = $templateItem;
        $this->user = $user ?? auth()->user();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('template-items'),
        ];
    }
}
