<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->text('issue_description');
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('assigned_technician')->nullable()->constrained('users')->nullOnDelete();
            $table->string('maintenance_status', 30);
            $table->decimal('cost', 12, 2)->nullable();
            $table->date('repair_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['device_id', 'maintenance_status']);
            $table->index('maintenance_status');
            $table->index('repair_date');
            $table->index('completion_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_maintenances');
    }
};
