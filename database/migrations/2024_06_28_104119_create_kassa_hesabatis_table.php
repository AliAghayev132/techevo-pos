<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kassa_hesabatis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kassa_emeliyyatlari_id');
            $table->unsignedBigInteger('helper_relation_id');
            $table->unsignedBigInteger('worker_id');
            $table->decimal('amount', 10, 2);
            $table->decimal('satis_qiymeti', 10, 2)->default(0);
            $table->decimal('maya_qiymeti', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kassa_hesabatis');
    }
};
