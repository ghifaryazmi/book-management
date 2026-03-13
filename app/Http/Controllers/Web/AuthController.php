<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(protected ApiService $api)
    {
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $result = $this->api->postGuest('auth/login', [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ]);

        if ($result['status'] && !empty($result['data']['access_token'])) {
            $this->api->setToken($result['data']['access_token']);
            return redirect()->intended(route('dashboard'));
        }

        return back()->withInput($request->only('email'))
            ->with('error', $result['message'] ?? 'Invalid credentials');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $result = $this->api->postGuest('auth/register', [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('password_confirmation'),
        ]);

        if ($result['status'] && !empty($result['data']['access_token'])) {
            $this->api->setToken($result['data']['access_token']);
            return redirect()->route('dashboard');
        }

        $message = $result['message'] ?? 'Registration failed';
        if (!empty($result['errors'])) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors($result['errors'])->with('error', $message);
        }

        return back()->withInput($request->except('password', 'password_confirmation'))
            ->with('error', $message);
    }

    public function logout(): RedirectResponse
    {
        if ($this->api->isAuthenticated()) {
            $this->api->post('auth/logout', []);
        }
        $this->api->clearToken();
        return redirect()->route('login');
    }
}
