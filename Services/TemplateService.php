<?php

namespace Modules\Plugins\TemplateModule\Services;

use Modules\Plugins\TemplateModule\Models\TemplateItem;
use Modules\Plugins\TemplateModule\Jobs\ProcessTemplateItemJob;
use Modules\Plugins\TemplateModule\Events\TemplateItemCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class TemplateService
{
    /**
     * Create a new service instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Create a new template item
     */
    public function createItem(array $data): TemplateItem
    {
        $item = TemplateItem::create($data);
        
        // Fire event
        event(new TemplateItemCreated($item));
        
        Log::info("Template item created: {$item->id}");
        
        return $item;
    }

    /**
     * Get items to process
     */
    public function getItemsToProcess(int $limit = 100, bool $force = false): Collection
    {
        $query = TemplateItem::pending();
        
        if (!$force) {
            $query->where('created_at', '>=', now()->subDays(7));
        }
        
        return $query->limit($limit)->get();
    }

    /**
     * Process a single item
     */
    public function processItem(TemplateItem $item): bool
    {
        try {
            Log::info("Processing template item: {$item->id}");
            
            // Simulate processing logic
            $this->performProcessingLogic($item);
            
            // Add processing log
            $item->addLog('processed', [
                'processed_at' => now(),
                'processing_time' => microtime(true)
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error("Error processing item {$item->id}: " . $e->getMessage());
            
            $item->addLog('processing_failed', [
                'error' => $e->getMessage(),
                'failed_at' => now()
            ]);
            
            return false;
        }
    }

    /**
     * Queue item for background processing
     */
    public function queueItemForProcessing(TemplateItem $item): void
    {
        ProcessTemplateItemJob::dispatch($item);
        
        $item->addLog('queued_for_processing', [
            'queued_at' => now()
        ]);
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        return [
            'total' => TemplateItem::count(),
            'pending' => TemplateItem::pending()->count(),
            'active' => TemplateItem::active()->count(),
            'completed' => TemplateItem::completed()->count(),
            'overdue' => TemplateItem::dueSoon(0)->count(),
            'high_priority' => TemplateItem::highPriority()->count()
        ];
    }

    /**
     * Export data
     */
    public function exportData(array $filters = []): Collection
    {
        $query = TemplateItem::query();
        
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }
        
        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
        
        return $query->with(['customer', 'assignedUser'])->get();
    }

    /**
     * Perform the actual processing logic
     */
    private function performProcessingLogic(TemplateItem $item): void
    {
        // Simulate processing time
        sleep(1);
        
        // Update item data based on type
        switch ($item->type) {
            case 'standard':
                $item->update(['data' => array_merge($item->data ?? [], ['processed' => true])]);
                break;
                
            case 'priority':
                $item->update(['priority' => min(10, $item->priority + 1)]);
                break;
                
            case 'batch':
                // Batch processing logic
                $this->processBatchItem($item);
                break;
        }
    }

    /**
     * Process batch items
     */
    private function processBatchItem(TemplateItem $item): void
    {
        // Find related batch items
        $batchItems = TemplateItem::where('type', 'batch')
            ->where('customer_id', $item->customer_id)
            ->where('status', 'pending')
            ->get();
        
        // Process all batch items together
        foreach ($batchItems as $batchItem) {
            $batchItem->update(['data' => array_merge($batchItem->data ?? [], ['batch_processed' => true])]);
        }
    }
}