<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor;

use StollStack\Feature\Feature;
use StollStack\Feature\TwoFactor\Http\Middleware\EnsureTwoFactorEnabled;

class TwoFactorFeature extends Feature
{
    public function name(): string
    {
        return 'two-factor';
    }

    public function middlewareAliases(): array
    {
        return [
            '2fa' => EnsureTwoFactorEnabled::class,
        ];
    }
}
