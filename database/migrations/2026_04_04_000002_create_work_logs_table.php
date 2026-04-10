<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();
            $table->unsignedInteger('pause_duration_minutes')->default(0);
            $table->timestamp('pause_started_at')->nullable();
            $table->string('type');
            $table->timestamps();

            $table->index(['employee_id', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_logs');
    }
};
