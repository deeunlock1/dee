<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('scholarships', function (Blueprint $table) {
        $table->text('activity_hours_note')->nullable()->after('quota');
        $table->text('activity_evidence_note')->nullable()->after('activity_hours_note');
    });
}

public function down()
{
    Schema::table('scholarships', function (Blueprint $table) {
        $table->dropColumn([
            'activity_hours_note',
            'activity_evidence_note',
        ]);
    });
}

};
