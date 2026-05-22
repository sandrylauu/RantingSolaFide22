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
            $table->foreignId('budget_category_id')->constrained()->onDelete('cascade');
            $table->string('code'); // Kode detail (I.1.01, dll)
            $table->string('name'); // Uraian detail
            $table->decimal('budgeted', 15, 2)->default(0); // DianGGARKAN
            $table->decimal('realized', 15, 2)->default(0); // REALISASI
            $table->text('description')->nullable(); // KETERANGAN
            $table->year('year')->default(2025);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('budget_items');
    }
};