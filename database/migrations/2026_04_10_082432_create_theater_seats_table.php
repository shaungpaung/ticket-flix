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
        Schema::create('theater_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theater_id')->constrained()->cascadeOnDelete();
            $table->string('row_label');     // A,B,C
            $table->integer('column_number'); // 1,2,3
            $table->string('seat_name');     // A1,B1,C2
            $table->enum('seat_type', ['standard','vip','premium'])->default('standard');
            $table->decimal('base_price',8,2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theater_seats');
    }
};
