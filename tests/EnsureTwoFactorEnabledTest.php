<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Tests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\TwoFactor\Http\Middleware\EnsureTwoFactorEnabled;
use StollStack\Feature\TwoFactor\TwoFactorFeature;

class TwoFactorUser implements \Illuminate\Contracts\Auth\Authenticatable
{
    public ?string $two_factor_confirmed_at;

    public function __construct(?string $confirmedAt = null)
    {
        $this->two_factor_confirmed_at = $confirmedAt;
    }

    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    public function getAuthIdentifierName(): string { return 'id'; }
    public function getAuthIdentifier(): mixed { return 1; }
    public function getAuthPasswordName(): string { return 'password'; }
    public function getAuthPassword(): string { return ''; }
    public function getRememberToken(): ?string { return null; }
    public function setRememberToken($value): void {}
    public function getRememberTokenName(): string { return ''; }
}

class EnsureTwoFactorEnabledTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/test-protected', fn () => 'ok')
            ->name('test.protected');

        Route::get('/profile', fn () => 'profile')
            ->name('profile.show');
    }

    #[Test]
    public function passes_through_when_feature_is_not_activated(): void
    {
        $response = $this->get('/test-protected');

        $response->assertOk();
    }

    #[Test]
    public function passes_through_when_user_is_null(): void
    {
        $this->app->make(TwoFactorFeature::class)->activate();

        $response = $this->get('/test-protected');

        $response->assertOk();
    }

    #[Test]
    public function passes_through_on_exempt_routes(): void
    {
        $this->app->make(TwoFactorFeature::class)->activate();

        Route::get('/profile-page', fn () => 'profile')
            ->name('profile')
            ->middleware(EnsureTwoFactorEnabled::class);

        $user = new TwoFactorUser(null);
        $this->actingAs($user);

        $response = $this->get('/profile-page');

        $response->assertOk();
    }

    #[Test]
    public function passes_through_when_user_has_2fa_enabled(): void
    {
        $this->app->make(TwoFactorFeature::class)->activate();

        Route::get('/secure', fn () => 'secure')
            ->name('secure.page')
            ->middleware(EnsureTwoFactorEnabled::class);

        $user = new TwoFactorUser('2024-01-01 00:00:00');
        $this->actingAs($user);

        $response = $this->get('/secure');

        $response->assertOk();
    }

    #[Test]
    public function redirects_when_2fa_required_but_not_enabled(): void
    {
        $this->app->make(TwoFactorFeature::class)->activate();

        Route::get('/secure', fn () => 'secure')
            ->name('secure.page')
            ->middleware(EnsureTwoFactorEnabled::class);

        $user = new TwoFactorUser(null);
        $this->actingAs($user);

        $response = $this->get('/secure');

        $response->assertRedirect('/profile');
    }
}
