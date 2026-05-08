<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storage_cells', function (Blueprint $table) {
            $table->id();
            $table->string('cell_number')->unique();
            $table->string('section', 100)->nullable();
            $table->unsignedTinyInteger('level')->nullable();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->string('status', 30)->default('free');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storage_cells');
    }
};
