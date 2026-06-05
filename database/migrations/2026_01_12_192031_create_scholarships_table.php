<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScholarshipsTable extends Migration
{
    public function up(): void
{
    Schema::create('scholarships', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // ชื่อทุน
        $table->text('description')->nullable(); // รายละเอียด
        $table->text('qualification')->nullable(); // คุณสมบัติ
        $table->enum('type', ['ให้เปล่า', 'กยศ', 'อื่นๆ']);
        $table->decimal('amount', 10, 2)->nullable();
        $table->text('remark')->nullable();
        $table->date('open_date')->nullable();
        $table->date('close_date')->nullable();
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
    });
}

}
