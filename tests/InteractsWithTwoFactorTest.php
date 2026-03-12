<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\TwoFactor\Concerns\InteractsWithTwoFactor;
use StollStack\Feature\TwoFactor\TwoFactorFeature;

class TwoFactorUserModel
{
    use InteractsWithTwoFactor;

    public ?string $two_factor_confirmed_at;

    public function __construct(?string $confirmedAt = null)
    {
        $this->two_factor_confirmed_at = $confirmedAt;
    }
}

class InteractsWithTwoFactorTest extends TestCase
{
    #[Test]
    public function has_two_factor_enabled_checks_confirmed_at(): void
    {
        $enabled = new TwoFactorUserModel('2024-01-01 00:00:00');
        $disabled = new TwoFactorUserModel(null);

        $this->assertTrue($enabled->hasTwoFactorEnabled());
        $this->assertFalse($disabled->hasTwoFactorEnabled());
    }

    #[Test]
    public function requires_two_factor_delegates_to_feature_activation(): void
    {
        $user = new TwoFactorUserModel();

        $this->assertFalse($user->requiresTwoFactor());

        $this->app->make(TwoFactorFeature::class)->activate();

        $this->assertTrue($user->requiresTwoFactor());
    }
}
