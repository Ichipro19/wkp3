<?php

namespace App\Http\Controllers;

use App\Mail\AdminTwoFactorCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminLoginController extends Controller
{
    public function show(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended(route('admin.holidays.index'));
        }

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

        if (empty($user->email)) {
            return back()->withErrors(['username' => '二段階認証用のメールアドレスが設定されていません。システム管理者にお問い合わせください。'])->onlyInput('username');
        }

        $code = sprintf('%06d', random_int(0, 999999));
        $expiryMinutes = (int) config('auth.two_factor.expiry_minutes', 10);

        $user->two_factor_code = Hash::make($code);
        $user->two_factor_expires_at = now()->addMinutes($expiryMinutes);
        $user->save();

        Mail::to($user->email)->send(new AdminTwoFactorCodeMail($code, $expiryMinutes));

        $request->session()->put('login.2fa.user_id', $user->id);
        $request->session()->put('login.2fa.remember', $request->boolean('remember'));
        $request->session()->forget('login.2fa.attempts');

        return redirect()->route('login.two_factor');
    }

    public function showTwoFactor(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended(route('admin.holidays.index'));
        }

        $userId = $request->session()->get('login.2fa.user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::where('id', $userId)->where('active', 1)->first();
        if (!$user || empty($user->email)) {
            $request->session()->forget('login.2fa');
            return redirect()->route('login');
        }

        $maskedEmail = self::maskEmail($user->email);

        return view('admin.auth.two-factor', [
            'user' => $user,
            'maskedEmail' => $maskedEmail,
        ]);
    }

    public function verifyTwoFactor(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended(route('admin.holidays.index'));
        }

        $userId = $request->session()->get('login.2fa.user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::where('id', $userId)->where('active', 1)->first();
        if (!$user || empty($user->email)) {
            $request->session()->forget('login.2fa');
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'code.required' => '認証コードを入力してください。',
            'code.regex' => '認証コードは半角数字6桁で入力してください。',
        ]);

        if (empty($user->two_factor_expires_at) || now()->isAfter($user->two_factor_expires_at)) {
            return back()->withErrors(['code' => '認証コードの有効期限（10分）が切れています。「認証コードを再送信」を行ってください。']);
        }

        if (empty($user->two_factor_code) || !Hash::check($request->code, $user->two_factor_code)) {
            $attempts = ((int) $request->session()->get('login.2fa.attempts', 0)) + 1;
            $request->session()->put('login.2fa.attempts', $attempts);
            $maxAttempts = (int) config('auth.two_factor.max_attempts', 5);

            if ($attempts >= $maxAttempts) {
                $user->two_factor_code = null;
                $user->two_factor_expires_at = null;
                $user->save();
                $request->session()->forget('login.2fa');

                return redirect()->route('login')->withErrors(['username' => '認証コードの入力試行回数が上限を超えました。再度ログインしてください。']);
            }

            $remaining = $maxAttempts - $attempts;
            return back()->withErrors(['code' => "認証コードが正しくありません。（残り {$remaining} 回）"]);
        }

        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->save();

        $remember = (bool) $request->session()->pull('login.2fa.remember', false);
        $request->session()->forget('login.2fa');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.holidays.index'));
    }

    public function resendTwoFactor(Request $request)
    {
        $userId = $request->session()->get('login.2fa.user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::where('id', $userId)->where('active', 1)->first();
        if (!$user || empty($user->email)) {
            $request->session()->forget('login.2fa');
            return redirect()->route('login');
        }

        $code = sprintf('%06d', random_int(0, 999999));
        $expiryMinutes = (int) config('auth.two_factor.expiry_minutes', 10);

        $user->two_factor_code = Hash::make($code);
        $user->two_factor_expires_at = now()->addMinutes($expiryMinutes);
        $user->save();

        $request->session()->forget('login.2fa.attempts');

        Mail::to($user->email)->send(new AdminTwoFactorCodeMail($code, $expiryMinutes));

        return back()->with('status', '新しい認証コードをメールで送信しました。');
    }

    public function cancelTwoFactor(Request $request)
    {
        $request->session()->forget('login.2fa');

        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public static function maskEmail(?string $email): string
    {
        if (!$email || !str_contains($email, '@')) {
            return '';
        }
        [$name, $domain] = explode('@', $email, 2);
        $len = mb_strlen($name);
        if ($len <= 2) {
            $maskedName = mb_substr($name, 0, 1).'***';
        } else {
            $maskedName = mb_substr($name, 0, 1).'***'.mb_substr($name, -1, 1);
        }

        return $maskedName.'@'.$domain;
    }
}