<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function createLogin(): View|RedirectResponse
    {
        return $this->create();
    }

    public function createAdmin(): View|RedirectResponse
    {
        return $this->create();
    }

    public function createUser(): View|RedirectResponse
    {
        return $this->create();
    }

    public function storeLogin(Request $request): RedirectResponse
    {
        return $this->store($request);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        return $this->store($request);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        return $this->store($request);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('meeting-ui.login');
    }

    private function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectForRole(Auth::user()->role);
        }

        return view('meeting-ui.auth.login');
    }

    private function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'is_active' => true,
        ])) {
            return back()
                ->withErrors(['username' => 'Username atau kata sandi tidak valid.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return $this->redirectForRole(Auth::user()->role);
    }

    private function redirectForRole(string $role): RedirectResponse
    {
        abort_unless(in_array($role, ['admin', 'user'], true), 403);

        return redirect()->route($role === 'admin'
            ? 'meeting-ui.admin.dashboard'
            : 'meeting-ui.user.dashboard');
    }
}
