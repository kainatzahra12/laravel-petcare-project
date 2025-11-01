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
        Schema::table('addtocarts', function (Blueprint $table) {
            // Add id column before owner_id
            $table->id()->first();
        });
    }

    public function down(): void
    {
        Schema::table('addtocarts', function (Blueprint $table) {
            $table->dropColumn('id');
        });
    }
};