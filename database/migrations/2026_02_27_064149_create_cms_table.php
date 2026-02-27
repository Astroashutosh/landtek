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
    Schema::create('cms', function (Blueprint $table) {
        $table->id();

        $table->string('page')->nullable();
        $table->string('section')->nullable();
        $table->string('identifier')->nullable();
        $table->string('role')->nullable();
        $table->string('block')->nullable();
        $table->string('type')->nullable();

        $table->json('content')->nullable();   // ✅ JSON column
        $table->string('media')->nullable();

        $table->integer('sort_order')->default(0);
        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms');
    }
};
