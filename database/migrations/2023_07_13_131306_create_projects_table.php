<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status'); 
            $table->text('address'); 
            $table->decimal('latitude', 8, 6)->default(0);
            $table->decimal('longitude', 8, 6)->default(0);
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('area', 8, 2)->nullable();
            $table->integer('floors')->nullable();
            $table->timestamps();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users');

            $table->unsignedBigInteger('project_category_id');
            $table->foreign('project_category_id')
                ->references('id')
                ->on('project_categories');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
