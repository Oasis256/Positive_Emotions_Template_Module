<?php

namespace Modules\Plugins\TemplateModule\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Modules\Plugins\TemplateModule\Models\TemplateItem;
use Modules\Plugins\TemplateModule\Services\TemplateService;

class ProcessTemplateItemJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $templateItem;
    public $timeout = 300; // 5 minutes
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(TemplateItem $templateItem)
    {
        $this->templateItem = $templateItem;
    }

    /**
     * Execute the job.
     */
    public function handle(TemplateService $templateService): void
    {
        try {
            Log::info("Processing template item {$this->templateItem->id} in background job");
            
            // Update status to processing
            $this->templateItem->update(['status' => 'active']);
            
            // Perform the actual processing
            $result = $templateService->processItem($this->templateItem);
            
            if ($result) {
                // Mark as completed
                $this->templateItem->markAsCompleted();
                Log::info("Template item {$this->templateItem->id} processed successfully");
            } else {
                // Mark as failed
                $this->templateItem->update(['status' => 'cancelled']);
                Log::error("Template item {$this->templateItem->id} processing failed");
            }
            
        } catch (\Exception $e) {
            Log::error("Error processing template item {$this->templateItem->id}: " . $e->getMessage());
            
            // Mark as failed
            $this->templateItem->update(['status' => 'cancelled']);
            
            // Re-throw to trigger retry mechanism
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Template item {$this->templateItem->id} job failed permanently: " . $exception->getMessage());
        
        // Mark as failed
        $this->templateItem->update(['status' => 'cancelled']);
        
        // Add failure log
        $this->templateItem->addLog('job_failed', [
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);
    }
}
