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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // User name
            $table->string('email')->unique();          // Email
            $table->string('phone')->nullable();        // Phone number
            $table->string('password');                 // Password (hashed)
            $table->enum('role', ['admin', 'manager'])  // Role
                  ->default('manager');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
