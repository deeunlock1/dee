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
        Schema::table('scholarships', function (Blueprint $table) {
            $table->string('provider_name')->nullable()->after('name');
            $table->string('contact_info')->nullable()->after('provider_name');
            $table->enum('status', ['open', 'closed'])->default('closed')->after('close_date');
        });
    }

    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropColumn(['provider_name', 'contact_info', 'status']);
        });
    }
};
