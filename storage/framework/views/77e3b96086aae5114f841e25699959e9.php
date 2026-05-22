

<?php $__env->startSection('title', 'Approval User - Admin'); ?>
<?php $__env->startSection('active_user_approval', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Approval User Baru</h1>
            <p class="text-gray-500 mt-1">Setujui atau tolak pendaftaran user baru</p>
        </div>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Pending Users Tab -->
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-clock text-yellow-500 mr-2"></i>
                Menunggu Persetujuan
                <span class="ml-2 bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full text-xs"><?php echo e($pendingUsers->count()); ?></span>
            </h2>
            
            <?php $__empty_1 = true; $__currentLoopData = $pendingUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="border rounded-xl p-5 mb-4 hover:shadow-lg transition">
                <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                    <div class="flex-1">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-bold text-lg text-gray-800"><?php echo e($user->name); ?></p>
                                <p class="text-gray-500 text-sm"><?php echo e($user->email); ?></p>
                                <p class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    Mendaftar: <?php echo e($user->created_at->diffForHumans()); ?>

                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <form method="POST" action="<?php echo e(route('user-approval.approve', $user)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
                                <i class="fas fa-check-circle"></i>
                                <span>Setujui</span>
                            </button>
                        </form>
                        <button onclick="showRejectModal(<?php echo e($user->id); ?>, '<?php echo e($user->name); ?>')" 
                                class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition flex items-center space-x-2">
                            <i class="fas fa-times-circle"></i>
                            <span>Tolak</span>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-8 bg-gray-50 rounded-xl">
                <i class="fas fa-check-circle text-5xl text-green-500 mb-3"></i>
                <p class="text-gray-500">Tidak ada user yang menunggu persetujuan</p>
            </div>
            <?php endif; ?>
        </div>

       <!-- Approved Users -->
<div class="mb-8">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-check-circle text-green-500 mr-2"></i>
        User Disetujui
    </h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Disetujui</th>
                    <th class="p-3 text-left">Oleh</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $approvedUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b">
                    <td class="p-3"><?php echo e($user->name); ?></td>
                    <td class="p-3"><?php echo e($user->email); ?></td>
                    <td class="p-3">
                        <?php if($user->approved_at): ?>
                            <?php echo e(\Carbon\Carbon::parse($user->approved_at)->format('d/m/Y')); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="p-3"><?php echo e($user->approver->name ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="text-center p-6 text-gray-500">Belum ada user disetujui</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Reject -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4">Tolak Pendaftaran</h3>
        <p class="text-gray-600 mb-4">Berikan alasan penolakan untuk user <span id="rejectUserName" class="font-semibold"></span></p>
        <form id="rejectForm" method="POST">
            <?php echo csrf_field(); ?>
            <textarea name="reason" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Alasan penolakan..." required></textarea>
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Tolak</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showRejectModal(userId, userName) {
        document.getElementById('rejectUserName').textContent = userName;
        document.getElementById('rejectForm').action = '/user-approval/' + userId + '/reject';
        document.getElementById('rejectModal').classList.remove('hidden');
        document.getElementById('rejectModal').classList.add('flex');
    }
    
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        document.getElementById('rejectModal').classList.remove('flex');
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\user-approval\index.blade.php ENDPATH**/ ?>