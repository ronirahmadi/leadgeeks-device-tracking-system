<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->foreignId('assigned_to')->constrained('users')->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->date('assigned_date');
            $table->date('returned_date')->nullable();
            $table->text('assignment_notes')->nullable();
            $table->string('status', 30);
            $table->foreignId('transferred_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['device_id', 'status']);
            $table->index(['assigned_to', 'status']);
            $table->index('assigned_date');
            $table->index('returned_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_assignments');
    }
};
