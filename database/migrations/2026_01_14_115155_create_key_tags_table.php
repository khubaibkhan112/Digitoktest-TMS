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
        Schema::create('key_tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('translation_key_id');
            $table->unsignedBigInteger('tag_id');
            $table->unique(['translation_key_id', 'tag_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('key_tags');
    }
};
