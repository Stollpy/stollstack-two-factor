# Configuration

After publishing, the config lives at `config/stollstack-two-factor.php`.

## Exempt Routes

```php
'exempt_routes' => [
    'profile',
    'logout',
    'two-factor.*',
    'password.*',
    'verification.*',
],
```

Routes matching these patterns bypass the 2FA enforcement middleware. Uses `$request->routeIs(...)` matching, so wildcards work.

Add routes that must remain accessible without 2FA:

```php
'exempt_routes' => [
    'profile',
    'logout',
    'two-factor.*',
    'password.*',
    'verification.*',
    'billing.*',      // Allow billing pages without 2FA
],
```

## Redirect Route

```php
'redirect_route' => 'profile.show',
```

The named route users are redirected to when they haven't enabled 2FA. Typically the profile page where the 2FA setup form lives.

## Warning Message

```php
'warning_message' => 'Please enable two-factor authentication to continue.',
```

Flashed as a `warning` session variable on redirect. Display it in your UI:

```php
// Blade
@if (session('warning'))
    <div class="alert alert-warning">{{ session('warning') }}</div>
@endif
```
