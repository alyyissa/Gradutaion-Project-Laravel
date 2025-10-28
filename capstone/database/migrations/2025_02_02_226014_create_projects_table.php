<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use League\CommonMark\Reference\ReferenceParser;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            $table->id('projectId');

            $table->unsignedBigInteger('userId');
            $table->unsignedBigInteger('supervisorId');

            $table->string('title');
            $table->json('skills_and_techniques');
            $table->enum('date_of_graduation',
            ['2015-2016','2016-2017','2017-2018','2018-2019','2019-2020',
            '2020-2021','2021-2022','2022-2023','2023-2024','2024-2025',]);
            $table->json('resources');
            $table->enum('category',
            ['Web Development','Artificial Intellagence','Mobile Development','Cyber Secuirity']);
            $table->text('description');
            $table->float('rating')->default(0.0);
            $table->integer('visit_counter')->default(0);
            $table->string('file_path');
            $table->timestamps();

            $table->foreign('supervisorId')->references('id')->on('admin_emails')->onDelete('cascade');
            $table->foreign('userId')->references('userId')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

