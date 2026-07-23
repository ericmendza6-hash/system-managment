<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_structures', function (Blueprint $table) {

            $table->decimal('tuition_fee',10,2)->default(0)->after('amount');
            $table->decimal('exam_fee',10,2)->default(0);
            $table->decimal('activity_fee',10,2)->default(0);
            $table->decimal('library_fee',10,2)->default(0);
            $table->decimal('ict_fee',10,2)->default(0);
            $table->decimal('transport_fee',10,2)->default(0);
            $table->decimal('boarding_fee',10,2)->default(0);
            $table->decimal('other_fee',10,2)->default(0);

            $table->decimal('total_fee',10,2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('fee_structures', function (Blueprint $table) {

            $table->dropColumn([
                'tuition_fee',
                'exam_fee',
                'activity_fee',
                'library_fee',
                'ict_fee',
                'transport_fee',
                'boarding_fee',
                'other_fee',
                'total_fee'
            ]);

        });
    }
};