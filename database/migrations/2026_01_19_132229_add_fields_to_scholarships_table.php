<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('scholarships', function (Blueprint $table) {
        $table->text('qualification')->nullable()->after('description');
        $table->string('type')->nullable()->after('qualification');
        $table->decimal('amount', 10, 2)->change();
        $table->text('remark')->nullable()->after('amount');
        $table->date('open_date')->nullable()->after('remark');
        $table->date('close_date')->nullable()->after('open_date');
    });
}

public function down()
{
    Schema::table('scholarships', function (Blueprint $table) {
        $table->dropColumn([
            'qualification',
            'type',
            'remark',
            'open_date',
            'close_date',
        ]);
    });
}

};
