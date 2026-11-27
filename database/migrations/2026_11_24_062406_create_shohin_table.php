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
        Schema::create('shohin', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 30)->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('image_id')->nullable();
            $table->string('image_url', 100)->nullable();
            $table->text('name')->nullable();
            $table->text('siyo')->nullable();
            $table->integer('tanka')->nullable();
            $table->string('tani', 20)->nullable();
            $table->boolean('tax')->default(false);
            $table->string('tanka_biko', 200)->nullable();
            $table->string('suryo_biko', 200)->nullable();
            $table->integer('max_suryo')->nullable();
            $table->integer('zaiko')->nullable();
            $table->integer('souryo')->nullable();
            $table->integer('souryo_rito')->nullable();
            $table->text('biko')->nullable();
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
        Schema::dropIfExists('shohin');
    }
};
