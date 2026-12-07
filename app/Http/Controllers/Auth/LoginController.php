<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Requests\LoginRequest;

class LoginController extends AuthenticatedSessionController
{
    public function store(LoginRequest $request): JsonResponse|RedirectResponse
    {
        parent::store($request);

        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        if ($request->user()?->level === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->route('home');
    }
}
