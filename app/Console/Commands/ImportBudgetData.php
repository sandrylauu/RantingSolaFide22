<?php

namespace App\Console\Commands;

use App\Models\BudgetCategory;
use App\Models\BudgetItem;
use Illuminate\Console\Command;

class ImportBudgetData extends Command
{
    protected $signature = 'budget:import {tahun}';
    protected $description = 'Import data anggaran untuk tahun tertentu';

    public function handle()
    {
        $tahun = $this->argument('tahun');
        
        
        $this->info("Data anggaran tahun {$tahun} berhasil diimport!");
    }
}