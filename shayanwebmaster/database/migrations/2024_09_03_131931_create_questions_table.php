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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('user_name');
            $table->string('business_type');
            $table->boolean('website');
            $table->integer('logo');
            $table->integer('instagram');
            $table->integer('phisical_ad');
            $table->integer('virtual_ad');
            $table->integer('professional_sales');
            $table->integer('coaching');
            $table->integer('seo');
            $table->text('phone');
            $table->text('decribtion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
