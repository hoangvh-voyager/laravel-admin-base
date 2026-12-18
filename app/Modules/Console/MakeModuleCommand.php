<?php

namespace App\Modules\Console;

use App\Modules\ModuleManager;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeModuleCommand extends Command
{
    protected $signature = 'module:make
        {name : The module name in StudlyCase, for example Blog or Invoices}
        {--model= : The main model, singular. Defaults to the singular of the name}';

    protected $description = 'Create a new module with a model, repository, service, controller, page and test';

    public function handle(ModuleManager $modules, Filesystem $files): int
    {
        $module = Str::studly((string) $this->argument('name'));

        if ($module === '' || ! preg_match('/^[A-Z][A-Za-z0-9]*$/', $module)) {
            $this->components->error('Use a StudlyCase name with letters and numbers only, like Blog.');

            return self::FAILURE;
        }

        $path = $modules->path($module);

        if ($files->exists($path)) {
            $this->components->error("[{$path}] already exists.");

            return self::FAILURE;
        }

        $model = Str::studly((string) ($this->option('model') ?: Str::singular($module)));
        $slug = Str::kebab($module);

        $replace = [
            '{{ module }}' => $module,
            '{{ model }}' => $model,
            '{{ slug }}' => $slug,
            '{{ title }}' => Str::headline($module),
            '{{ table }}' => Str::snake(Str::pluralStudly($model)),
        ];

        $targets = [
            'module.json.stub' => 'module.json',
            'provider.stub' => "Providers/{$module}ServiceProvider.php",
            'model.stub' => "Models/{$model}.php",
            'migration.stub' => 'database/migrations/'.now()->format('Y_m_d_His').'_create_'.$replace['{{ table }}'].'_table.php',
            'repository-contract.stub' => "Repositories/Contracts/{$model}Repository.php",
            'repository.stub' => "Repositories/Eloquent{$model}Repository.php",
            'service.stub' => "Services/{$model}Service.php",
            'controller.stub' => "Http/Controllers/{$model}Controller.php",
            'routes.stub' => 'routes/web.php',
            'page.stub' => "resources/js/pages/{$slug}/index.tsx",
            'test.stub' => "Tests/Feature/{$module}ModuleTest.php",
        ];

        foreach ($targets as $stub => $target) {
            $contents = strtr($files->get(__DIR__.'/../stubs/'.$stub), $replace);

            $files->ensureDirectoryExists(dirname($path.'/'.$target));
            $files->put($path.'/'.$target, $contents);
        }

        $modules->refresh();
        $modules->setEnabled($module, false);

        $this->components->info("Module [{$module}] created in modules/{$module}. It starts switched off.");
        $this->components->bulletList([
            "php artisan module:enable {$module}",
            'php artisan migrate',
            'npm run dev, then open /admin/'.$slug,
        ]);

        return self::SUCCESS;
    }
}
