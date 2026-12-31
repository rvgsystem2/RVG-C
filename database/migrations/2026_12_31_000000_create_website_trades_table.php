<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Visitors ne jo kaam likhe, jo hamari list mein nahi the.
        Schema::create('website_trades', function (Blueprint $table) {
            $table->id();
            $table->string('work', 40)->unique();
            $table->unsignedInteger('hits')->default(1);
            $table->json('setup')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_trades');
    }
};
