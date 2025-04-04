   <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up(): void
        {
            Schema::create('programs', function (Blueprint $table) {
                $table->id();
                // Foreign key to link to the schools table
                $table->foreignId('school_id')->constrained()->onDelete('cascade'); // If school is deleted, delete its programs too
                $table->string('name'); // e.g., "BS – Automotive Technology"
                $table->string('icon_class')->nullable(); // e.g., "fa-solid fa-car-rear"
                $table->text('description')->nullable(); // For majors like "Major in: Electrical Technology..."
                $table->timestamps();
            });
        }

        public function down(): void
        {
            Schema::dropIfExists('programs');
        }
    };
