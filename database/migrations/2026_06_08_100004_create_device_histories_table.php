<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->foreignId('performed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50);
            $table->foreignId('previous_status_id')->nullable()->constrained('device_statuses')->nullOnDelete();
            $table->foreignId('new_status_id')->nullable()->constrained('device_statuses')->nullOnDelete();
            $table->foreignId('previous_assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('new_assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('previous_location', 150)->nullable();
            $table->string('new_location', 150)->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('device_id');
            $table->index('action');
            $table->index('performed_by_user_id');
            $table->index('created_at');
            $table->index(['device_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_histories');
    }
};
