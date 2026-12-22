<?php

namespace Siteinel\Guard;

use Illuminate\Support\Facades\Artisan;
use InEngine\Modulus\ModuleServiceProvider;
use Siteinel\Laravel\Siteinel;
use Siteinel\Laravel\SiteinelServiceProvider;
use Spatie\LaravelPackageTools\Package;

/**
 * Siteinel as an InEngine module. siteinel/laravel does the work; while this module is installed, it waits
 * for the module to be enabled before it protects anything.
 */
class GuardServiceProvider extends ModuleServiceProvider
{
    public const VERSION = '0.1.0-beta.3';

    public function configurePackage(Package $package): void
    {
        $package->name('guard');
    }

    public function packageBooted(): void
    {
        // After an update, `php artisan migrate` brings new tables as well.
        Siteinel::useClient('inengine', self::VERSION);
        $this->loadMigrationsFrom(SiteinelServiceProvider::migrations());
        SiteinelServiceProvider::protect($this->app);
    }

    /** Enabling brings the tables. Modulus itself only runs migrations from a module's own folder. */
    public function activating(string $package): void
    {
        Artisan::call('migrate', ['--path' => SiteinelServiceProvider::migrations(), '--realpath' => true, '--force' => true]);
    }

    /** @return list<string> */
    public function modulusManualAttentionItems(): array
    {
        return [
            'Siteinel: run `php artisan siteinel:connect` with a setup code to receive list updates.',
            'Siteinel: to protect only some pages, set "only" in config/siteinel.php. With cached config or routes, cache them again.',
            'Siteinel: behind a CDN or load balancer, set the trusted proxies of the host.',
        ];
    }

    protected function modulusPackageName(): string
    {
        return 'siteinel/guard';
    }
}
