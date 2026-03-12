<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor;

use Illuminate\Support\ServiceProvider;

class TwoFactorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/stollstack-two-factor.php',
            'stollstack-two-factor',
        );

        $this->app->singleton(TwoFactorFeature::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/stollstack-two-factor.php' => config_path('stollstack-two-factor.php'),
            ], 'stollstack-two-factor-config');

            $this->publishes([
                __DIR__.'/../database/migrations/' => database_path('migrations'),
            ], 'stollstack-two-factor-migrations');

            $this->publishes([
                __DIR__.'/../skills/' => base_path(config('stollstack.skills_path', '.cursor/skills')),
            ], 'stollstack-skills');
        }
    }
}
