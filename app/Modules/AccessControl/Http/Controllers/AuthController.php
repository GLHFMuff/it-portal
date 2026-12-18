<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\AccessControl\Http\Requests\LoginRequest;
use App\Modules\ActivityLogs\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('modules.access-control.login');
    }

    public function login(LoginRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $credentials = $request->only('username', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Invalid credentials.']);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Your account is deactivated. Contact an administrator.']);
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $logger->log('auth', 'login', "User {$user->username} signed in", subject: $user, actorId: $user->id);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $logger->log('auth', 'logout', "User {$user->email} signed out", subject: $user, actorId: $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
