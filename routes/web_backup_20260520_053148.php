<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\SuperadminDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\BudgetReportController;
use App\Http\Controllers\SuperadminBudgetController;
use App\Http\Controllers\UserApprovalController;
use App\Http\Controllers\BudgetInputController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('budget-report', [SuperadminBudgetController::class, 'index'])->name('budget.report');
    Route::get('budget/pdf', [SuperadminBudgetController::class, 'exportPDF'])->name('budget.pdf');
    Route::post('budget/import', [SuperadminBudgetController::class, 'import'])->name('budget.import');
    Route::get('budget/download-template', [SuperadminBudgetController::class, 'downloadTemplate'])->name('budget.download-template');
    Route::post('budget/add-year', [SuperadminBudgetController::class, 'addYear'])->name('budget.add-year');
});
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    // Route untuk budget report
    Route::get('budget-report', [SuperadminBudgetController::class, 'index'])->name('budget.report');
    Route::get('budget/pdf', [SuperadminBudgetController::class, 'exportPDF'])->name('budget.pdf');
    
    // TAMBAHKAN ROUTE INI:
    Route::post('budget/import', [SuperadminBudgetController::class, 'import'])->name('budget.import');
    Route::get('budget/download-template', [SuperadminBudgetController::class, 'downloadTemplate'])->name('budget.download-template');
    Route::post('budget/add-year', [SuperadminBudgetController::class, 'addYear'])->name('budget.add-year');
});
// ==================== WELCOME PAGE ====================
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Laporan Anggaran
Route::get('/budget-report', [SuperadminBudgetController::class, 'index'])->name('superadmin.budget.report');
Route::get('/budget-report/pdf', [SuperadminBudgetController::class, 'exportPDF'])->name('superadmin.budget.pdf');
Route::post('/budget/import-new-year', [BudgetInputController::class, 'importNewYear'])->name('superadmin.budget.input.importNewYear');

// Di dalam group superadmin, tambahkan:
Route::post('/budget-report/add-year', [SuperadminBudgetController::class, 'addYear'])->name('budget.addYear');// ==================== DASHBOARD REDIRECT ====================
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isSuperadmin()) {
        return redirect('/superadmin/dashboard');
    } elseif ($user->isAdmin()) {
        return redirect('/admin/dashboard');
    } else {
        return redirect('/user/dashboard');
    }
})->middleware(['auth', 'user.approved'])->name('dashboard');

// ==================== PROFILE ROUTES ====================
Route::middleware(['auth', 'user.approved'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================== USER APPROVAL ROUTES ====================
Route::middleware(['auth', 'role:superadmin,admin'])->prefix('user-approval')->name('user-approval.')->group(function () {
    Route::get('/', [UserApprovalController::class, 'index'])->name('index');
    Route::post('/{user}/approve', [UserApprovalController::class, 'approve'])->name('approve');
    Route::post('/{user}/reject', [UserApprovalController::class, 'reject'])->name('reject');
});

// ==================== SUPERADMIN ROUTES (KETUA) ====================
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard & Ringkasan
    Route::get('/dashboard', [SuperadminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/ringkasan', [SuperadminDashboardController::class, 'ringkasan'])->name('ringkasan');
    // Di dalam route group superadmin
Route::get('budget/download-template', [SuperadminBudgetController::class, 'downloadTemplate'])->name('superadmin.budget.download-template');
Route::post('budget/import', [SuperadminBudgetController::class, 'import'])->name('superadmin.budget.import');
    
    // Input Data Anggaran
    Route::get('/budget-input', [BudgetInputController::class, 'index'])->name('budget.input');
    Route::post('/budget-input', [BudgetInputController::class, 'store'])->name('budget.input.store');
    Route::post('/budget-input/copy', [BudgetInputController::class, 'copyYear'])->name('budget.input.copy');
    Route::post('/budget-input/add-year', [BudgetInputController::class, 'addYear'])->name('budget.input.addYear');
    Route::get('/budget-input/template', [BudgetInputController::class, 'downloadTemplate'])->name('budget.input.template');
    Route::post('/budget-input/import', [BudgetInputController::class, 'importExcel'])->name('budget.input.import');
    
    // Validasi Pengajuan
    Route::get('/pengajuan', [ApprovalController::class, 'index'])->name('pengajuan');
    Route::post('/pengajuan/{transaction}/approve', [ApprovalController::class, 'approve'])->name('approve');
    Route::post('/pengajuan/{transaction}/reject', [ApprovalController::class, 'reject'])->name('reject');
    
    // Arsip Keuangan
    Route::get('/arsip', [ArsipController::class, 'indexSuperadmin'])->name('arsip');
    Route::get('/arsip/pdf', [ArsipController::class, 'exportPDF'])->name('arsip.pdf');
    Route::get('/arsip/excel', [ArsipController::class, 'exportExcel'])->name('arsip.excel');
    Route::get('/arsip/cetak', [ArsipController::class, 'print'])->name('arsip.cetak');
    
    // Laporan Anggaran
    Route::get('/budget-report', [SuperadminBudgetController::class, 'index'])->name('budget.report');
    Route::get('/budget-report/pdf', [SuperadminBudgetController::class, 'exportPDF'])->name('budget.pdf');
});

// ==================== ADMIN ROUTES (BENDAHARA) ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Transaksi
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
    
    // Kategori
    Route::resource('categories', CategoryController::class);
    
    // Laporan Keuangan
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [ReportController::class, 'exportPDF'])->name('laporan.pdf');
    Route::get('/laporan/excel', [ReportController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/print', [ReportController::class, 'print'])->name('laporan.print');
    
    // Laporan Anggaran
    Route::get('/budget-report', [BudgetReportController::class, 'index'])->name('budget.report');
    Route::get('/budget-report/pdf', [BudgetReportController::class, 'exportPDF'])->name('budget.pdf');
    
    // Arsip
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip');
    Route::get('/arsip/pdf', [ArsipController::class, 'exportPDF'])->name('arsip.pdf');
    Route::get('/arsip/print', [ArsipController::class, 'print'])->name('arsip.print');
});

// ==================== USER ROUTES (ANGGOTA) ====================
Route::middleware(['auth', 'role:user', 'user.approved'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/info-kas', [UserDashboardController::class, 'infoKas'])->name('info_kas');
    Route::get('/laporan', [ReportController::class, 'userLaporan'])->name('laporan');
    Route::get('/laporan/pdf', [ReportController::class, 'userLaporanPDF'])->name('laporan.pdf');
});
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Laporan Anggaran
    Route::get('/budget-report', [SuperadminBudgetController::class, 'index'])->name('budget.report');
    Route::get('/budget-report/pdf', [SuperadminBudgetController::class, 'exportPDF'])->name('budget.pdf');
    Route::post('/budget-report/import', [SuperadminBudgetController::class, 'import'])->name('budget.import');
    Route::post('/budget-report/add-year', [SuperadminBudgetController::class, 'addYear'])->name('budget.add-year');
    Route::get('/budget-report/template', [SuperadminBudgetController::class, 'downloadTemplate'])->name('budget.download-template');
    
    // ... route lainnya
});
Route::get('/budget-report/year/{tahun}', [SuperadminBudgetController::class, 'yearReport'])->name('superadmin.budget.year.report');
Route::get('/budget-report/year/pdf/{tahun}', [SuperadminBudgetController::class, 'yearReportPDF'])->name('superadmin.budget.year.pdf');


// ==================== AUTH ROUTES ====================

// Laporan Anggaran dengan pilihan tahun
Route::get('/superadmin/budget-report', [App\Http\Controllers\SuperadminBudgetController::class, 'index'])
    ->middleware(['auth', 'role:superadmin'])
    ->name('superadmin.budget.report');

require __DIR__.'/auth.php';
// Laporan Realisasi Anggaran Tahun Lalu
Route::get('/superadmin/budget-report/year/{tahun}', [App\Http\Controllers\SuperadminBudgetController::class, 'yearReport'])
    ->middleware(['auth', 'role:superadmin'])
    ->name('superadmin.budget.year.report');
    
Route::get('/superadmin/budget-report/year/pdf/{tahun}', [App\Http\Controllers\SuperadminBudgetController::class, 'yearReportPDF'])
    ->middleware(['auth', 'role:superadmin'])
    ->name('superadmin.budget.year.pdf');

