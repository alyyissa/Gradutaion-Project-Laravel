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
            $table->enum('category', [
                'Web Development',
                'Artificial Intelligence',
                'Mobile Development',
                'Cyber Security'
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->enum('category', [
                'Web Development',
                'Artificial Intellagence', // Wrong spelling
                'Mobile Development',
                'Cyber Secuirity' // Wrong spelling
            ])->change();
        });
    }
};
