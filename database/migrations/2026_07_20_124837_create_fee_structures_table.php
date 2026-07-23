<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {

            $table->id();

            $table->foreignId('class_id')
                  ->constrained('school_classes')
                  ->cascadeOnDelete();

            $table->string('term');

            $table->year('year');

            $table->decimal('tuition_fee',10,2)->default(0);
            $table->decimal('exam_fee',10,2)->default(0);
            $table->decimal('activity_fee',10,2)->default(0);
            $table->decimal('library_fee',10,2)->default(0);
            $table->decimal('ict_fee',10,2)->default(0);
            $table->decimal('transport_fee',10,2)->default(0);
            $table->decimal('boarding_fee',10,2)->default(0);
            $table->decimal('other_fee',10,2)->default(0);

            $table->decimal('total_fee',10,2);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};