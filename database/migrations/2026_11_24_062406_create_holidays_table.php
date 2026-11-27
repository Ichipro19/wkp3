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
        Schema::create('holidays', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('holiday_code')->nullable();
            $table->string('title', 50);
            $table->dateTime('post_start')->nullable();
            $table->dateTime('post_end')->nullable();
            $table->dateTime('date_from')->nullable();
            $table->dateTime('date_to')->nullable();
            $table->dateTime('date_from_2')->nullable();
            $table->dateTime('date_to_2')->nullable();
            $table->dateTime('nohin_from')->nullable();
            $table->dateTime('nohin_to')->nullable();
            $table->text('comment');
            $table->boolean('active')->default(false);
            $table->dateTime('created')->nullable();
            $table->dateTime('modified')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
