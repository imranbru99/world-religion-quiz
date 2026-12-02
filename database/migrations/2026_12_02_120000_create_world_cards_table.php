<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('world_cards', function (Blueprint $table) {
            $table->id();
            $table->string('question_text');
            $table->string('tradition');
            $table->string('answer_line');
            $table->string('source_name');
            $table->string('age_band');
            $table->boolean('checked')->default(false);
            $table->text('explanation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('world_cards');
    }
};
