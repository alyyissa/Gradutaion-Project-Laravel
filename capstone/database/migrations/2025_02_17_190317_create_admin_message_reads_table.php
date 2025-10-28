<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminMessageReadsTable extends Migration
{
    public function up(): void
    {
        Schema::create('admin_message_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('adminId');
            $table->unsignedBigInteger('messageId');       
            $table->timestamps();
            
            $table->foreign('adminId')->references('id')->on('admin_emails')->onDelete('cascade');
            $table->foreign('messageId')->references('id')->on('messages')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_message_reads');
    }
}
