<?php

namespace Modules\Plugins\TemplateModule\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Plugins\TemplateModule\Models\TemplateItem;

class TemplateItemCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $templateItem;

    /**
     * Create a new notification instance.
     */
    public function __construct(TemplateItem $templateItem)
    {
        $this->templateItem = $templateItem;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Template Item Assigned')
            ->greeting('Hello!')
            ->line('A new template item has been assigned to you.')
            ->line("Item: {$this->templateItem->name}")
            ->line("Priority: {$this->templateItem->priority_text}")
            ->line("Due Date: {$this->templateItem->due_date?->format('Y-m-d H:i') ?? 'No due date'}")
            ->action('View Item', url("/template-items/{$this->templateItem->id}"))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'template_item_id' => $this->templateItem->id,
            'name' => $this->templateItem->name,
            'priority' => $this->templateItem->priority,
            'due_date' => $this->templateItem->due_date,
            'type' => 'template_item_created'
        ];
    }
}
