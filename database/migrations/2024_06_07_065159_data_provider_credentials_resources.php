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
        Schema::create('data_provider_credential_resource', function (Blueprint $table) {
            $table->foreignId('data_provider_credential_id')->constrained('data_provider_credentials', 'id', 'data_provider_credential_id')->onDelete('cascade');
            $table->foreignId('resource_id')->constrained('resources', 'id', 'resource_id')->onDelete('cascade');
            $table->string('role');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
