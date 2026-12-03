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
        if (! Schema::hasTable('tbl_press')) {
            Schema::create('tbl_press', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('title')->nullable();
                $table->string('link')->nullable();
                $table->string('media_type', 50)->default('youtube');
                $table->string('youtube_url')->nullable();
                $table->string('video')->nullable();
                $table->string('date_time', 30)->nullable();
                $table->string('is_active', 10)->default('1');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_press');
    }
};
