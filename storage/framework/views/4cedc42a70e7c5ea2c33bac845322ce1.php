<?php $__env->startSection('title', 'Input Data Anggaran'); ?>
<?php $__env->startSection('active_budget_input', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Input Data Anggaran</h1>
                    <p class="text-gray-500 mt-1">Kelola data anggaran pendapatan dan belanja per tahun</p>
                </div>
                <div class="flex items-center space-x-3 flex-wrap gap-2">
                    <!-- Pilih Tahun -->
                    <div class="flex items-center space-x-2">
                        <label class="text-gray-600 font-semibold">Tahun:</label>
                        <select id="tahunSelect" class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                            <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($year); ?>" <?php echo e($tahun == $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <!-- Tombol Download Template -->
                    <a href="<?php echo e(route('superadmin.budget.input.template', ['tahun' => $tahun])); ?>" 
                       class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition flex items-center space-x-2">
                        <i class="fas fa-download"></i>
                        <span>Template Excel</span>
                    </a>
                    
                    <!-- Tombol Import Excel -->
                    <button onclick="showImportModal()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center space-x-2">
                        <i class="fas fa-upload"></i>
                        <span>Import Excel</span>
                    </button>
                    
                    <!-- Tombol Tambah Tahun Baru -->
                    <button onclick="showAddYearModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Tahun Baru</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Session Messages -->
        <?php if(session('success')): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('import_errors')): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4 rounded">
                <strong>Peringatan Import:</strong>
                <ul class="mt-2 list-disc list-inside">
                    <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- FORM INPUT MANUAL -->
        <form method="POST" action="<?php echo e(route('superadmin.budget.input.store')); ?>" id="budgetForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="tahun" value="<?php echo e($tahun); ?>">
            
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl p-4 mb-6 text-white">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-calendar-alt text-2xl"></i>
                        <div>
                            <p class="text-sm opacity-90">Tahun Anggaran</p>
                            <p class="text-2xl font-bold"><?php echo e($tahun); ?></p>
                        </div>
                    </div>
                    <button type="submit" class="bg-white text-indigo-600 px-6 py-2 rounded-lg hover:bg-gray-100 transition font-semibold flex items-center space-x-2">
                        <i class="fas fa-save"></i> <span>Simpan Semua Data</span>
                    </button>
                </div>
            </div>
            
            <!-- PENDAPATAN SECTION -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-3 rounded-t-xl">
                    <h3 class="text-lg font-bold"><i class="fas fa-arrow-up mr-2"></i> I. PENDAPATAN</h3>
                </div>
                <div class="border-x border-b border-gray-200 rounded-b-xl overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left w-24">Kode</th>
                                <th class="p-3 text-left">Uraian</th>
                                <th class="p-3 text-right w-40">Dianggarkan (Rp)</th>
                                <th class="p-3 text-right w-40">Realisasi (Rp)</th>
                                <th class="p-3 text-left w-48">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $totalPendapatanBudgeted = 0; $totalPendapatanRealized = 0; ?>
                            <?php $__currentLoopData = $incomeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $catBudgeted = $cat->items->sum('budgeted');
                                    $catRealized = $cat->items->sum('realized');
                                    $totalPendapatanBudgeted += $catBudgeted;
                                    $totalPendapatanRealized += $catRealized;
                                ?>
                                <tr class="bg-green-50">
                                    <td class="p-3 font-semibold"><?php echo e($cat->code); ?></td>
                                    <td colspan="4" class="p-3 font-semibold">
                                        <?php echo e($cat->name); ?>

                                        <span class="text-xs font-normal text-gray-500">(Total: Rp <?php echo e(number_format($catBudgeted,0,',','.')); ?> / Rp <?php echo e(number_format($catRealized,0,',','.')); ?>)</span>
                                    </td>
                                </tr>
                                <?php $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="p-3 pl-8 text-gray-500"><?php echo e($item->code); ?></td>
                                    <td class="p-3"><?php echo e($item->name); ?></td>
                                    <td class="p-3 text-right">
                                        <input type="text" name="items[<?php echo e($item->code); ?>][budgeted]" 
                                               value="<?php echo e(number_format($item->budgeted,0,',','.')); ?>"
                                               class="w-40 text-right px-2 py-1 border rounded"
                                               onkeyup="formatNumber(this)">
                                        <input type="hidden" name="items[<?php echo e($item->code); ?>][category_code]" value="<?php echo e($cat->code); ?>">
                                        <input type="hidden" name="items[<?php echo e($item->code); ?>][name]" value="<?php echo e($item->name); ?>">
                                    </td>
                                    <td class="p-3 text-right">
                                        <input type="text" name="items[<?php echo e($item->code); ?>][realized]" 
                                               value="<?php echo e(number_format($item->realized,0,',','.')); ?>"
                                               class="w-40 text-right px-2 py-1 border rounded"
                                               onkeyup="formatNumber(this)">
                                    </td>
                                    <td class="p-3">
                                        <input type="text" name="items[<?php echo e($item->code); ?>][description]" 
                                               value="<?php echo e($item->description ?? ''); ?>"
                                               class="w-48 px-2 py-1 border rounded"
                                               placeholder="Keterangan">
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="bg-gray-200 font-bold">
                            <tr>
                                <td colspan="2" class="p-3">TOTAL PENDAPATAN</td>
                                <td class="p-3 text-right text-green-700">Rp <?php echo e(number_format($totalPendapatanBudgeted,0,',','.')); ?></td>
                                <td class="p-3 text-right text-green-700">Rp <?php echo e(number_format($totalPendapatanRealized,0,',','.')); ?></td>
                                <td class="p-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- BELANJA SECTION -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-3 rounded-t-xl">
                    <h3 class="text-lg font-bold"><i class="fas fa-arrow-down mr-2"></i> II. BELANJA</h3>
                </div>
                <div class="border-x border-b border-gray-200 rounded-b-xl overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left w-24">Kode</th>
                                <th class="p-3 text-left">Uraian</th>
                                <th class="p-3 text-right w-40">Dianggarkan (Rp)</th>
                                <th class="p-3 text-right w-40">Realisasi (Rp)</th>
                                <th class="p-3 text-left w-48">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $totalBelanjaBudgeted = 0; $totalBelanjaRealized = 0; ?>
                            <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $catBudgeted = $cat->items->sum('budgeted');
                                    $catRealized = $cat->items->sum('realized');
                                    $totalBelanjaBudgeted += $catBudgeted;
                                    $totalBelanjaRealized += $catRealized;
                                ?>
                                <tr class="bg-red-50">
                                    <td class="p-3 font-semibold"><?php echo e($cat->code); ?></td>
                                    <td colspan="4" class="p-3 font-semibold">
                                        <?php echo e($cat->name); ?>

                                        <span class="text-xs font-normal text-gray-500">(Total: Rp <?php echo e(number_format($catBudgeted,0,',','.')); ?> / Rp <?php echo e(number_format($catRealized,0,',','.')); ?>)</span>
                                    </td>
                                </tr>
                                <?php $__currentLoopData = $cat->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="p-3 pl-8 text-gray-500"><?php echo e($item->code); ?></td>
                                    <td class="p-3"><?php echo e($item->name); ?></td>
                                    <td class="p-3 text-right">
                                        <input type="text" name="items[<?php echo e($item->code); ?>][budgeted]" 
                                               value="<?php echo e(number_format($item->budgeted,0,',','.')); ?>"
                                               class="w-40 text-right px-2 py-1 border rounded"
                                               onkeyup="formatNumber(this)">
                                        <input type="hidden" name="items[<?php echo e($item->code); ?>][category_code]" value="<?php echo e($cat->code); ?>">
                                        <input type="hidden" name="items[<?php echo e($item->code); ?>][name]" value="<?php echo e($item->name); ?>">
                                    </td>
                                    <td class="p-3 text-right">
                                        <input type="text" name="items[<?php echo e($item->code); ?>][realized]" 
                                               value="<?php echo e(number_format($item->realized,0,',','.')); ?>"
                                               class="w-40 text-right px-2 py-1 border rounded"
                                               onkeyup="formatNumber(this)">
                                    </td>
                                    <td class="p-3">
                                        <input type="text" name="items[<?php echo e($item->code); ?>][description]" 
                                               value="<?php echo e($item->description ?? ''); ?>"
                                               class="w-48 px-2 py-1 border rounded"
                                               placeholder="Keterangan">
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="bg-gray-200 font-bold">
                            <tr>
                                <td colspan="2" class="p-3">TOTAL BELANJA</td>
                                <td class="p-3 text-right text-red-700">Rp <?php echo e(number_format($totalBelanjaBudgeted,0,',','.')); ?></td>
                                <td class="p-3 text-right text-red-700">Rp <?php echo e(number_format($totalBelanjaRealized,0,',','.')); ?></td>
                                <td class="p-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Excel -->
<div id="importModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Import Data Excel</h3>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
        <p class="text-gray-600 mb-4">Upload file Excel untuk tahun <strong><?php echo e($tahun); ?></strong></p>
        <form method="POST" action="<?php echo e(route('superadmin.budget.input.import')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="tahun" value="<?php echo e($tahun); ?>">
            <div class="mb-4">
                <label class="block font-semibold mb-2">Pilih File Excel</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full px-4 py-2 border rounded-lg">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg">Import</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Tahun Baru -->
<div id="addYearModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Tambah Tahun Baru</h3>
            <button onclick="closeAddYearModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" action="<?php echo e(route('superadmin.budget.input.addYear')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label class="block font-semibold mb-2">Tahun</label>
                <input type="number" name="tahun" required min="2000" max="2100" class="w-full px-4 py-2 border rounded-lg" placeholder="Contoh: 2026">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeAddYearModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg">Tambah Tahun</button>
            </div>
        </form>
    </div>
</div>

<script>
    function formatNumber(input) {
        let value = input.value.replace(/\./g, '');
        if (!isNaN(value) && value !== '' && value !== '0') {
            input.value = parseInt(value).toLocaleString('id-ID');
        } else if (value === '0' || value === '') {
            input.value = '0';
        }
    }
    
    function showImportModal() {
        document.getElementById('importModal').classList.remove('hidden');
        document.getElementById('importModal').classList.add('flex');
    }
    function closeImportModal() {
        document.getElementById('importModal').classList.add('hidden');
        document.getElementById('importModal').classList.remove('flex');
    }
    
    function showAddYearModal() {
        document.getElementById('addYearModal').classList.remove('hidden');
        document.getElementById('addYearModal').classList.add('flex');
    }
    function closeAddYearModal() {
        document.getElementById('addYearModal').classList.add('hidden');
        document.getElementById('addYearModal').classList.remove('flex');
    }
    
    document.getElementById('tahunSelect').addEventListener('change', function() {
        window.location.href = '<?php echo e(route("superadmin.budget.input")); ?>?tahun=' + this.value;
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\superadmin\budget-input.blade.php ENDPATH**/ ?>