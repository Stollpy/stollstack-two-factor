---
name: stollstack-two-factor
description: Explains the StollStack Two-Factor package, EnsureTwoFactorEnabled middleware, HasTwoFactor contract, and InteractsWithTwoFactor trait. Use when modifying 2FA behavior, exempt routes, or editing files in stollstack/two-factor.
---

# StollStack Two-Factor

## Package location
`etc/lib/stollstack/two-factor/` — Namespace: `StollStack\Feature\TwoFactor\`

## Key classes

| Class | Role |
|-------|------|
| `TwoFactorFeature` | Feature class. Registers `2fa` middleware alias. No routes, no menu |
| `Contracts\HasTwoFactor` | Interface: `hasTwoFactorEnabled()`, `requiresTwoFactor()` |
| `Concerns\InteractsWithTwoFactor` | Trait for User model. Checks `two_factor_confirmed_at` |
| `Http\Middleware\EnsureTwoFactorEnabled` | Redirects if 2FA required but not configured |
| `Facades\TwoFactor` | Facade for `TwoFactorFeature` |

## Middleware behavior

`EnsureTwoFactorEnabled` passes through if:
1. Feature not activated (`TwoFactorFeature::isActivated() === false`)
2. No authenticated user
3. Current route is in `config('stollstack-two-factor.exempt_routes')`
4. User has 2FA enabled (`$user->hasTwoFactorEnabled()`)

Otherwise redirects to `config('stollstack-two-factor.redirect_route')` with warning flash.

## Config: `config/stollstack-two-factor.php`

```php
'exempt_routes' => ['profile', 'logout', 'two-factor.*', 'password.*', 'verification.*'],
'redirect_route' => 'profile.show',
'warning_message' => 'Please enable two-factor authentication to continue.',
```

## User model setup

```php
use StollStack\Feature\TwoFactor\Contracts\HasTwoFactor;
use StollStack\Feature\TwoFactor\Concerns\InteractsWithTwoFactor;

class User extends Authenticatable implements HasTwoFactor {
    use InteractsWithTwoFactor;
}
```

## Modifying

- **Add exempt routes**: edit `config/stollstack-two-factor.php` or publish and modify in app
- **Custom redirect logic**: extend `EnsureTwoFactorEnabled`, override `handle()`, rebind alias
- **Custom 2FA check**: override `hasTwoFactorEnabled()` in User model (trait method can be overridden)
