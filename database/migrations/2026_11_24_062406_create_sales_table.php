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
        Schema::create('sales', function (Blueprint $table) {
            $table->string('sal_no', 20)->default('0');
            $table->string('customer_id', 6)->default('');
            $table->integer('meisai_no');
            $table->integer('shohin_id')->nullable();
            $table->string('shohin_name', 100);
            $table->integer('tanka');
            $table->integer('suryo');
            $table->integer('tax');
            $table->integer('souryo');
            $table->integer('total');
            $table->boolean('active')->default(true);
            $table->dateTime('created')->nullable();
            $table->dateTime('modified')->nullable();

            $table->primary(['sal_no', 'customer_id', 'meisai_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
