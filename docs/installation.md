# Installation

## Install the Package

```bash
composer require stollstack/two-factor
```

The service provider is auto-discovered.

## Publish Configuration

```bash
php artisan vendor:publish --tag=stollstack-two-factor-config
```

This publishes `config/stollstack-two-factor.php`.

## Publish & Run Migrations

```bash
php artisan vendor:publish --tag=stollstack-two-factor-migrations
php artisan migrate
```

This adds three columns to the `users` table:
- `two_factor_secret`
- `two_factor_recovery_codes`
- `two_factor_confirmed_at`

> Migrations run automatically without publishing. Publish only if you need to customize them.

## User Model Setup

Implement the `HasTwoFactor` contract and use the `InteractsWithTwoFactor` trait:

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use StollStack\Feature\TwoFactor\Contracts\HasTwoFactor;
use StollStack\Feature\TwoFactor\Concerns\InteractsWithTwoFactor;

class User extends Authenticatable implements HasTwoFactor
{
    use InteractsWithTwoFactor;
}
```

## Activate the Feature

In your `AppServiceProvider`:

```php
use StollStack\Feature\TwoFactor\TwoFactorFeature;

public function boot(): void
{
    app(TwoFactorFeature::class)->activate();
}
```

## Install Fortify (Recommended)

This package checks whether 2FA is enabled but does **not** provide the 2FA setup UI or TOTP logic. Use Laravel Fortify for that:

```bash
composer require laravel/fortify
php artisan fortify:install
```

Enable two-factor in `config/fortify.php`:

```php
'features' => [
    Features::twoFactorAuthentication([
        'confirmPassword' => true,
    ]),
],
```
