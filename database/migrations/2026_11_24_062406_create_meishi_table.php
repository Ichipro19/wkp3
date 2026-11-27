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
        Schema::create('meishi', function (Blueprint $table) {
            $table->increments('id')->unique('id');
            $table->integer('design_kbn')->nullable();
            $table->integer('meishi_kbn')->nullable();
            $table->integer('design_image_id')->nullable();
            $table->string('design_template_id', 5)->nullable();
            $table->text('design_text')->nullable();
            $table->integer('logo_image_id')->nullable();
            $table->string('company', 50)->nullable();
            $table->string('busho', 50)->nullable();
            $table->string('yakushoku', 50)->nullable();
            $table->string('name', 50)->nullable();
            $table->string('kana', 50)->nullable();
            $table->string('yubin', 10)->nullable();
            $table->string('todofuken', 10)->nullable();
            $table->string('jusho', 200)->nullable();
            $table->string('tatemonomei', 100)->nullable();
            $table->string('tel1', 20)->nullable();
            $table->string('fax', 20)->nullable();
            $table->string('mail', 100)->nullable();
            $table->string('url', 100)->nullable();
            $table->boolean('active')->default(true);
            $table->dateTime('created')->nullable();
            $table->dateTime('modified')->nullable();

            $table->primary(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meishi');
    }
};
