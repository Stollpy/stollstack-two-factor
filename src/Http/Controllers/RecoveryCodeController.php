<?php

declare(strict_types=1);

namespace StollStack\Feature\TwoFactor\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Laravel\Fortify\Contracts\RecoveryCodesGeneratedResponse;

class RecoveryCodeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->twoFactorRecoveryCodes());
    }

    public function store(Request $request, GenerateNewRecoveryCodes $generate)
    {
        $generate($request->user());

        return app(RecoveryCodesGeneratedResponse::class);
    }
}
