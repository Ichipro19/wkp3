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
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('company', 50)->nullable();
            $table->string('busho', 50)->nullable();
            $table->string('tanto', 50)->nullable();
            $table->string('yubin', 10);
            $table->string('todofuken', 10)->nullable();
            $table->string('jusho', 200);
            $table->string('tatemonomei', 100)->nullable();
            $table->string('tel', 20);
            $table->string('fax', 20);
            $table->string('mail', 100)->nullable();
            $table->string('payment', 8)->nullable();
            $table->text('renraku')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
