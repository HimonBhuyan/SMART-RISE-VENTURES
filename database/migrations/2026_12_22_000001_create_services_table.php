<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('order_number')->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category');
            $table->string('tagline');
            $table->text('summary');
            $table->longText('description');
            $table->json('scope_items');
            $table->json('sla_highlights');
            $table->json('sectors');
            $table->string('icon_key');
            $table->string('image_path')->nullable();
            $table->string('response_time')->default('24/7 SLA Support');
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
