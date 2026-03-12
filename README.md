# StollStack Two-Factor

Two-factor authentication enforcement feature for Laravel. Provides middleware that redirects users without 2FA enabled, a contract and trait for the User model, and integrates with Laravel Fortify's 2FA backend.

## Requirements

- PHP 8.2+
- Laravel 11+ or 12+
- `stollstack/feature` ^1.0
- `laravel/fortify` (recommended)

## Installation

```bash
composer require stollstack/two-factor
```

## Quick Start

```php
// User model
use StollStack\Feature\TwoFactor\Contracts\HasTwoFactor;
use StollStack\Feature\TwoFactor\Concerns\InteractsWithTwoFactor;

class User extends Authenticatable implements HasTwoFactor
{
    use InteractsWithTwoFactor;
}

// AppServiceProvider::boot()
app(\StollStack\Feature\TwoFactor\TwoFactorFeature::class)->activate();
```

## Documentation

- [Installation](docs/installation.md)
- [Configuration](docs/configuration.md)
- [Usage](docs/usage.md)

## License

MIT
