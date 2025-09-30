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
        Schema::create('kassa_emeliyyatlaris', function (Blueprint $table) {
            $table->id();
            $table->string('emeliyyat_adi');
            $table->boolean('input_output')
                ->comment('1-input,2-output');
            $table->boolean('system_other')
                ->default(0)
                ->comment('0-system,1-other');
            $table->boolean('deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kassa_emeliyyatlaris');
    }
};
