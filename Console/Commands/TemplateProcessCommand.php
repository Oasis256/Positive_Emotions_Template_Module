<?php

namespace Modules\Plugins\TemplateModule\Console\Commands;

use Illuminate\Console\Command;
use Modules\Plugins\TemplateModule\Services\TemplateService;

class TemplateProcessCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'template:process 
                            {--batch-size=100 : Number of items to process in each batch}
                            {--force : Force processing even if items are already processed}
                            {--dry-run : Show what would be processed without actually processing}';

    /**
     * The console command description.
     */
    protected $description = 'Process template items in batches with various options';

    protected $templateService;

    public function __construct(TemplateService $templateService)
    {
        parent::__construct();
        $this->templateService = $templateService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting Template Processing...');
        
        $batchSize = $this->option('batch-size');
        $force = $this->option('force');
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No actual processing will occur');
        }
        
        // Get items to process
        $items = $this->templateService->getItemsToProcess($batchSize, $force);
        
        if ($items->isEmpty()) {
            $this->info('✅ No items to process');
            return 0;
        }
        
        $this->info("📊 Found {$items->count()} items to process");
        
        // Create progress bar
        $progressBar = $this->output->createProgressBar($items->count());
        $progressBar->start();
        
        $processed = 0;
        $errors = 0;
        
        foreach ($items as $item) {
            try {
                if (!$dryRun) {
                    $this->templateService->processItem($item);
                }
                $processed++;
            } catch (\Exception $e) {
                $errors++;
                $this->error("❌ Error processing item {$item->id}: " . $e->getMessage());
            }
            
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->newLine(2);
        
        // Summary
        $this->info("📈 Processing Summary:");
        $this->line("   ✅ Processed: {$processed}");
        $this->line("   ❌ Errors: {$errors}");
        $this->line("   📊 Total: {$items->count()}");
        
        if ($dryRun) {
            $this->warn('🔍 This was a dry run - no actual changes were made');
        }
        
        return $errors > 0 ? 1 : 0;
    }
}
