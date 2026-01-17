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
        Schema::create('data_provider_credentials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('data_provider_id')->constrained();
            $table->foreignId('team_id')->constrained();
            $table->text('credentials')->nullable();
            $table->string('status')->default('active');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_provider_credentials');
    }
};
