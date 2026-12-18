<?php

namespace App\Modules\Console;

use App\Modules\Module;
use App\Modules\ModuleManager;
use Illuminate\Console\Command;

class ListModulesCommand extends Command
{
    protected $signature = 'module:list';

    protected $description = 'List the modules and whether each one is on';

    public function handle(ModuleManager $modules): int
    {
        $rows = array_map(fn (Module $module) => [
            $module->name,
            match (true) {
                $modules->isForcedOff($module->name) => '<fg=yellow>off (MODULES_DISABLED)</>',
                $modules->isEnabled($module->name) => '<fg=green>on</>',
                default => '<fg=gray>off</>',
            },
            $module->priority,
            implode(', ', $module->requires) ?: '-',
            $module->description,
        ], array_values($modules->all()));

        if ($rows === []) {
            $this->components->info('No modules yet. Make one with: php artisan module:make Blog');

            return self::SUCCESS;
        }

        $this->table(['Module', 'Status', 'Priority', 'Requires', 'Description'], $rows);

        return self::SUCCESS;
    }
}
