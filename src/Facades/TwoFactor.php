<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Facades;

use Illuminate\Support\Facades\Facade;
use StollStack\Feature\TwoFactor\TwoFactorFeature;

/**
 * @method static void activate()
 * @method static void deactivate()
 * @method static bool isActivated()
 * @method static string name()
 * @method static bool confirmEnabled()
 * @method static bool confirmPasswordEnabled()
 *
 * @see \StollStack\Feature\TwoFactor\TwoFactorFeature
 */
class TwoFactor extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TwoFactorFeature::class;
    }
}
