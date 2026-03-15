<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Contracts;

interface HasTwoFactor
{
    public function hasTwoFactorEnabled(): bool;

    public function hasTwoFactorSecret(): bool;

    public function requiresTwoFactor(): bool;
}
