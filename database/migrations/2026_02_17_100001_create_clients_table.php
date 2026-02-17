<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('pet_name');
            $table->string('pet_type'); // dog, cat, rabbit, etc.
            $table->string('source'); // meta_ad, google_ad, referral, walk_in, website
            $table->string('campaign_name')->nullable();
            $table->string('status')->default('active'); // active, inactive, new
            $table->integer('visits')->default(1);
            $table->decimal('lifetime_value', 10, 2)->default(0);
            $table->date('first_visit');
            $table->date('last_visit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
