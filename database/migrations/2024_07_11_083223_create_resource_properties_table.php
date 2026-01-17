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
        Schema::create('resource_properties', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('label');
            $table->string('value')->nullable();
            $table->string('type');
            $table->longText('config')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('resource_properties')->cascadeOnDelete();
            $table->foreignId('resource_id')->constrained()->cascadeOnDelete();
            $table->foreignId('data_provider_credential_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('data_provider_endpoint_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('resource_template_property_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_properties');
    }
};
