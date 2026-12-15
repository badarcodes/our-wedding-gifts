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
        Schema::create('gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_checked')->default(false);
            $table->string('category', 100)->index();
            $table->string('detail', 255);
            $table->string('status', 50)->default('Belum Dibeli')->index();
            $table->string('brand', 150)->nullable();
            $table->unsignedBigInteger('budget')->default(0);
            $table->unsignedBigInteger('realisasi')->nullable();
            $table->text('notes_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
