<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baking_classes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('class_date');
            $table->string('start_time', 5);          // format HH:MM
            $table->string('end_time', 5);            // format HH:MM
            $table->unsignedInteger('price')->default(0);
            $table->string('status', 10)->default('open'); // open | full | closed (disembunyikan)
            $table->text('description')->nullable();
            $table->json('includes')->nullable();     // daftar "sudah termasuk apa"
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->index(['class_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baking_classes');
    }
};
