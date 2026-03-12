<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\TwoFactor\TwoFactorFeature;

class TwoFactorFeatureTest extends TestCase
{
    #[Test]
    public function name_returns_two_factor(): void
    {
        $feature = $this->app->make(TwoFactorFeature::class);

        $this->assertSame('two-factor', $feature->name());
    }

    #[Test]
    public function middleware_aliases_returns_2fa_alias(): void
    {
        $feature = $this->app->make(TwoFactorFeature::class);

        $aliases = $feature->middlewareAliases();

        $this->assertArrayHasKey('2fa', $aliases);
    }

    #[Test]
    public function feature_can_be_activated_and_deactivated(): void
    {
        $feature = $this->app->make(TwoFactorFeature::class);

        $this->assertFalse($feature->isActivated());

        $feature->activate();
        $this->assertTrue($feature->isActivated());

        $feature->deactivate();
        $this->assertFalse($feature->isActivated());
    }
}
