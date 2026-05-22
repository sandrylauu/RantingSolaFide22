<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('budget_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('transaction_categories');
            $table->string('code')->unique();
            $table->string('name');
            $table->decimal('budgeted', 15, 2)->default(0);
            $table->decimal('realized', 15, 2)->default(0);
            $table->year('year');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['year', 'category_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('budget_items');
    }
};