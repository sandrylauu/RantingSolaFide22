<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\BudgetInputController;
use App\Http\Controllers\BudgetItemController;
use App\Http\Controllers\BudgetReportController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SuperadminBudgetController;
use App\Http\Controllers\SuperadminDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserApprovalController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\BudgetVsActualController;
use App\Http\Controllers\AdminBudgetController;
use Illuminate\Support\Facades\Route;

// ==================== WELCOME PAGE ====================
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// ==================== DASHBOARD REDIRECT ====================
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isSuperadmin()) {
        return redirect('/superadmin/dashboard');
    }

    if ($user->isAdmin()) {
        return redirect('/admin/dashboard');
    }

    return redirect('/user/dashboard');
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
    Route::get('/dashboard', [SuperadminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/ringkasan', [SuperadminDashboardController::class, 'ringkasan'])->name('ringkasan');

    Route::get('/arsip-laporan', [ArsipController::class, 'laporanKeuanganSuperadmin'])->name('arsip.laporan');
    Route::post('/arsip-laporan/{archive}/verify', [ArsipController::class, 'verifyArchiveSuperadmin'])->name('arsip.laporan.verify');
    Route::post('/arsip-laporan/{archive}/approve', [ArsipController::class, 'approveArchiveSuperadmin'])->name('arsip.laporan.approve');
    Route::post('/arsip-laporan/{archive}/reject', [ArsipController::class, 'rejectArchiveSuperadmin'])->name('arsip.laporan.reject');
    Route::get('/arsip-laporan/{archive}/download', [ArsipController::class, 'downloadSuperadmin'])->name('arsip.laporan.download');

    Route::get('/budget-vs-actual', [BudgetVsActualController::class, 'index'])->name('budget-vs-actual');
    Route::get('/budget-vs-actual/export', [BudgetVsActualController::class, 'exportExcel'])->name('budget-vs-actual.export');

    Route::get('/pengajuan', [ApprovalController::class, 'index'])->name('pengajuan');
    Route::post('/pengajuan/{transaction}/approve', [ApprovalController::class, 'approve'])->name('approve');
    Route::post('/pengajuan/{transaction}/reject', [ApprovalController::class, 'reject'])->name('reject');

    Route::get('/arsip', [ArsipController::class, 'indexSuperadmin'])->name('arsip');
    Route::get('/arsip/pdf', [ArsipController::class, 'exportPDF'])->name('arsip.pdf');
    Route::get('/arsip/excel', [ArsipController::class, 'exportExcel'])->name('arsip.excel');
    Route::get('/arsip/cetak', [ArsipController::class, 'print'])->name('arsip.cetak');
});

// ==================== ADMIN ROUTES (BENDAHARA) ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('transactions', TransactionController::class)->except(['show']);
    Route::get('/transactions/batch/import', [TransactionController::class, 'batchForm'])->name('transactions.batch');
    Route::post('/transactions/batch/import', [TransactionController::class, 'batchImport'])->name('transactions.batch.store');
    Route::get('/transactions/batch/template', [TransactionController::class, 'batchTemplate'])->name('transactions.batch.template');
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');

    Route::post('/categories/sync', [CategoryController::class, 'syncFromBudget'])->name('categories.sync');
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);

    Route::get('/budget/input', [AdminBudgetController::class, 'index'])->name('budget.input');
    Route::post('/budget/input', [AdminBudgetController::class, 'update'])->name('budget.input.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [ReportController::class, 'exportPDF'])->name('laporan.pdf');
    Route::get('/laporan/excel', [ReportController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/print', [ReportController::class, 'print'])->name('laporan.print');

    Route::get('/budget-report', [BudgetReportController::class, 'index'])->name('budget.report');
    Route::get('/budget-report/pdf', [BudgetReportController::class, 'exportPDF'])->name('budget.pdf');

    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip');
    Route::redirect('/arsip/create', '/admin/transactions/batch/import')->name('arsip.create');
    Route::redirect('/arsip/template', '/admin/transactions/batch/template')->name('arsip.template');
    Route::get('/arsip/pdf', [ArsipController::class, 'exportPDF'])->name('arsip.pdf');
    Route::get('/arsip/print', [ArsipController::class, 'print'])->name('arsip.print');
    Route::post('/arsip', [TransactionController::class, 'batchImport'])->name('arsip.store');
    Route::get('/arsip/{archive}/download', [ArsipController::class, 'download'])->name('arsip.download');
});

// ==================== USER ROUTES (ANGGOTA) ====================
Route::middleware(['auth', 'role:user', 'user.approved'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/info-kas', [UserDashboardController::class, 'infoKas'])->name('info_kas');
    Route::get('/laporan', [ReportController::class, 'userLaporan'])->name('laporan');
    Route::get('/laporan/pdf', [ReportController::class, 'userLaporanPDF'])->name('laporan.pdf');
});

// ==================== BUDGET ITEMS ROUTES ====================
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/budget-items', [BudgetItemController::class, 'index'])->name('budget-items.index');
    Route::post('/budget-items/store', [BudgetItemController::class, 'store'])->name('budget-items.store');
    Route::post('/budget-items/copy', [BudgetItemController::class, 'copyFromPreviousYear'])->name('budget-items.copy');
    Route::get('/budget-items/delete-year/{tahun}', [BudgetItemController::class, 'deleteYear'])->name('budget-items.delete-year');
});

// ==================== AUTH ROUTES ====================
require __DIR__.'/auth.php';
