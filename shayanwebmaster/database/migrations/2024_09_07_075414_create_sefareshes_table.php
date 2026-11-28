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
        Schema::create('sefareshes', function (Blueprint $table) {
            $table->id();
            $table->string('logo_design')->nullable();
            $table->string('coding')->nullable();
            $table->string('graphic_design')->nullable();
            $table->string('wordpress')->nullable();
            $table->string('seo')->nullable();
            $table->string('instagram')->nullable();
            $table->string('digital_package')->nullable();
            $table->string('presentor_code')->nullable();
            $table->string('phone');
            $table->text('describtion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sefareshes');
    }
};
