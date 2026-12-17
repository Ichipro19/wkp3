<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email', 191)->nullable()->after('username');
            }
            if (!Schema::hasColumn('users', 'two_factor_code')) {
                $table->string('two_factor_code', 100)->nullable()->after('active');
            }
            if (!Schema::hasColumn('users', 'two_factor_expires_at')) {
                $table->dateTime('two_factor_expires_at')->nullable()->after('two_factor_code');
            }
        });

        // 管理者アカウントの通知先メールアドレスを設定
        DB::table('users')->where('username', 'wkpadmin')->update(['email' => 'n_iso@wkp.co.jp']);
        DB::table('users')->where('username', 'admin')->update(['email' => 'kuwahara-keiko@nifty.com']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'two_factor_expires_at')) {
                $table->dropColumn('two_factor_expires_at');
            }
            if (Schema::hasColumn('users', 'two_factor_code')) {
                $table->dropColumn('two_factor_code');
            }
            if (Schema::hasColumn('users', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
