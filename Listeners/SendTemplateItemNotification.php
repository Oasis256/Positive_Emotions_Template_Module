<?php

namespace Modules\Plugins\TemplateModule\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Modules\Plugins\TemplateModule\Events\TemplateItemCreated;
use Modules\Plugins\TemplateModule\Notifications\TemplateItemCreatedNotification;

class SendTemplateItemNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TemplateItemCreated $event): void
    {
        // Send notification to assigned user if different from creator
        if ($event->templateItem->assigned_to && 
            $event->templateItem->assigned_to !== $event->user->id) {
            
            $assignedUser = \App\Models\User::find($event->templateItem->assigned_to);
            if ($assignedUser) {
                $assignedUser->notify(new TemplateItemCreatedNotification($event->templateItem));
            }
        }

        // Log the creation
        $event->templateItem->addLog('created', [
            'created_by' => $event->user->id,
            'assigned_to' => $event->templateItem->assigned_to
        ]);
    }
}
