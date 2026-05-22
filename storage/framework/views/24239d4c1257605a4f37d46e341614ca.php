<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-800"><?php echo e($title); ?></h2>
        <p class="text-sm text-gray-500 mt-1"><?php echo e($subtitle); ?></p>
    </div>
    <div class="divide-y divide-gray-100">
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $arc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:bg-gray-50">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-semibold text-gray-800 truncate"><?php echo e($arc->original_name); ?></span>
                        <?php if($arc->year): ?>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full"><?php echo e($arc->year); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if($arc->description): ?>
                        <p class="text-sm text-gray-500 mt-1"><?php echo e($arc->description); ?></p>
                    <?php endif; ?>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-sm text-gray-500">
                        <span><i class="far fa-user mr-1"></i><?php echo e($arc->user->name ?? '-'); ?></span>
                        <span><i class="far fa-clock mr-1"></i><?php echo e($arc->created_at->format('d M Y H:i')); ?></span>
                        <?php if($arc->verified_at): ?>
                            <span class="text-blue-600"><i class="fas fa-check-circle mr-1"></i>Diverifikasi <?php echo e($arc->verified_at->format('d M Y')); ?></span>
                        <?php endif; ?>
                        <?php if($arc->approved_at): ?>
                            <span class="text-green-600"><i class="fas fa-check-double mr-1"></i>Disetujui <?php echo e($arc->approved_at->format('d M Y')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 flex-wrap">
                    <a href="<?php echo e(route('superadmin.arsip.laporan.download', $arc)); ?>"
                       class="px-3 py-2 text-sm font-semibold border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition">
                        <i class="fas fa-download mr-1"></i> Unduh
                    </a>
                    <?php if($actions === 'verify'): ?>
                        <form method="POST" action="<?php echo e(route('superadmin.arsip.laporan.verify', $arc)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-md">
                                Verifikasi
                            </button>
                        </form>
                        <form method="POST" action="<?php echo e(route('superadmin.arsip.laporan.reject', $arc)); ?>" onsubmit="return confirm('Tolak arsip ini?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-50 transition">
                                Tolak
                            </button>
                        </form>
                    <?php elseif($actions === 'approve'): ?>
                        <form method="POST" action="<?php echo e(route('superadmin.arsip.laporan.approve', $arc)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition shadow-md">
                                Setujui
                            </button>
                        </form>
                        <form method="POST" action="<?php echo e(route('superadmin.arsip.laporan.reject', $arc)); ?>" onsubmit="return confirm('Tolak arsip ini?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-50 transition">
                                Tolak
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if($empty): ?>
                <div class="px-6 py-10 text-center text-gray-500 text-sm">
                    <i class="fas fa-inbox text-2xl mb-2 block text-gray-300"></i>
                    <?php echo e($empty); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/superadmin/partials/arsip-laporan-list.blade.php ENDPATH**/ ?>