<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_items')) {
            Schema::table('budget_items', function (Blueprint $table) {
                $table->dropForeign(['budget_category_id']);
                $table->foreign('budget_category_id')->references('id')->on('transaction_categories')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('budget_items')) {
            Schema::table('budget_items', function (Blueprint $table) {
                $table->dropForeign(['budget_category_id']);
                $table->foreign('budget_category_id')->references('id')->on('budget_categories')->cascadeOnDelete();
            });
        }
    }
};
