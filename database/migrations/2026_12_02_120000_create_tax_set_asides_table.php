<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_set_asides', function (Blueprint $table) {
            $table->id();
            $table->string('period');
            $table->decimal('set_aside', 12, 2)->default(0);
            $table->boolean('paid_in')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_set_asides');
    }
};
