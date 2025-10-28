<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Pest\Laravel\forgetMock;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submission_requests', function (Blueprint $table) {

            $table->id('requsetId');

            $table->unsignedBigInteger('projectId');
            $table->unsignedBigInteger('studentId');
            $table->unsignedBigInteger('supervisorId');
            $table->timestamps();
            
            $table->foreign('studentId')->references('userId')->on('users')->onDelete('cascade');
            $table->foreign('projectId')->references('projectId')->on('projects')->onDelete('cascade');
            $table->foreign('supervisorId')->references('id')->on('admin_emails')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_request');
    }
};
