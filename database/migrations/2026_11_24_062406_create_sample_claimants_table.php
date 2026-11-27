<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sample_claimants', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('meishi_id')->nullable();
            $table->string('company', 50)->nullable();
            $table->string('busho', 50)->nullable();
            $table->string('yakushoku', 50)->nullable();
            $table->string('name', 50)->nullable();
            $table->string('kana', 50)->nullable();
            $table->string('yubin', 10)->nullable();
            $table->string('todofuken', 10)->nullable();
            $table->string('jusho', 200)->nullable();
            $table->string('tatemonomei', 100)->nullable();
            $table->string('tel1', 20);
            $table->string('fax', 20)->nullable();
            $table->string('mail', 100)->nullable();
            $table->text('toiawase')->nullable();
            $table->boolean('active')->default(true);
            $table->dateTime('created')->nullable();
            $table->dateTime('modified')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_claimants');
    }
};
