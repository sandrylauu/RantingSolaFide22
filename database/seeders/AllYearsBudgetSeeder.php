<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BudgetCategory;
use App\Models\BudgetItem;

class AllYearsBudgetSeeder extends Seeder
{
    public function run()
    {
        // Hapus semua data lama
        BudgetItem::truncate();
        
        // Ambil semua kategori
        $categories = BudgetCategory::all();
        
        if ($categories->isEmpty()) {
            $this->command->error('Tidak ada kategori! Jalankan BudgetCategorySeeder dulu.');
            return;
        }
        
        // Data anggaran untuk semua tahun (2024, 2025, 2026)
        $budgetData = [
            // Pendapatan
            ['category_code' => 'I.1', 'code' => 'I.1.01', 'name' => 'Sisa Lebih Perhitungan Tahun Lalu'],
            ['category_code' => 'I.2', 'code' => 'I.2.01', 'name' => 'Kolekta Ibadah'],
            ['category_code' => 'I.2', 'code' => 'I.2.02.1', 'name' => 'Iuran Anggota'],
            ['category_code' => 'I.2', 'code' => 'I.2.02.2', 'name' => 'Iuran Pengurus'],
            ['category_code' => 'I.2', 'code' => 'I.2.02.3', 'name' => 'Iuran Pembina'],
            ['category_code' => 'I.2', 'code' => 'I.2.04', 'name' => 'Subsidi Jemaat'],
            ['category_code' => 'I.3', 'code' => 'I.3.01', 'name' => 'Bidang I'],
            ['category_code' => 'I.3', 'code' => 'I.3.02', 'name' => 'Bidang II'],
            ['category_code' => 'I.3', 'code' => 'I.3.03', 'name' => 'Bidang III'],
            ['category_code' => 'I.3', 'code' => 'I.3.05', 'name' => 'Bidang V'],
            ['category_code' => 'I.5', 'code' => 'I.5.01', 'name' => 'Sumbangan-sumbangan'],
            ['category_code' => 'I.5', 'code' => 'I.5.02', 'name' => 'Lain-lain'],
            // Belanja
            ['category_code' => 'II.2', 'code' => 'II.2.02', 'name' => 'Iuran Ranting ke Cabang'],
            ['category_code' => 'II.2', 'code' => 'II.2.03', 'name' => 'Kontribusi MPPC'],
            ['category_code' => 'II.3', 'code' => 'II.3.01', 'name' => 'Belanja ATK'],
            ['category_code' => 'II.3', 'code' => 'II.3.02', 'name' => 'Belanja Inventaris'],
            ['category_code' => 'II.4', 'code' => 'II.4.01', 'name' => 'Belanja Pemeliharaan Inventaris'],
            ['category_code' => 'II.6', 'code' => 'II.6.01a', 'name' => 'Belanja Rapat Koordinasi'],
            ['category_code' => 'II.6', 'code' => 'II.6.01b', 'name' => 'Belanja Rapat Konsultasi'],
            ['category_code' => 'II.6', 'code' => 'II.6.02', 'name' => 'Belanja Rapat Kerja Ranting'],
            ['category_code' => 'II.7', 'code' => 'II.7.01', 'name' => 'Bidang I'],
            ['category_code' => 'II.7', 'code' => 'II.7.02', 'name' => 'Bidang II'],
            ['category_code' => 'II.7', 'code' => 'II.7.03', 'name' => 'Bidang III'],
            ['category_code' => 'II.7', 'code' => 'II.7.04', 'name' => 'Bidang IV'],
            ['category_code' => 'II.7', 'code' => 'II.7.05', 'name' => 'Bidang V'],
            ['category_code' => 'II.8', 'code' => 'II.8.02', 'name' => 'Lain-lain'],
        ];
        
        // Nilai anggaran per tahun
        $values = [
            2024 => [
                // Pendapatan
                'I.1.01' => ['budgeted' => 2000000, 'realized' => 2000000],
                'I.2.01' => ['budgeted' => 3500000, 'realized' => 3800000],
                'I.2.02.1' => ['budgeted' => 1200000, 'realized' => 1300000],
                'I.2.02.2' => ['budgeted' => 1500000, 'realized' => 1500000],
                'I.2.02.3' => ['budgeted' => 1200000, 'realized' => 1000000],
                'I.2.04' => ['budgeted' => 800000, 'realized' => 800000],
                'I.3.01' => ['budgeted' => 80000, 'realized' => 60000],
                'I.3.02' => ['budgeted' => 0, 'realized' => 1000000],
                'I.3.03' => ['budgeted' => 1500000, 'realized' => 1200000],
                'I.3.05' => ['budgeted' => 15000000, 'realized' => 18000000],
                'I.5.01' => ['budgeted' => 2000000, 'realized' => 1200000],
                'I.5.02' => ['budgeted' => 400000, 'realized' => 20000000],
                // Belanja
                'II.2.02' => ['budgeted' => 150000, 'realized' => 100000],
                'II.2.03' => ['budgeted' => 40000, 'realized' => 80000],
                'II.3.01' => ['budgeted' => 400000, 'realized' => 40000],
                'II.3.02' => ['budgeted' => 150000, 'realized' => 150000],
                'II.4.01' => ['budgeted' => 250000, 'realized' => 50000],
                'II.6.01a' => ['budgeted' => 200000, 'realized' => 200000],
                'II.6.01b' => ['budgeted' => 100000, 'realized' => 0],
                'II.6.02' => ['budgeted' => 4000000, 'realized' => 4000000],
                'II.7.01' => ['budgeted' => 4500000, 'realized' => 4200000],
                'II.7.02' => ['budgeted' => 5000000, 'realized' => 5500000],
                'II.7.03' => ['budgeted' => 10000000, 'realized' => 6500000],
                'II.7.04' => ['budgeted' => 900000, 'realized' => 500000],
                'II.7.05' => ['budgeted' => 3000000, 'realized' => 7500000],
                'II.8.02' => ['budgeted' => 400000, 'realized' => 12000000],
            ],
            2025 => [
                // Pendapatan
                'I.1.01' => ['budgeted' => 2118200, 'realized' => 2118200],
                'I.2.01' => ['budgeted' => 4000000, 'realized' => 5804500],
                'I.2.02.1' => ['budgeted' => 1440000, 'realized' => 1636000],
                'I.2.02.2' => ['budgeted' => 1800000, 'realized' => 1800000],
                'I.2.02.3' => ['budgeted' => 1500000, 'realized' => 1200000],
                'I.2.04' => ['budgeted' => 1000000, 'realized' => 1000000],
                'I.3.01' => ['budgeted' => 100000, 'realized' => 79000],
                'I.3.02' => ['budgeted' => 0, 'realized' => 1399000],
                'I.3.03' => ['budgeted' => 1771000, 'realized' => 1474000],
                'I.3.05' => ['budgeted' => 18200800, 'realized' => 23863000],
                'I.5.01' => ['budgeted' => 2500000, 'realized' => 1600000],
                'I.5.02' => ['budgeted' => 500000, 'realized' => 25168000],
                // Belanja
                'II.2.02' => ['budgeted' => 180000, 'realized' => 120000],
                'II.2.03' => ['budgeted' => 50000, 'realized' => 100000],
                'II.3.01' => ['budgeted' => 500000, 'realized' => 50000],
                'II.3.02' => ['budgeted' => 200000, 'realized' => 200000],
                'II.4.01' => ['budgeted' => 300000, 'realized' => 65000],
                'II.6.01a' => ['budgeted' => 250000, 'realized' => 250000],
                'II.6.01b' => ['budgeted' => 150000, 'realized' => 0],
                'II.6.02' => ['budgeted' => 5000000, 'realized' => 5000000],
                'II.7.01' => ['budgeted' => 5100000, 'realized' => 4968900],
                'II.7.02' => ['budgeted' => 5900000, 'realized' => 6682900],
                'II.7.03' => ['budgeted' => 12250000, 'realized' => 7909200],
                'II.7.04' => ['budgeted' => 1100000, 'realized' => 596000],
                'II.7.05' => ['budgeted' => 3400000, 'realized' => 8964500],
                'II.8.02' => ['budgeted' => 500000, 'realized' => 14484200],
            ],
            2026 => [
                // Pendapatan (proyeksi)
                'I.1.01' => ['budgeted' => 2500000, 'realized' => 0],
                'I.2.01' => ['budgeted' => 4500000, 'realized' => 0],
                'I.2.02.1' => ['budgeted' => 1500000, 'realized' => 0],
                'I.2.02.2' => ['budgeted' => 2000000, 'realized' => 0],
                'I.2.02.3' => ['budgeted' => 1600000, 'realized' => 0],
                'I.2.04' => ['budgeted' => 1200000, 'realized' => 0],
                'I.3.01' => ['budgeted' => 150000, 'realized' => 0],
                'I.3.02' => ['budgeted' => 0, 'realized' => 0],
                'I.3.03' => ['budgeted' => 2000000, 'realized' => 0],
                'I.3.05' => ['budgeted' => 20000000, 'realized' => 0],
                'I.5.01' => ['budgeted' => 3000000, 'realized' => 0],
                'I.5.02' => ['budgeted' => 1000000, 'realized' => 0],
                // Belanja (proyeksi)
                'II.2.02' => ['budgeted' => 200000, 'realized' => 0],
                'II.2.03' => ['budgeted' => 100000, 'realized' => 0],
                'II.3.01' => ['budgeted' => 600000, 'realized' => 0],
                'II.3.02' => ['budgeted' => 250000, 'realized' => 0],
                'II.4.01' => ['budgeted' => 350000, 'realized' => 0],
                'II.6.01a' => ['budgeted' => 300000, 'realized' => 0],
                'II.6.01b' => ['budgeted' => 200000, 'realized' => 0],
                'II.6.02' => ['budgeted' => 6000000, 'realized' => 0],
                'II.7.01' => ['budgeted' => 6000000, 'realized' => 0],
                'II.7.02' => ['budgeted' => 7000000, 'realized' => 0],
                'II.7.03' => ['budgeted' => 15000000, 'realized' => 0],
                'II.7.04' => ['budgeted' => 1500000, 'realized' => 0],
                'II.7.05' => ['budgeted' => 4000000, 'realized' => 0],
                'II.8.02' => ['budgeted' => 1000000, 'realized' => 0],
            ],
        ];
        
        $tahunList = [2024, 2025, 2026];
        
        foreach ($tahunList as $tahun) {
            foreach ($budgetData as $data) {
                $category = $categories->firstWhere('code', $data['category_code']);
                if ($category) {
                    $value = $values[$tahun][$data['code']] ?? ['budgeted' => 0, 'realized' => 0];
                    
                    BudgetItem::create([
                        'budget_category_id' => $category->id,
                        'code' => $data['code'],
                        'name' => $data['name'],
                        'budgeted' => $value['budgeted'],
                        'realized' => $value['realized'],
                        'description' => 'Tahun ' . $tahun,
                        'year' => $tahun
                    ]);
                }
            }
            $this->command->info("Data tahun {$tahun} berhasil ditambahkan (" . BudgetItem::where('year', $tahun)->count() . " items)");
        }
        
        $this->command->info("\n========================================");
        $this->command->info("All Years Budget Seeder Selesai!");
        $this->command->info("========================================");
        $this->command->info("Total data: " . BudgetItem::count() . " items");
        $this->command->info("  - Tahun 2024: " . BudgetItem::where('year', 2024)->count() . " items");
        $this->command->info("  - Tahun 2025: " . BudgetItem::where('year', 2025)->count() . " items");
        $this->command->info("  - Tahun 2026: " . BudgetItem::where('year', 2026)->count() . " items");
    }
}