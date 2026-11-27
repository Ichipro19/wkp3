<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function show()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);
        $user = User::where('username', $credentials['username'])->where('active', 1)->first();
        $hash = $user?->password ?? '';
        $valid = preg_match('/\A[0-9a-f]{40}\z/i', $hash)
            ? hash_equals(strtolower($hash), sha1('123'.$credentials['password']))
            : ($hash !== '' && password_verify($credentials['password'], $hash));

        if (!$user || !$valid || !in_array($user->role, ['admin', 'sysuser'], true)) {
            return back()->withErrors(['username' => 'ユーザー名またはパスワードが正しくありません。'])->onlyInput('username');
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended(route('admin.holidays.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}