<?php

namespace Database\Seeders;

use App\Models\BudgetCategory;
use Illuminate\Database\Seeder;

class BudgetCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // PENDAPATAN
            ['code' => 'I.1', 'name' => 'SISA PERHITUNGAN LEBIH TAHUN LALU', 'type' => 'PENDAPATAN'],
            ['code' => 'I.2', 'name' => 'PENDAPATAN TETAP', 'type' => 'PENDAPATAN'],
            ['code' => 'I.3', 'name' => 'PENDAPATAN BIDANG-BIDANG', 'type' => 'PENDAPATAN'],
            ['code' => 'I.4', 'name' => 'PERSEPULUHAN DAN PERSEMBAHAN SYUKUR LAINNYA', 'type' => 'PENDAPATAN'],
            ['code' => 'I.5', 'name' => 'PENDAPATAN LAIN-LAIN', 'type' => 'PENDAPATAN'],
            ['code' => 'I.6', 'name' => 'URUSAN KAS DAN PERHITUNGAN', 'type' => 'PENDAPATAN'],
            // BELANJA
            ['code' => 'II.1', 'name' => 'SISA KURANG PERHITUNGAN TAHUN LALU', 'type' => 'BELANJA'],
            ['code' => 'II.2', 'name' => 'BELANJA TETAP', 'type' => 'BELANJA'],
            ['code' => 'II.3', 'name' => 'BELANJA BARANG', 'type' => 'BELANJA'],
            ['code' => 'II.4', 'name' => 'BELANJA PEMELIHARAAN', 'type' => 'BELANJA'],
            ['code' => 'II.5', 'name' => 'BELANJA PERJALANAN DINAS', 'type' => 'BELANJA'],
            ['code' => 'II.6', 'name' => 'BELANJA RAPAT-RAPAT', 'type' => 'BELANJA'],
            ['code' => 'II.7', 'name' => 'BELANJA BIDANG-BIDANG', 'type' => 'BELANJA'],
            ['code' => 'II.8', 'name' => 'BELANJA LAIN-LAIN', 'type' => 'BELANJA'],
            ['code' => 'II.9', 'name' => 'URUSAN KAS DAN PERHITUNGAN', 'type' => 'BELANJA'],
        ];

        foreach ($categories as $cat) {
            BudgetCategory::updateOrCreate(
                ['code' => $cat['code']],
                ['name' => $cat['name'], 'type' => $cat['type']]
            );
        }
    }
}