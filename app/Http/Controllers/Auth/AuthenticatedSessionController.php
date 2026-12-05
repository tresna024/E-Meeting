<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function createAdmin(): View|RedirectResponse
    {
        return $this->create('admin');
    }

    public function createUser(): View|RedirectResponse
    {
        return $this->create('user');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        return $this->store($request, 'admin', 'meeting-ui.admin.dashboard');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        return $this->store($request, 'user', 'meeting-ui.user.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $loginRoute = $request->user()?->role === 'admin'
            ? 'meeting-ui.admin.login'
            : 'meeting-ui.user.login';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($loginRoute);
    }

    private function create(string $role): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectForRole(Auth::user()->role);
        }

        return view('meeting-ui.auth.login', compact('role'));
    }

    private function store(Request $request, string $role, string $destination): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'role' => $role,
            'is_active' => true,
        ])) {
            return back()
                ->withErrors(['username' => 'Username atau kata sandi tidak valid.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->route($destination);
    }

    private function redirectForRole(string $role): RedirectResponse
    {
        abort_unless(in_array($role, ['admin', 'user'], true), 403);

        return redirect()->route($role === 'admin'
            ? 'meeting-ui.admin.dashboard'
            : 'meeting-ui.user.dashboard');
    }
}
