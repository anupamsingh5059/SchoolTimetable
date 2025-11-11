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
        Schema::create('school_timetables', function (Blueprint $table) {
            $table->id();
            $table->string('grade')->default('Grade 1');
            $table->string('day'); // e.g. MON, TUE, etc.

            // Period columns
            $table->string('period_1')->nullable(); // 9:25–10:05
            $table->string('period_2')->nullable(); // 10:05–10:45
            $table->string('period_3')->nullable(); // 11:10–11:50
            $table->string('period_4')->nullable(); // 11:50–12:30
            $table->string('period_5')->nullable(); // 1:10–1:50
            $table->string('period_6')->nullable(); // 1:50–2:30
            $table->string('period_7')->nullable(); // 2:35–3:15
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_timetables');
    }
};
