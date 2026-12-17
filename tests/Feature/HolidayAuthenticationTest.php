<?php

namespace Tests\Feature;

use App\Mail\AdminTwoFactorCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HolidayAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_requires_authentication_and_role(): void
    {
        $this->get('/admin/holiday')->assertRedirect(route('login'));
        DB::table('users')->insert(['username' => 'viewer', 'password' => sha1('123secret'), 'role' => 'viewer', 'active' => 1]);
        $this->actingAs(User::where('username', 'viewer')->first())->get('/admin/holiday')->assertForbidden();
    }

    public function test_legacy_admin_can_log_in_but_disabled_user_cannot(): void
    {
        Mail::fake();

        DB::table('users')->insert([
            ['username' => 'admin', 'email' => 'kuwahara-keiko@nifty.com', 'password' => sha1('123secret'), 'role' => 'admin', 'active' => 1],
            ['username' => 'disabled', 'email' => 'disabled@example.com', 'password' => sha1('123secret'), 'role' => 'admin', 'active' => 0],
        ]);
        $this->post('/login', ['username' => 'disabled', 'password' => 'secret'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->post('/login', ['username' => 'admin', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->post('/login', ['username' => 'admin', 'password' => 'secret'])->assertRedirect(route('login.two_factor'));
        $this->assertGuest();

        $code = null;
        Mail::assertSent(AdminTwoFactorCodeMail::class, function (AdminTwoFactorCodeMail $mail) use (&$code) {
            $code = $mail->code;
            return true;
        });
        $this->assertNotNull($code);

        $this->post('/login/two-factor', ['code' => $code])->assertRedirect(route('admin.holidays.index'));
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}