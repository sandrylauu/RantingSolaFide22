<?php $__env->startSection('title', 'Arsip Laporan Keuangan'); ?>
<?php $__env->startSection('active_arsip_laporan', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Arsip Laporan Keuangan</h1>
            <p class="text-gray-500 mt-1">Verifikasi unggahan admin, setujui arsip resmi, dan lihat riwayat file</p>
        </div>
        <form method="GET" action="<?php echo e(route('superadmin.arsip.laporan')); ?>" class="flex items-center gap-2">
            <label class="text-sm font-semibold text-gray-600">Tahun:</label>
            <select name="tahun" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500 bg-white">
                <option value="">Semua tahun</option>
                <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($year); ?>" <?php echo e((int) $tahun === (int) $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php if($tahun): ?>
                <a href="<?php echo e(route('superadmin.arsip.laporan')); ?>" class="text-sm text-red-600 hover:underline ml-2">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Flash Messages -->
    <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Verifikasi</p>
                    <h3 class="text-2xl font-bold text-yellow-600 mt-2"><?php echo e($pendingVerification->count()); ?></h3>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Persetujuan</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2"><?php echo e($pendingApproval->count()); ?></h3>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Arsip Disetujui</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2"><?php echo e($approvedArchives->count()); ?></h3>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-archive text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Ditolak</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-2"><?php echo e($rejectedArchives->count()); ?></h3>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Archive Lists -->
    <div class="space-y-6">
        <?php echo $__env->make('superadmin.partials.arsip-laporan-list', [
            'title' => 'Menunggu Verifikasi',
            'subtitle' => 'File baru diunggah admin — verifikasi untuk dapat dilihat admin.',
            'items' => $pendingVerification,
            'empty' => 'Tidak ada arsip menunggu verifikasi.',
            'actions' => 'verify',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('superadmin.partials.arsip-laporan-list', [
            'title' => 'Menunggu Persetujuan Akhir',
            'subtitle' => 'Sudah diverifikasi — setujui agar masuk arsip resmi.',
            'items' => $pendingApproval,
            'empty' => 'Tidak ada arsip menunggu persetujuan.',
            'actions' => 'approve',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->make('superadmin.partials.arsip-laporan-list', [
            'title' => 'Arsip Disetujui',
            'subtitle' => 'Arsip resmi yang dapat diakses semua pihak.',
            'items' => $approvedArchives,
            'empty' => 'Belum ada arsip disetujui.',
            'actions' => 'view',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php if($rejectedArchives->isNotEmpty()): ?>
            <?php echo $__env->make('superadmin.partials.arsip-laporan-list', [
                'title' => 'Arsip Ditolak',
                'subtitle' => 'Unggahan yang ditolak superadmin.',
                'items' => $rejectedArchives,
                'empty' => '',
                'actions' => 'view',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/superadmin/arsip-laporan.blade.php ENDPATH**/ ?>