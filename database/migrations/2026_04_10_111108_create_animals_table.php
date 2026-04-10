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
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('species');
            $table->string('breed')->nullable();
            $table->string('sex')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('intake_date');
            $table->string('adoption_status')->default('available');
            $table->date('adopted_at')->nullable();
            $table->boolean('is_neutered')->default(false);
            $table->text('description')->nullable();
            $table->json('photos')->nullable();
            $table->timestamps();

            $table->index(['species', 'adoption_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
