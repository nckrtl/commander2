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
        Schema::create('data_provider_endpoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_provider_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('type');
            $table->string('endpoint');
            $table->longText('config')->nullable();
            $table->foreignId('team_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['data_provider_id', 'endpoint', 'team_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_provider_endpoints');
    }
};
