<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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
        DB::table('users')->insert([
            ['username' => 'admin', 'password' => sha1('123secret'), 'role' => 'admin', 'active' => 1],
            ['username' => 'disabled', 'password' => sha1('123secret'), 'role' => 'admin', 'active' => 0],
        ]);
        $this->post('/login', ['username' => 'disabled', 'password' => 'secret'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->post('/login', ['username' => 'admin', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->post('/login', ['username' => 'admin', 'password' => 'secret'])->assertRedirect(route('admin.holidays.index'));
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}