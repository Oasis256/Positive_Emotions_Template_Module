<?php

namespace Modules\Plugins\TemplateModule\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TemplateItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
            'status_badge' => $this->status_badge,
            'priority' => $this->priority,
            'priority_text' => $this->priority_text,
            'data' => $this->data,
            'metadata' => $this->metadata,
            'due_date' => $this->due_date?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'is_overdue' => $this->is_overdue,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            
            // Relationships
            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'email' => $this->customer->email
                ];
            }),
            
            'assigned_user' => $this->whenLoaded('assignedUser', function () {
                return [
                    'id' => $this->assignedUser->id,
                    'name' => $this->assignedUser->name,
                    'email' => $this->assignedUser->email
                ];
            }),
            
            'logs' => $this->whenLoaded('logs', function () {
                return $this->logs->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'action' => $log->action,
                        'data' => $log->data,
                        'created_at' => $log->created_at->toISOString()
                    ];
                });
            }),
            
            // Computed fields
            'can_be_deleted' => $this->canBeDeleted(),
            'processing_time' => $this->when($this->completed_at, function () {
                return $this->created_at->diffInMinutes($this->completed_at);
            })
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     */
    public function with($request): array
    {
        return [
            'meta' => [
                'version' => '1.0.0',
                'generated_at' => now()->toISOString()
            ]
        ];
    }
}
