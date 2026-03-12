<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Concerns;

use StollStack\Feature\TwoFactor\TwoFactorFeature;

/**
 * @implements \StollStack\Feature\TwoFactor\Contracts\HasTwoFactor
 */
trait InteractsWithTwoFactor
{
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    public function requiresTwoFactor(): bool
    {
        return app(TwoFactorFeature::class)->isActivated();
    }
}
