<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('week_cashes', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->decimal('expect_in', 12, 2)->default(0);
            $table->decimal('expect_out', 12, 2)->default(0);
            $table->text('actual_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('week_cashes');
    }
};
