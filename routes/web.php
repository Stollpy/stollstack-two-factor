<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use StollStack\Feature\TwoFactor\Http\Controllers\ConfirmTwoFactorController;
use StollStack\Feature\TwoFactor\Http\Controllers\QrCodeController;
use StollStack\Feature\TwoFactor\Http\Controllers\RecoveryCodeController;
use StollStack\Feature\TwoFactor\Http\Controllers\SecretKeyController;
use StollStack\Feature\TwoFactor\Http\Controllers\TwoFactorChallengeController;
use StollStack\Feature\TwoFactor\Http\Controllers\TwoFactorController;

$twoFactorMiddleware = config('stollstack-two-factor.confirm_password', true)
    ? [config('fortify.auth_middleware', 'auth').':'.config('fortify.guard'), 'password.confirm']
    : [config('fortify.auth_middleware', 'auth').':'.config('fortify.guard')];

$twoFactorLimiter = config('fortify.limiters.two-factor');

// ──────────────────────────────────────────────
// Challenge routes (login flow — guest middleware)
// ──────────────────────────────────────────────

if (config('fortify.views', true)) {
    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'create'])
        ->middleware(['guest:'.config('fortify.guard')])
        ->name('two-factor.login');
}

Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])
    ->middleware(array_filter([
        'guest:'.config('fortify.guard'),
        $twoFactorLimiter ? 'throttle:'.$twoFactorLimiter : null,
    ]))
    ->name('two-factor.login.store');

// ──────────────────────────────────────────────
// Management routes (authenticated user)
// ──────────────────────────────────────────────

Route::post('/user/two-factor-authentication', [TwoFactorController::class, 'store'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.enable');

Route::post('/user/confirmed-two-factor-authentication', [ConfirmTwoFactorController::class, 'store'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.confirm');

Route::delete('/user/two-factor-authentication', [TwoFactorController::class, 'destroy'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.disable');

Route::get('/user/two-factor-qr-code', [QrCodeController::class, 'show'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.qr-code');

Route::get('/user/two-factor-secret-key', [SecretKeyController::class, 'show'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.secret-key');

Route::get('/user/two-factor-recovery-codes', [RecoveryCodeController::class, 'index'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.recovery-codes');

Route::post('/user/two-factor-recovery-codes', [RecoveryCodeController::class, 'store'])
    ->middleware($twoFactorMiddleware)
    ->name('two-factor.regenerate-recovery-codes');
