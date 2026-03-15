<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SecretKeyController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->hasTwoFactorSecret()) {
            abort(404, 'Two-factor authentication has not been enabled.');
        }

        return response()->json([
            'secretKey' => $user->twoFactorSecretKey(),
        ]);
    }
}
