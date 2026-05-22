<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'budget_item_code')) {
                $table->string('budget_item_code', 50)->nullable()->after('name');
            }
            if (!Schema::hasColumn('categories', 'transaction_type')) {
                $table->enum('transaction_type', ['pemasukan', 'pengeluaran'])->nullable()->after('budget_item_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['budget_item_code', 'transaction_type']);
        });
    }
};
