<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // For URL generation (e.g., 'cebu-eastern-college')
            $table->enum('type', ['public', 'private'])->default('private');
            $table->string('logo_path')->nullable();
            $table->string('main_image_path')->nullable(); // For detail page banner
            $table->string('address');
            $table->text('about')->nullable(); // For detail page description
            $table->decimal('latitude', 10, 7)->nullable(); // For Mapbox
            $table->decimal('longitude', 10, 7)->nullable(); // For Mapbox
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
