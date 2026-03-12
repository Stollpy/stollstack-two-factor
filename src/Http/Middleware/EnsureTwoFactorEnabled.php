<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use StollStack\Feature\TwoFactor\TwoFactorFeature;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app(TwoFactorFeature::class)->isActivated()) {
            return $next($request);
        }

        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $exemptRoutes = config('stollstack-two-factor.exempt_routes', []);
        if ($request->routeIs(...$exemptRoutes)) {
            return $next($request);
        }

        if ($user->hasTwoFactorEnabled()) {
            return $next($request);
        }

        return redirect()
            ->route(config('stollstack-two-factor.redirect_route', 'profile.show'))
            ->with('warning', config('stollstack-two-factor.warning_message'));
    }
}
