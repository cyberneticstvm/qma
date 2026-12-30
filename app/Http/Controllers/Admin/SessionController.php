<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

final class SessionController
{
    public function create(): View
    {
        return view('admin.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->only('email', 'password'), [
            'email' => ['required', 'string', 'max:254', 'email:rfc'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        if ($validator->fails()) {
            return $this->failed($request, $validator->errors()->first());
        }

        $credentials = $validator->validated();
        $email = Str::lower($credentials['email']);
        $key = 'qma-admin-login:'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $this->failed($request, 'Too many sign-in attempts. Try again in '.RateLimiter::availableIn($key).' seconds.');
        }

        if (strlen($credentials['password']) > 72 || ! Auth::guard('admin')->attempt([
            'email' => $email,
            'password' => $credentials['password'],
            'is_admin' => true,
        ])) {
            RateLimiter::hit($key, 60);

            return $this->failed($request, 'The email or password is incorrect.');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have signed out.');
    }

    private function failed(Request $request, string $message): RedirectResponse
    {
        $email = $request->input('email');

        return redirect()->route('admin.login')
            ->withErrors(['login' => $message])
            ->withInput(['email' => is_string($email) ? Str::limit($email, 254, '') : '']);
    }
}
