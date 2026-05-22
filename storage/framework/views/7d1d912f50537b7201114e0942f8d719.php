<?php $__env->startSection('title', 'Input Budget - Tahun ' . $tahun); ?>
<?php $__env->startSection('active_budget_items', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Bikin layout utama gak kesempitan */
    .content-wrapper {
        padding: 10px 15px !important;
    }
    
    /* Sticky header tabel biar pas di-scroll tetap kelihatan */
    .budget-table th { 
        background-color: #2E75B6; 
        color: white; 
        position: sticky; 
        top: 0; 
        z-index: 10;
        vertical-align: middle;
        font-size: 13px;
        letter-spacing: 0.5px;
    }
    
    .category-row { background-color: #D9E1F2; font-weight: bold; }
    .total-row { background-color: #E6E6E6; font-weight: bold; }
    
    /* Background input dibikin soft sesuai template lu */
    .budget-input { background-color: #fff3cd !important; font-weight: 500; }
    .realized-input { background-color: #d1ecf1 !important; font-weight: 500; }
    
    /* Maksimalkan tinggi container tabel */
    .table-container { 
        max-height: 72vh; 
        overflow-y: auto; 
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }

    /* Hilangkan kesan tebal/kaku pada input di dalam tabel */
    .table input.form-control-sm {
        border-radius: 4px;
        border: 1px solid #ced4da;
        padding: 4px 8px;
        font-size: 13px;
    }
    .table input.form-control-sm:focus {
        border-color: #764ba2;
        box-shadow: 0 0 0 0.2rem rgba(118, 75, 162, 0.15);
    }
    
    /* Gradient Navigasi Tahun */
    .year-nav { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        padding: 12px 18px; 
        border-radius: 6px; 
        margin-bottom: 15px; 
    }
    .btn-copy { background-color: #28a745; color: white; border: none; }
    .btn-copy:hover { color: white; background-color: #218838; }
    .current-year-badge { 
        background-color: #ffc107; 
        color: #000; 
        padding: 3px 8px; 
        border-radius: 4px; 
        font-size: 11px; 
        font-weight: bold; 
    }
</style>

<div class="container-fluid px-1">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0 text-dark fw-bold d-flex align-items-center gap-2">
            📊 Input Anggaran & Realisasi
            <?php if($tahun == date('Y')): ?>
                <span class="current-year-badge">TAHUN BERJALAN</span>
            <?php endif; ?>
        </h2>
        <div>
            <a href="<?php echo e(route('budget-items.delete-year', $tahun)); ?>" 
               class="btn btn-danger btn-sm px-3 py-1.5"
               onclick="return confirm('Hapus semua data tahun <?php echo e($tahun); ?>?')">
                🗑️ Hapus Data <?php echo e($tahun); ?>

            </a>
        </div>
    </div>

    <div class="year-nav shadow-sm text-white">
        <div class="row align-items-center g-2">
            <div class="col-md-7">
                <div class="d-flex flex-wrap gap-1">
                    <?php for($y = 2020; $y <= $currentYear; $y++): ?>
                        <a href="<?php echo e(route('budget-items.index', ['tahun' => $y])); ?>" 
                           class="btn btn-sm <?php echo e($y == $tahun ? 'btn-light fw-bold text-primary' : 'btn-outline-light'); ?> px-3">
                            <?php echo e($y); ?>

                        </a>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="col-md-5 text-md-end d-flex justify-content-md-end align-items-center gap-2 flex-wrap">
                <?php if($tahun > 2020): ?>
                <form action="<?php echo e(route('budget-items.copy')); ?>" method="POST" class="d-inline mb-0">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="from_year" value="<?php echo e($tahun - 1); ?>">
                    <input type="hidden" name="to_year" value="<?php echo e($tahun); ?>">
                    <button type="submit" class="btn btn-sm btn-copy px-3 py-1.5 fw-semibold shadow-sm" 
                            onclick="return confirm('Salin data dari tahun <?php echo e($tahun - 1); ?> ke tahun <?php echo e($tahun); ?>?')">
                        📋 Salin dari <?php echo e($tahun - 1); ?>

                    </button>
                </form>
                <?php endif; ?>
                <div class="badge bg-white bg-opacity-20 px-3 py-2 border border-white border-opacity-10 fs-7">
                    Tahun Maksimal: <strong><?php echo e($currentYear); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success py-2 px-3 mb-3" role="alert"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger py-2 px-3 mb-3" role="alert"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('budget-items.store')); ?>" id="budgetForm" class="bg-white p-2 rounded shadow-sm border">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="tahun" value="<?php echo e($tahun); ?>">
        
        <div class="table-container mb-2">
            <div class="table-responsive">
                <table class="table table-bordered budget-table align-middle mb-0" style="min-width: 1050px;">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 10%">KODE</th>
                            <th style="width: 45%; text-align: left;">URAIAN</th>
                            <th style="width: 15%">DIANGGARKAN (Rp)</th>
                            <th style="width: 15%">REALISASI (Rp)</th>
                            <th style="width: 15%">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $currentGroup = ''; ?>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $item = $budgetItems[$cat->id] ?? null;
                                if($currentGroup != $cat->type) {
                                    $currentGroup = $cat->type;
                                    echo "<tr class='category-row'><td colspan='5' class='py-2 px-3 text-dark text-uppercase tracking-wider fs-7'><strong>$currentGroup</strong></td></tr>";
                                }
                            ?>
                            <tr class="table-secondary">
                                <td class="px-3 text-center fw-bold text-secondary"><?php echo e($cat->code); ?></td>
                                <td colspan="4" class="px-3 text-dark fw-bold"><?php echo e($cat->name); ?></td>
                            </tr>
                            <tr>
                                <td class="p-1">
                                    <input type="text" 
                                           name="items[<?php echo e($cat->id); ?>][code]" 
                                           value="<?php echo e($item->code ?? $cat->code . '.01'); ?>"
                                           class="form-control form-control-sm text-center"
                                           required>
                                </td>
                                <td class="p-1">
                                    <input type="text" 
                                           name="items[<?php echo e($cat->id); ?>][name]" 
                                           value="<?php echo e($item->name ?? 'Item ' . $cat->name); ?>"
                                           class="form-control form-control-sm"
                                           required>
                                </td>
                                <td class="p-1">
                                    <input type="number" 
                                           name="items[<?php echo e($cat->id); ?>][budgeted]" 
                                           value="<?php echo e($item->budgeted ?? 0); ?>"
                                           class="form-control form-control-sm budget-input text-end"
                                           step="1000"
                                           min="0"
                                           onchange="updateTotal()">
                                </td>
                                <td class="p-1">
                                    <input type="number" 
                                           name="items[<?php echo e($cat->id); ?>][realized]" 
                                           value="<?php echo e($item->realized ?? 0); ?>"
                                           class="form-control form-control-sm realized-input text-end"
                                           step="1000"
                                           min="0"
                                           onchange="updateTotal()">
                                </td>
                                <td class="p-1">
                                    <input type="text" 
                                           name="items[<?php echo e($cat->id); ?>][description]" 
                                           value="<?php echo e($item->description ?? ''); ?>"
                                           class="form-control form-control-sm"
                                           placeholder="Opsional">
                                </td>
                            </tr>
                            <input type="hidden" name="items[<?php echo e($cat->id); ?>][budget_category_id]" value="<?php echo e($cat->id); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="2" class="text-end pe-3 fs-6"><strong>GRAND TOTAL</strong></td>
                            <td id="grandTotalBudgeted" class="text-end pe-3 text-primary fw-bold fs-6">0</td>
                            <td id="grandTotalRealized" class="text-end pe-3 text-info fw-bold fs-6">0</td>
                            <td></td>
                        </tr>
                        <tr class="total-row" style="background-color: #FFC000;">
                            <td colspan="2" class="text-end pe-3 fs-6"><strong>SURPLUS / (DEFISIT)</strong></td>
                            <td id="surplusDefisit" class="text-end pe-3 fs-6">0</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <div class="d-flex justify-content-center gap-2 py-2">
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm text-uppercase fs-7">
                💾 SIMPAN SEMUA DATA TAHUN <?php echo e($tahun); ?>

            </button>
            <button type="reset" class="btn btn-outline-secondary px-3 py-2 fs-7">
                🔄 RESET
            </button>
        </div>
    </form>
</div>

<script>
    function updateTotal() {
        let totalBudgeted = 0;
        let totalRealized = 0;
        
        document.querySelectorAll('input[name$="[budgeted]"]').forEach(el => {
            let val = parseFloat(el.value);
            if (!isNaN(val)) totalBudgeted += val;
        });
        
        document.querySelectorAll('input[name$="[realized]"]').forEach(el => {
            let val = parseFloat(el.value);
            if (!isNaN(val)) totalRealized += val;
        });
        
        document.getElementById('grandTotalBudgeted').innerHTML = totalBudgeted.toLocaleString('id-ID');
        document.getElementById('grandTotalRealized').innerHTML = totalRealized.toLocaleString('id-ID');
        
        let surplus = totalBudgeted - totalRealized;
        let surplusEl = document.getElementById('surplusDefisit');
        surplusEl.innerHTML = surplus.toLocaleString('id-ID');
        surplusEl.style.color = surplus < 0 ? '#b91c1c' : '#15803d';
    }
    
    document.addEventListener("DOMContentLoaded", function() {
        updateTotal();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\budget-items\index.blade.php ENDPATH**/ ?>