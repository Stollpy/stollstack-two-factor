<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Concerns;

use Laravel\Fortify\Fortify;
use Laravel\Fortify\TwoFactorAuthenticatable;
use StollStack\Feature\TwoFactor\TwoFactorFeature;

/**
 * @implements \StollStack\Feature\TwoFactor\Contracts\HasTwoFactor
 */
trait InteractsWithTwoFactor
{
    use TwoFactorAuthenticatable;

    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    public function hasTwoFactorSecret(): bool
    {
        return ! is_null($this->two_factor_secret);
    }

    public function requiresTwoFactor(): bool
    {
        return app(TwoFactorFeature::class)->isActivated();
    }

    public function twoFactorSecretKey(): ?string
    {
        if (! $this->hasTwoFactorSecret()) {
            return null;
        }

        return Fortify::currentEncrypter()->decrypt($this->two_factor_secret);
    }

    public function twoFactorRecoveryCodes(): array
    {
        if (! $this->hasTwoFactorSecret() || is_null($this->two_factor_recovery_codes)) {
            return [];
        }

        return $this->recoveryCodes();
    }
}
