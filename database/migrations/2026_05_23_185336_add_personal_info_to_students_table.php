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
        Schema::table('students', function (Blueprint $table) {
            $table->string('national_id', 13)->nullable()->after('student_code');
            $table->date('birth_date')->nullable()->after('national_id');
            $table->string('phone', 20)->nullable()->after('birth_date');
            $table->text('address')->nullable()->after('phone');
            $table->string('parent_name')->nullable()->after('address');
            $table->string('parent_phone', 20)->nullable()->after('parent_name');
            $table->unsignedBigInteger('family_income')->nullable()->after('parent_phone');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'national_id', 'birth_date', 'phone', 'address',
                'parent_name', 'parent_phone', 'family_income',
            ]);
        });
    }
};
