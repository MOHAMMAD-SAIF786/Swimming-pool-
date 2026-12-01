<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('why_work_with_us', function (Blueprint $table) {
            $table->id();
            $table->string('section_label')->default('WHY WORK WITH US');
            $table->string('heading')->default('Why Choose Us');
            $table->json('cards')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('why_work_with_us');
    }
};