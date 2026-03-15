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
| `TwoFactorFeature` | Feature class. Registers `2fa` middleware alias and 2FA routes. Facade helpers: `confirmEnabled()`, `confirmPasswordEnabled()` |
| `Contracts\HasTwoFactor` | Interface: `hasTwoFactorEnabled()`, `hasTwoFactorSecret()`, `requiresTwoFactor()` |
| `Concerns\InteractsWithTwoFactor` | Trait for User model. Composes Fortify's `TwoFactorAuthenticatable` + convenience methods |
| `Http\Middleware\EnsureTwoFactorEnabled` | Redirects if 2FA required but not configured |
| `Facades\TwoFactor` | Facade for `TwoFactorFeature` |

## Controllers (delegate to Fortify Actions)

| Controller | Routes |
|-----------|--------|
| `TwoFactorController` | `POST two-factor.enable`, `DELETE two-factor.disable` |
| `ConfirmTwoFactorController` | `POST two-factor.confirm` |
| `QrCodeController` | `GET two-factor.qr-code` |
| `SecretKeyController` | `GET two-factor.secret-key` |
| `RecoveryCodeController` | `GET two-factor.recovery-codes`, `POST two-factor.regenerate-recovery-codes` |
| `TwoFactorChallengeController` | `GET two-factor.login`, `POST two-factor.login.store` |

## Middleware behavior

`EnsureTwoFactorEnabled` passes through if:
1. Feature not activated (`TwoFactorFeature::isActivated() === false`)
2. No authenticated user
3. Current route is in `config('stollstack-two-factor.exempt_routes')`
4. User has 2FA enabled (`$user->hasTwoFactorEnabled()`)

Otherwise redirects to `config('stollstack-two-factor.redirect_route')` with warning flash.

## Config: `config/stollstack-two-factor.php`

```php
'confirm' => true,                // require code confirmation after enabling
'confirm_password' => true,       // require password confirmation for 2FA actions
'exempt_routes' => ['profile', 'logout', 'two-factor.*', 'password.*', 'verification.*'],
'redirect_route' => 'profile.show',
'warning_message' => 'Please enable two-factor authentication to continue.',
```

The ServiceProvider syncs `confirm` and `confirm_password` to Fortify's features array automatically. No need to configure `config/fortify.php` for 2FA.

## User model setup

```php
use StollStack\Feature\TwoFactor\Contracts\HasTwoFactor;
use StollStack\Feature\TwoFactor\Concerns\InteractsWithTwoFactor;

class User extends Authenticatable implements HasTwoFactor {
    use InteractsWithTwoFactor;
    // No need for Laravel\Fortify\TwoFactorAuthenticatable — it's included in the trait
}
```

## Trait methods (InteractsWithTwoFactor)

From Fortify's `TwoFactorAuthenticatable` (inherited):
- `hasEnabledTwoFactorAuthentication()`, `recoveryCodes()`, `replaceRecoveryCode()`, `twoFactorQrCodeSvg()`, `twoFactorQrCodeUrl()`

StollStack additions:
- `hasTwoFactorEnabled()` — checks `two_factor_confirmed_at`
- `hasTwoFactorSecret()` — checks `two_factor_secret`
- `requiresTwoFactor()` — checks feature activated
- `twoFactorSecretKey()` — decrypted secret key
- `twoFactorRecoveryCodes()` — safe decrypted recovery codes array

## Vue composable

`resources/js/composables/useTwoFactor.ts` encapsulates all 2FA state and API calls:

```typescript
const { enabling, confirming, disabling, qrCode, setupKey, recoveryCodes,
  confirmationForm, twoFactorEnabled, twoFactorConfirmed,
  enable, confirm, disable, regenerate, showRecoveryCodes
} = useTwoFactor(props.confirmsTwoFactorAuthentication);
```

## Modifying

- **Add exempt routes**: edit `config/stollstack-two-factor.php`
- **Custom redirect logic**: extend `EnsureTwoFactorEnabled`, override `handle()`, rebind alias
- **Custom 2FA check**: override `hasTwoFactorEnabled()` in User model
- **Change confirm/password options**: edit `config/stollstack-two-factor.php` (`confirm`, `confirm_password`)
