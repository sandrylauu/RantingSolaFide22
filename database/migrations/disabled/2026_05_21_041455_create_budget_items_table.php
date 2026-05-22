<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('budget_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('budget_category_id')->constrained()->cascadeOnDelete();
        $table->string('code');
        $table->string('name');
        $table->decimal('budgeted', 15, 2)->default(0);
        $table->decimal('realized', 15, 2)->default(0);
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_items');
    }
};
