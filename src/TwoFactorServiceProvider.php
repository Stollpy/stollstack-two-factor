<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Features;

class TwoFactorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/stollstack-two-factor.php',
            'stollstack-two-factor',
        );

        $this->app->singleton(TwoFactorFeature::class);

        $this->ensureFortifyTwoFactorFeature();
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

    /**
     * Ensure Fortify has the two-factor feature enabled with our config options.
     *
     * This allows the package to be the single source of truth for 2FA configuration
     * while Fortify remains an internal implementation detail.
     */
    private function ensureFortifyTwoFactorFeature(): void
    {
        $featureString = Features::twoFactorAuthentication([
            'confirm' => config('stollstack-two-factor.confirm', true),
            'confirmPassword' => config('stollstack-two-factor.confirm_password', true),
        ]);

        $features = config('fortify.features', []);

        if (! in_array($featureString, $features)) {
            $features[] = $featureString;
            config(['fortify.features' => $features]);
        }
    }
}
