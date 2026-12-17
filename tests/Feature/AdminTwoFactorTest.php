<?php

namespace Tests\Feature;

use App\Mail\AdminTwoFactorCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(array $overrides = []): User
    {
        $id = DB::table('users')->insertGetId(array_merge([
            'username' => 'admin',
            'email' => 'kuwahara-keiko@nifty.com',
            'password' => sha1('123secret'),
            'role' => 'admin',
            'active' => 1,
        ], $overrides));

        return User::findOrFail($id);
    }

    private function createWkpAdmin(array $overrides = []): User
    {
        $id = DB::table('users')->insertGetId(array_merge([
            'username' => 'wkpadmin',
            'email' => 'n_iso@wkp.co.jp',
            'password' => sha1('123secret'),
            'role' => 'sysuser',
            'active' => 1,
        ], $overrides));

        return User::findOrFail($id);
    }

    public function test_login_requires_email_configured(): void
    {
        $this->createAdmin(['email' => null]);

        $res = $this->post('/login', [
            'username' => 'admin',
            'password' => 'secret',
        ]);

        $res->assertSessionHasErrors(['username']);
        $this->assertGuest();
    }

    public function test_login_sends_two_factor_code_mail_and_redirects_to_two_factor_page(): void
    {
        Mail::fake();

        $admin = $this->createAdmin();

        $res = $this->post('/login', [
            'username' => 'admin',
            'password' => 'secret',
        ]);

        $res->assertRedirect(route('login.two_factor'));
        $this->assertGuest();
        $this->assertSame($admin->id, session('login.2fa.user_id'));

        $admin->refresh();
        $this->assertNotNull($admin->two_factor_code);
        $this->assertNotNull($admin->two_factor_expires_at);

        Mail::assertSent(AdminTwoFactorCodeMail::class, function (AdminTwoFactorCodeMail $mail) use ($admin) {
            $this->assertTrue($mail->hasTo('kuwahara-keiko@nifty.com'));
            $this->assertSame('【WKPシステム】管理者ログイン認証コードのご案内', $mail->envelope()->subject);
            $this->assertSame('wsys@wkp.co.jp', $mail->envelope()->from->address);
            $this->assertSame('WKPシステム', $mail->envelope()->from->name);
            $this->assertTrue(Hash::check($mail->code, $admin->two_factor_code));
            return true;
        });
    }

    public function test_wkpadmin_can_receive_two_factor_code_mail(): void
    {
        Mail::fake();

        $wkpadmin = $this->createWkpAdmin();

        $res = $this->post('/login', [
            'username' => 'wkpadmin',
            'password' => 'secret',
        ]);

        $res->assertRedirect(route('login.two_factor'));
        $this->assertSame($wkpadmin->id, session('login.2fa.user_id'));

        Mail::assertSent(AdminTwoFactorCodeMail::class, function (AdminTwoFactorCodeMail $mail) {
            $this->assertTrue($mail->hasTo('n_iso@wkp.co.jp'));
            return true;
        });
    }

    public function test_two_factor_page_shows_masked_email_and_requires_session(): void
    {
        $this->get('/login/two-factor')->assertRedirect(route('login'));

        $this->createAdmin();
        $this->withSession(['login.2fa.user_id' => 1])
            ->get('/login/two-factor')
            ->assertOk()
            ->assertSee('k***o@nifty.com')
            ->assertSee('二段階認証コードの入力')
            ->assertSee('認証してログイン');
    }

    public function test_two_factor_verification_success(): void
    {
        $admin = $this->createAdmin([
            'two_factor_code' => Hash::make('123456'),
            'two_factor_expires_at' => now()->addMinutes(10),
        ]);

        $res = $this->withSession(['login.2fa.user_id' => $admin->id])
            ->post('/login/two-factor', ['code' => '123456']);

        $res->assertRedirect(route('admin.holidays.index'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNull(session('login.2fa.user_id'));

        $admin->refresh();
        $this->assertNull($admin->two_factor_code);
        $this->assertNull($admin->two_factor_expires_at);
    }

    public function test_two_factor_verification_fails_with_invalid_code(): void
    {
        $admin = $this->createAdmin([
            'two_factor_code' => Hash::make('123456'),
            'two_factor_expires_at' => now()->addMinutes(10),
        ]);

        $res = $this->withSession(['login.2fa.user_id' => $admin->id])
            ->from('/login/two-factor')
            ->post('/login/two-factor', ['code' => '999999']);

        $res->assertRedirect('/login/two-factor');
        $res->assertSessionHasErrors(['code']);
        $this->assertGuest();
        $this->assertSame(1, session('login.2fa.attempts'));
    }

    public function test_two_factor_verification_locks_after_max_attempts(): void
    {
        $admin = $this->createAdmin([
            'two_factor_code' => Hash::make('123456'),
            'two_factor_expires_at' => now()->addMinutes(10),
        ]);

        $res = $this->withSession([
            'login.2fa.user_id' => $admin->id,
            'login.2fa.attempts' => 4,
        ])
            ->from('/login/two-factor')
            ->post('/login/two-factor', ['code' => '000000']);

        $res->assertRedirect(route('login'));
        $res->assertSessionHasErrors(['username']);
        $this->assertNull(session('login.2fa.user_id'));

        $admin->refresh();
        $this->assertNull($admin->two_factor_code);
        $this->assertNull($admin->two_factor_expires_at);
    }

    public function test_two_factor_verification_fails_when_expired(): void
    {
        $admin = $this->createAdmin([
            'two_factor_code' => Hash::make('123456'),
            'two_factor_expires_at' => now()->subMinute(),
        ]);

        $res = $this->withSession(['login.2fa.user_id' => $admin->id])
            ->from('/login/two-factor')
            ->post('/login/two-factor', ['code' => '123456']);

        $res->assertRedirect('/login/two-factor');
        $res->assertSessionHasErrors(['code']);
        $this->assertGuest();
    }

    public function test_two_factor_resend_generates_new_code_and_sends_email(): void
    {
        Mail::fake();

        $admin = $this->createAdmin([
            'two_factor_code' => Hash::make('111111'),
            'two_factor_expires_at' => now()->addMinutes(5),
        ]);

        $res = $this->withSession([
            'login.2fa.user_id' => $admin->id,
            'login.2fa.attempts' => 3,
        ])
            ->from('/login/two-factor')
            ->post('/login/two-factor/resend');

        $res->assertRedirect('/login/two-factor');
        $res->assertSessionHas('status', '新しい認証コードをメールで送信しました。');
        $this->assertNull(session('login.2fa.attempts'));

        $admin->refresh();
        Mail::assertSent(AdminTwoFactorCodeMail::class, function (AdminTwoFactorCodeMail $mail) use ($admin) {
            $this->assertTrue(Hash::check($mail->code, $admin->two_factor_code));
            return true;
        });
    }

    public function test_two_factor_cancel_clears_session_and_redirects_to_login(): void
    {
        $res = $this->withSession(['login.2fa.user_id' => 1])
            ->get('/login/two-factor/cancel');

        $res->assertRedirect(route('login'));
        $this->assertNull(session('login.2fa.user_id'));
    }
}
