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
        Schema::create('xaricden_alis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stok_id');
            $table->unsignedBigInteger('catdirilma_statusus_id');
            $table->decimal('birinin_qiymeti', 10, 2);
            $table->decimal('count', 10, 2);
            $table->unsignedBigInteger('mehsulu_adina_qebul_eden_id');
            $table->date('sifaris_verilme_tarixi');
            $table->boolean('catdirilma_saytinda_beyan_olunma');
            $table->decimal('catdirilma_qiymeti', 10, 2);
            $table->boolean('gomruk_saytinda_beyan_olunma');
            $table->decimal('gomruk_rusumu', 10, 2);
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->boolean('deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xaricden_alis');
    }
};
