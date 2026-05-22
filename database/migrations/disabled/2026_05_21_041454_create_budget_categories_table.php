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
    Schema::create('budget_categories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('budget_report_id')->constrained()->cascadeOnDelete();
        $table->string('code');
        $table->string('name');
        $table->enum('type', ['income', 'expense']);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_categories');
    }
};
