<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_summaries', function (Blueprint $table) {

            $table->id();

            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();

            $table->foreignId('class_id')->constrained('school_classes')->cascadeOnDelete();

            $table->string('stream')->nullable();

            $table->string('term');

            $table->string('academic_year');

            $table->decimal('total',8,2);

            $table->decimal('average',8,2);

            $table->string('grade');

            $table->integer('position')->nullable();

            $table->text('teacher_comment')->nullable();

            $table->text('class_teacher_comment')->nullable();

            $table->text('principal_comment')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_summaries');
    }
};