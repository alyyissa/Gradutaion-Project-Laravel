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
            $table->dropColumn('category');

            $table->unsignedBigInteger('category_id')->after('userId');
            $table->foreign('category_id')->references('id')->on('project_category')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['category_id']);

            $table->dropColumn('category_id');

            $table->enum('category', ['Web Development', 'Mobile Development', 'AI', 'Cybersecurity'])->after('id');
        });
    }
};
