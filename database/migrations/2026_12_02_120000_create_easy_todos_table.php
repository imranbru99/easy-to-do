<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('easy_todos', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('tiny')->default(false);
            $table->text('cheer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('easy_todos');
    }
};
