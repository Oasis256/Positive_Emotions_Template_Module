<?php

namespace Modules\Plugins\TemplateModule\Database\Seeders;

use Illuminate\Database\Seeder;

class TemplateModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample template items
        $templateItems = [
            [
                'name' => 'Sample Template Item 1',
                'description' => 'This is a sample template item for demonstration purposes',
                'type' => 'standard',
                'status' => 'pending',
                'priority' => 5,
                'data' => ['sample' => true, 'category' => 'demo'],
                'metadata' => ['source' => 'seeder', 'version' => '1.0'],
                'due_date' => now()->addDays(7),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'High Priority Template Item',
                'description' => 'This is a high priority template item',
                'type' => 'priority',
                'status' => 'active',
                'priority' => 9,
                'data' => ['urgent' => true, 'category' => 'priority'],
                'metadata' => ['source' => 'seeder', 'version' => '1.0'],
                'due_date' => now()->addDays(2),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Batch Processing Item',
                'description' => 'This item is part of a batch processing workflow',
                'type' => 'batch',
                'status' => 'pending',
                'priority' => 6,
                'data' => ['batch_id' => 'batch_001', 'category' => 'batch'],
                'metadata' => ['source' => 'seeder', 'version' => '1.0'],
                'due_date' => now()->addDays(5),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($templateItems as $item) {
            TemplateItem::create($item);
        }

        // Create template configurations
        $configurations = [
            [
                'key' => 'default_template_type',
                'value' => 'standard',
                'description' => 'Default template type for new items',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'max_priority_level',
                'value' => '10',
                'description' => 'Maximum priority level for template items',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'auto_assign_enabled',
                'value' => 'true',
                'description' => 'Enable automatic assignment of template items',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('template_configurations')->insert($configurations);

        $this->command->info('Template module seeded successfully!');
    }
}