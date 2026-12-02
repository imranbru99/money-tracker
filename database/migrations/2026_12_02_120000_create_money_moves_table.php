<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('money_moves', function (Blueprint $table) {
            $table->id();
            $table->string('direction');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('pot');
            $table->date('on_date')->nullable();
            $table->decimal('balance_guess', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('money_moves');
    }
};
