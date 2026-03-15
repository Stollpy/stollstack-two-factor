<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor;

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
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

    protected function registerRoutes(): void
    {
        Route::middleware('web')->group(__DIR__.'/../routes/web.php');
    }

    public function confirmEnabled(): bool
    {
        return Fortify::confirmsTwoFactorAuthentication();
    }

    public function confirmPasswordEnabled(): bool
    {
        return Features::optionEnabled(
            Features::twoFactorAuthentication(),
            'confirmPassword'
        );
    }
}
