<?php

use App\Models\ClientReview;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('client_reviews')) {
            ClientReview::query()
                ->whereIn('reviewer_name', [
                    'Rajeshwari Verma',
                    'Ankur Malhotra',
                    'Vikramaditya Nair',
                ])
                ->delete();
        }
    }

    public function down(): void
    {
        //
    }
};
