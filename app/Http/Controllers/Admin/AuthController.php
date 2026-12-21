<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;

/**
 * Admin sign-in. The very first visit (no users yet) shows a one-time
 * setup form that runs pending migrations (the host has no SSH) and creates
 * the first admin with the password the owner chooses.
 */
class AuthController extends Controller
{
    public function show()
    {
        if ($this->needsSetup()) {
            return redirect()->route('admin.setup');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'ایمیل یا رمز درست نیست.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function setup()
    {
        $this->migrate();
        abort_unless($this->needsSetup(), 404);

        return view('admin.auth.setup');
    }

    public function storeSetup(Request $request): RedirectResponse
    {
        $this->migrate();
        abort_unless($this->needsSetup(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'confirmed', Password::min(10)],
        ]);

        $user = User::create([...$data, 'is_admin' => true]);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('status', 'حساب مدیر ساخته شد.');
    }

    private function needsSetup(): bool
    {
        return ! Schema::hasTable('users') || ! Schema::hasColumn('users', 'is_admin') || ! User::query()->where('is_admin', true)->exists();
    }

    private function migrate(): void
    {
        Artisan::call('migrate', ['--force' => true]);
    }
}
