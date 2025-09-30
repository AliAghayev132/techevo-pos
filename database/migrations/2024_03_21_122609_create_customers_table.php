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
            $table->id();
            $table->string('name');
            $table->string('last_name');
            $table->string('phone');
            $table->date('birthday')->nullable();
            $table->unsignedBigInteger('customer_origin_id')->nullable();
            $table->boolean('deleted')->default(0);
            $table->integer('order_no')->default(0);
            $table->timestamps();

            $table->foreign('customer_origin_id')
                ->references('id')
                ->on('customer_origins')
                ->onUpdate('cascade')
                ->onDelete('set null');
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
