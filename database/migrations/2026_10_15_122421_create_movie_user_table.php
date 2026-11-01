<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('movie_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            // Database constraint: voorkomt duplicaten van favorieten op databaseniveau
            $table->unique(['user_id', 'movie_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_user');
    }
};
