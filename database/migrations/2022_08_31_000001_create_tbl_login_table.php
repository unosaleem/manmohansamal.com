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
        if (! Schema::hasTable('tbl_login')) {
            Schema::create('tbl_login', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('mobile', 30)->nullable();
                $table->string('password');
                $table->string('salt_password')->nullable();
                $table->string('is_active', 10)->default('1');
                $table->string('date_time', 30)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_login');
    }
};
