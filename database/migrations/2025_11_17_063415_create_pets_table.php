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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('pet_code')->unique()->nullable(); // (Tugas 5a, 6b) Dibuat null dulu, diisi setelah save.

            // Relasi 1:M dengan Owners (Tugas 2)
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');

            $table->string('name'); // (Tugas 4a)
            $table->string('type'); // (Tugas 4a)
            $table->integer('age'); // (Tugas 3d, 6d)
            $table->decimal('weight', 5, 2); // (Tugas 3d, 6d)

            // Validasi unik (Tugas 6a)
            $table->unique(['owner_id', 'name', 'type']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
