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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('main_picture')->nullable()->after('description')->change();
            
            // Make pictures nullable and ensure it holds JSON data
            $table->json('pictures')->nullable()->after('main_picture')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('main_picture')->nullable(false)->change();
            $table->string('pictures')->nullable(false)->change();
        });
    }
};
