# Usage

## How It Works

When activated, the `TwoFactorFeature` registers a `2fa` middleware alias pointing to `EnsureTwoFactorEnabled`.

This middleware checks if the authenticated user has confirmed two-factor authentication (`two_factor_confirmed_at !== null`). If not, the user is redirected to the configured route with a warning message.

## Applying the Middleware

### Globally (via route group)

```php
Route::middleware(['auth', 'verified', '2fa'])->group(function () {
    Route::get('/dashboard', DashboardController::class);
    // All routes here require 2FA
});
```

### On specific routes

```php
Route::get('/sensitive', SensitiveController::class)->middleware('2fa');
```

### Automatic via StollStack features

Features using `HasConfigurableMiddleware` (like `TeamsFeature`) include `2fa` in their default middleware stack. No manual application needed.

## Checking 2FA Status

The `InteractsWithTwoFactor` trait provides:

```php
$user->hasTwoFactorEnabled(); // true if two_factor_confirmed_at is set
$user->requiresTwoFactor();   // true if the TwoFactorFeature is activated
```

Use in views or controllers:

```php
if (! $user->hasTwoFactorEnabled() && $user->requiresTwoFactor()) {
    // Show 2FA setup prompt
}
```

## Middleware Behavior

The `EnsureTwoFactorEnabled` middleware follows this logic:

1. If the `TwoFactorFeature` is not activated, pass through.
2. If the user is not authenticated, pass through.
3. If the current route matches an exempt route, pass through.
4. If the user has 2FA enabled, pass through.
5. Otherwise, redirect to the configured route with a warning.

## Using the Facade

```php
use StollStack\Feature\TwoFactor\Facades\TwoFactor;

TwoFactor::isActivated(); // Check if 2FA enforcement is active
TwoFactor::name();        // 'two-factor'
```

## Disabling 2FA Enforcement

Deactivate the feature — all `2fa` middleware calls become no-ops:

```php
app(TwoFactorFeature::class)->deactivate();
```

Or simply don't activate it in your `AppServiceProvider`.
