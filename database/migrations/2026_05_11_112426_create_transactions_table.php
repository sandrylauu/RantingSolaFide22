<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained();
                $table->foreignId('user_id')->constrained();
                $table->string('description');
                $table->decimal('amount', 15, 2);
                $table->enum('type', ['pemasukan', 'pengeluaran']);
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->foreignId('approved_by')->nullable()->constrained('users');
                $table->date('transaction_date');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};