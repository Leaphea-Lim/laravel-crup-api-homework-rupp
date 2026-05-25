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
       Schema::create('books', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')
        ->nullable()
        ->constrained()
        ->onDelete('cascade');

    $table->foreignId('shelf_id')
        ->nullable()
        ->constrained()
        ->onDelete('set null');

    $table->string('title');

    $table->string('author');

    $table->string('genre')->nullable();

    $table->enum('status', [
        'want_to_read',
        'reading',
        'finished',
        'dropped'
    ])->default('want_to_read');

    $table->integer('rating')->nullable();

    $table->boolean('favorite')->default(false);

    $table->string('cover_image')->nullable();

    $table->date('started_at')->nullable();

    $table->date('finished_at')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
