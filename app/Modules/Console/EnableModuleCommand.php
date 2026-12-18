<?php

namespace App\Modules\Console;

use App\Modules\ModuleManager;
use App\Modules\PermissionSync;
use Illuminate\Console\Command;
use Throwable;

class EnableModuleCommand extends Command
{
    protected $signature = 'module:enable {name : The module, as in its module.json}';

    protected $description = 'Switch a module on and add its permissions';

    public function handle(ModuleManager $modules, PermissionSync $permissions): int
    {
        $name = (string) $this->argument('name');

        if (! $modules->has($name)) {
            $this->components->error("There is no module called [{$name}].");

            return self::FAILURE;
        }

        if ($missing = $modules->missingRequirementsOf($name)) {
            $this->components->error("[{$name}] needs these modules on first: ".implode(', ', $missing).'.');

            return self::FAILURE;
        }

        $modules->setEnabled($name, true);
        $this->components->info("[{$name}] is on.");

        if ($modules->isForcedOff($name)) {
            $this->components->warn("MODULES_DISABLED in .env still keeps [{$name}] off on this server.");
        }

        try {
            $permissions->syncModule($modules->find($name));
            $this->components->info('Its permissions are added and given to the default roles.');
        } catch (Throwable) {
            $this->components->warn('Could not reach the database, so its permissions are not added yet. Run: php artisan db:seed --class=RolesAndPermissionsSeeder');
        }

        $this->components->bulletList([
            'Run php artisan migrate if the module has migrations.',
            'Run php artisan optimize:clear if you cache config or routes.',
        ]);

        return self::SUCCESS;
    }
}
