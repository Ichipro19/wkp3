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
        Schema::create('holiday_dates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('holiday_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->dateTime('hasso_date')->nullable();
            $table->boolean('order_flg');
            $table->string('yotei_date', 30)->nullable();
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
        Schema::dropIfExists('holiday_dates');
    }
};
