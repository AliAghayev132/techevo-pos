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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('model')->nullable();
            $table->string('xususiyyetler')->nullable();
            $table->string('mehsulun_kodu')->nullable()->unique();
            $table->decimal('nagd',10,2)->default(0);
            $table->decimal('birkart',10,2)->default(0);
            $table->integer('say')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
