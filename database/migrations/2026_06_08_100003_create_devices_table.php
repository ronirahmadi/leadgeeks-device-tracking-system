<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code', 50)->unique();
            $table->string('serial_number', 100)->unique();
            $table->string('device_name', 150);
            $table->foreignId('device_type_id')->constrained('device_types')->restrictOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('status_id')->constrained('device_statuses')->restrictOnDelete();
            $table->date('purchase_date')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->date('last_checked_date')->nullable();
            $table->string('location', 150)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('device_type_id');
            $table->index('assigned_user_id');
            $table->index('status_id');
            $table->index('location');
            $table->index('last_checked_date');
            $table->index(['status_id', 'device_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
