<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('archives', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->string('original_name');
            $table->string('path');
            $table->string('description')->nullable();
            $table->integer('year')->nullable();
            $table->enum('status', ['uploaded', 'verified', 'approved', 'rejected'])->default('uploaded');
            $table->unsignedInteger('verified_by')->nullable();
            $table->unsignedInteger('approved_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('verified_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('archives');
    }
};
