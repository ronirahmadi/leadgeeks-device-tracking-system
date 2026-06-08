<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentation_role', function (Blueprint $table) {
            $table->foreignId('documentation_id')->constrained('documentations')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();

            $table->primary(['documentation_id', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentation_role');
    }
};
