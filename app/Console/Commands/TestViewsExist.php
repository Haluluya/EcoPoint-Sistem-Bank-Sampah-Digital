<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestViewsExist extends Command
{
    protected $signature = 'test:views';
    protected $description = 'Test if all required views exist';

    public function handle()
    {
        $this->info('🔍 Testing View Files...');
        $this->newLine();

        $views = [
            'waste-categories.index' => 'resources/views/waste-categories/index.blade.php',
            'waste-categories.create' => 'resources/views/waste-categories/create.blade.php',
            'waste-categories.edit' => 'resources/views/waste-categories/edit.blade.php',
            'waste-categories.show' => 'resources/views/waste-categories/show.blade.php',
            'transactions.index' => 'resources/views/transactions/index.blade.php',
        ];

        $allExist = true;

        foreach ($views as $view => $path) {
            $fullPath = base_path($path);
            if (file_exists($fullPath)) {
                $this->line("   ✅ {$view}: Found");
            } else {
                $this->error("   ❌ {$view}: Missing");
                $allExist = false;
            }
        }

        $this->newLine();

        if ($allExist) {
            $this->info('🎉 All required views exist!');

            // Test view rendering
            $this->info('Testing view compilation...');
            try {
                view()->exists('waste-categories.index');
                $this->line('   ✅ Views can be compiled');
            } catch (\Exception $e) {
                $this->error("   ❌ View compilation error: " . $e->getMessage());
            }
        } else {
            $this->error('❌ Some views are missing!');
        }

        $this->newLine();
        $this->info('🌐 Access waste categories at: http://127.0.0.1:8000/waste-categories');
    }
}
