<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use StollStack\Feature\FeatureServiceProvider;
use StollStack\Feature\TwoFactor\TwoFactorServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            FeatureServiceProvider::class,
            TwoFactorServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('stollstack.role_checker', \StollStack\Feature\Auth\SpatieRoleChecker::class);
    }
}
