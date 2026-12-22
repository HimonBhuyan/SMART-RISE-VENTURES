<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('full_name');
            $table->string('company_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('city');
            $table->string('facility_type');
            $table->string('area_sqft')->nullable();
            $table->json('selected_services');
            $table->string('timeline')->default('Immediate (Within 15 days)');
            $table->text('message')->nullable();
            $table->string('status')->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_inquiries');
    }
};
