<?php

namespace App\Modules\Console;

use App\Modules\ModuleManager;
use Illuminate\Console\Command;

class DisableModuleCommand extends Command
{
    protected $signature = 'module:disable {name : The module, as in its module.json}';

    protected $description = 'Switch a module off. Its data and permissions stay in the database';

    public function handle(ModuleManager $modules): int
    {
        $name = (string) $this->argument('name');

        if (! $modules->has($name)) {
            $this->components->error("There is no module called [{$name}].");

            return self::FAILURE;
        }

        if ($dependents = $modules->dependentsOf($name)) {
            $this->components->error("These modules need [{$name}], switch them off first: ".implode(', ', $dependents).'.');

            return self::FAILURE;
        }

        $modules->setEnabled($name, false);

        $this->components->info("[{$name}] is off. Its pages answer 404 and it is gone from the menu.");
        $this->components->bulletList([
            'Run php artisan optimize:clear if you cache config or routes.',
        ]);

        return self::SUCCESS;
    }
}
