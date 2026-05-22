<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('budget_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code'); // Kode anggaran (I.1, I.2, dll)
            $table->string('name'); // Uraian
            $table->string('type'); // PENDAPATAN or BELANJA
            $table->string('parent_code')->nullable(); // Kode induk untuk sub kategori
            $table->integer('level')->default(1); // Level kategori
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('budget_categories');
    }
};