<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->string('nama_projek');
            $table->enum('kategori', ['Web App', 'Mobile App', 'UI/UX Design', 'Other'])->default('Web App');
            $table->string('peran')->nullable();
            $table->string('teknologi')->nullable();
            $table->string('logo')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('link')->nullable();
            $table->string('github_link')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projek');
    }
};