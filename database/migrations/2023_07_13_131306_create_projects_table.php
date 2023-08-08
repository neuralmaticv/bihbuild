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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address'); // Add the 'address' field as a text (long string
            $table->decimal('latitude', 8, 6)->default(0); // Add the 'latitude' field as a decimal with 10 total digits and 8 decimal places
            $table->decimal('longitude', 8, 6)->default(0); // Add the 'longitude' field as a decimal with 11 total digits and 8 decimal places
            //https://stackoverflow.com/a/1196429
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('area', 8, 2)->default(0); // Add the 'area' field as a decimal with 8 total digits and 2 decimal places
            $table->integer('floors'); // Add the 'floors_number' field as an integer
            $table->timestamps();

            $table->unsignedBigInteger('project_category_id');
            $table->foreign('project_category_id')
                ->references('id')
                ->on('project_categories');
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
