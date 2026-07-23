<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {

            $table->id();

            $table->string('assessment_name');

            $table->string('term');

            $table->string('academic_year');

            $table->date('start_date');

            $table->date('end_date');

            $table->enum('status', ['Open','Closed'])
                  ->default('Open');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};