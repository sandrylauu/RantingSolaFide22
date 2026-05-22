<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BudgetCategory;
use App\Models\BudgetItem;

class BudgetDataSeeder extends Seeder
{
    public function run()
    {
        // ==================== PENDAPATAN ====================
        
        // I.1 SISA PERHITUNGAN LEBIH TAHUN LALU
        $catI1 = BudgetCategory::create([
            'code' => 'I.1', 'name' => 'SISA PERHITUNGAN LEBIH TAHUN LALU', 
            'type' => 'PENDAPATAN', 'level' => 1
        ]);
        BudgetItem::create([
            'budget_category_id' => $catI1->id, 'code' => 'I.1.01',
            'name' => 'Sisa Lebih Perhitungan Tahun Lalu',
            'budgeted' => 2118200, 'realized' => 2118200,
            'description' => 'Sisa dana tahun sebelumnya', 'year' => 2025
        ]);
        
        // I.2 PENDAPATAN TETAP
        $catI2 = BudgetCategory::create([
            'code' => 'I.2', 'name' => 'PENDAPATAN TETAP',
            'type' => 'PENDAPATAN', 'level' => 1
        ]);
        
        $itemsI2 = [
            ['I.2.01', 'Kolekta Ibadah', 4000000, 5804500],
            ['I.2.02.1', 'Iuran Anggota', 1440000, 1636000],
            ['I.2.02.2', 'Iuran Pengurus', 1800000, 1800000],
            ['I.2.02.3', 'Iuran Pembina', 1500000, 1200000],
            ['I.2.04', 'Subsidi Jemaat', 1000000, 1000000],
        ];
        
        foreach ($itemsI2 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catI2->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // I.3 PENDAPATAN BIDANG-BIDANG
        $catI3 = BudgetCategory::create([
            'code' => 'I.3', 'name' => 'PENDAPATAN BIDANG-BIDANG',
            'type' => 'PENDAPATAN', 'level' => 1
        ]);
        
        $itemsI3 = [
            ['I.3.01', 'Bidang I', 100000, 79000],
            ['I.3.02', 'Bidang II', 0, 1399000],
            ['I.3.03', 'Bidang III', 1771000, 1474000],
            ['I.3.05', 'Bidang V', 18200800, 23863000],
        ];
        
        foreach ($itemsI3 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catI3->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // I.5 PENDAPATAN LAIN-LAIN
        $catI5 = BudgetCategory::create([
            'code' => 'I.5', 'name' => 'PENDAPATAN LAIN-LAIN',
            'type' => 'PENDAPATAN', 'level' => 1
        ]);
        
        $itemsI5 = [
            ['I.5.01', 'Sumbangan-sumbangan', 2500000, 1600000],
            ['I.5.02', 'Lain-lain', 500000, 25168000],
        ];
        
        foreach ($itemsI5 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catI5->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // ==================== BELANJA ====================
        
        // II.2 BELANJA TETAP
        $catII2 = BudgetCategory::create([
            'code' => 'II.2', 'name' => 'BELANJA TETAP',
            'type' => 'BELANJA', 'level' => 1
        ]);
        
        $itemsII2 = [
            ['II.2.02', 'Iuran Ranting ke Cabang', 180000, 120000],
            ['II.2.03', 'Kontribusi MPPC', 50000, 100000],
        ];
        
        foreach ($itemsII2 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catII2->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // II.3 BELANJA BARANG
        $catII3 = BudgetCategory::create([
            'code' => 'II.3', 'name' => 'BELANJA BARANG',
            'type' => 'BELANJA', 'level' => 1
        ]);
        
        $itemsII3 = [
            ['II.3.01', 'Belanja ATK', 500000, 50000],
            ['II.3.02', 'Belanja Inventaris', 200000, 200000],
        ];
        
        foreach ($itemsII3 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catII3->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // II.4 BELANJA PEMELIHARAAN
        $catII4 = BudgetCategory::create([
            'code' => 'II.4', 'name' => 'BELANJA PEMELIHARAAN',
            'type' => 'BELANJA', 'level' => 1
        ]);
        
        BudgetItem::create([
            'budget_category_id' => $catII4->id, 'code' => 'II.4.01',
            'name' => 'Belanja Pemeliharaan Inventaris',
            'budgeted' => 300000, 'realized' => 65000,
            'year' => 2025
        ]);
        
        // II.6 BELANJA RAPAT-RAPAT
        $catII6 = BudgetCategory::create([
            'code' => 'II.6', 'name' => 'BELANJA RAPAT-RAPAT',
            'type' => 'BELANJA', 'level' => 1
        ]);
        
        $itemsII6 = [
            ['II.6.01a', 'Belanja Rapat Koordinasi', 250000, 250000],
            ['II.6.02', 'Belanja Rapat Kerja Ranting', 5000000, 5000000],
        ];
        
        foreach ($itemsII6 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catII6->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // II.7 BELANJA BIDANG-BIDANG
        $catII7 = BudgetCategory::create([
            'code' => 'II.7', 'name' => 'BELANJA BIDANG-BIDANG',
            'type' => 'BELANJA', 'level' => 1
        ]);
        
        $itemsII7 = [
            ['II.7.01', 'Bidang I', 5100000, 4968900],
            ['II.7.02', 'Bidang II', 5900000, 6682900],
            ['II.7.03', 'Bidang III', 12250000, 7909200],
            ['II.7.04', 'Bidang IV', 1100000, 596000],
            ['II.7.05', 'Bidang V', 3400000, 8964500],
        ];
        
        foreach ($itemsII7 as $item) {
            BudgetItem::create([
                'budget_category_id' => $catII7->id, 'code' => $item[0],
                'name' => $item[1], 'budgeted' => $item[2], 'realized' => $item[3],
                'year' => 2025
            ]);
        }
        
        // II.8 BELANJA LAIN-LAIN
        $catII8 = BudgetCategory::create([
            'code' => 'II.8', 'name' => 'BELANJA LAIN-LAIN',
            'type' => 'BELANJA', 'level' => 1
        ]);
        
        BudgetItem::create([
            'budget_category_id' => $catII8->id, 'code' => 'II.8.02',
            'name' => 'Lain-lain', 'budgeted' => 500000, 'realized' => 14484200,
            'year' => 2025
        ]);
        
        $this->command->info('Budget data seeded successfully!');
    }
}