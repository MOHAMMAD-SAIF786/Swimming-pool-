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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->nullable(); // Who We Are
            $table->string('title');
            $table->text('description_1')->nullable();
            $table->text('description_2')->nullable();
            $table->string('image_top')->nullable();
            $table->string('image_bottom_left')->nullable();
            $table->string('image_bottom_right')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
