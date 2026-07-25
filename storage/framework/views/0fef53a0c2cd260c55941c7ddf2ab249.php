<?php $__env->startSection('title', 'Detail User'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Detail User</h1>
        <p class="text-sm text-slate-400 mt-1">Informasi lengkap pengguna sistem</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="<?php echo e(route('admin.users.edit', $user)); ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit User
        </a>
        <a href="<?php echo e(route('admin.users.index')); ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-6 text-center">
            <!-- Profile Photo -->
            <div class="flex justify-center mb-4">
                <?php if($user->profile_photo): ?>
                    <img src="<?php echo e(asset('storage/' . $user->profile_photo)); ?>" 
                         alt="Profile Photo" 
                         class="w-24 h-24 rounded-full object-cover border-4 border-slate-700">
                <?php else: ?>
                    <div class="w-24 h-24 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold border-4 border-slate-700">
                        <?php echo e(substr($user->name, 0, 1)); ?>

                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Basic Info -->
            <h2 class="text-xl font-bold text-white mb-2"><?php echo e($user->name); ?></h2>
            <p class="text-slate-400 mb-3"><?php echo e($user->email); ?></p>
            
            <!-- Status Badge -->
            <?php if($user->status === 'active'): ?>
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-900 text-green-300 rounded-full text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Aktif
                </span>
            <?php else: ?>
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-900 text-red-300 rounded-full text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                    Tidak Aktif
                </span>
            <?php endif; ?>
            
            <!-- Role Badge -->
            <div class="mb-4">
                <span class="px-3 py-1 bg-blue-900 text-blue-300 rounded-full text-sm font-medium">
                    <?php echo e($user->role->name ?? 'No Role'); ?>

                </span>
            </div>
            
            <!-- Quick Actions -->
            <div class="space-y-2">
                <form method="POST" action="<?php echo e(route('admin.users.toggle-status', $user)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <button type="submit" 
                            class="w-full px-4 py-2 <?php echo e($user->status === 'active' ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700'); ?> text-white text-sm font-medium rounded-lg transition-colors"
                            onclick="return confirm('Apakah Anda yakin ingin mengubah status user ini?')">
                        <?php echo e($user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan'); ?> User
                    </button>
                </form>
                
                <?php if($user->id !== auth()->id()): ?>
                <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" 
                            class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                        Hapus User
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Reset Password Card -->
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-6 mt-6">
            <h3 class="text-lg font-bold text-white mb-4">Reset Password</h3>
            <form method="POST" action="<?php echo e(route('admin.users.reset-password', $user)); ?>">
                <?php echo csrf_field(); ?>
                <div class="space-y-4">
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-slate-300 mb-2">
                            Password Baru
                        </label>
                        <input type="password" name="new_password" id="new_password" required
                               class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">
                            Konfirmasi Password
                        </label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
                               class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <button type="submit" 
                            class="w-full px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium rounded-lg transition-colors"
                            onclick="return confirm('Apakah Anda yakin ingin reset password user ini?')">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Details Tabs -->
    <div class="lg:col-span-2">
        <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-hidden">
            <!-- Tab Navigation -->
            <div class="border-b border-slate-800">
                <nav class="flex" x-data="{ activeTab: 'details' }">
                    <button @click="activeTab = 'details'" 
                            :class="activeTab === 'details' ? 'border-blue-500 text-blue-400' : 'border-transparent text-slate-400 hover:text-slate-300'"
                            class="px-6 py-3 border-b-2 font-medium text-sm transition-colors">
                        Detail Lengkap
                    </button>
                    <button @click="activeTab = 'activity'" 
                            :class="activeTab === 'activity' ? 'border-blue-500 text-blue-400' : 'border-transparent text-slate-400 hover:text-slate-300'"
                            class="px-6 py-3 border-b-2 font-medium text-sm transition-colors">
                        Aktivitas
                    </button>
                </nav>
            </div>
            
            <!-- Tab Content -->
            <div class="p-6" x-data="{ activeTab: 'details' }">
                <!-- Details Tab -->
                <div x-show="activeTab === 'details'" class="space-y-6">
                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Informasi Personal</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Nama Lengkap</label>
                                <p class="text-white"><?php echo e($user->name); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Email</label>
                                <p class="text-white"><?php echo e($user->email); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Nomor Telepon</label>
                                <p class="text-white"><?php echo e($user->phone ?? '-'); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Perusahaan</label>
                                <p class="text-white"><?php echo e($user->company_name ?? '-'); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Informasi Akun</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">User ID</label>
                                <p class="text-white">#<?php echo e($user->id); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Role</label>
                                <p class="text-white"><?php echo e($user->role->name ?? 'No Role'); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Status Akun</label>
                                <p class="text-white">
                                    <?php if($user->status === 'active'): ?>
                                        <span class="text-green-400">✓ Aktif</span>
                                    <?php else: ?>
                                        <span class="text-red-400">✗ Tidak Aktif</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Tanggal Bergabung</label>
                                <p class="text-white"><?php echo e($user->created_at->format('d M Y, H:i')); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Terakhir Update</label>
                                <p class="text-white"><?php echo e($user->updated_at->format('d M Y, H:i')); ?></p>
                            </div>
                            <div class="bg-slate-800 rounded-lg p-4">
                                <label class="block text-sm font-medium text-slate-400 mb-1">Login Terakhir</label>
                                <p class="text-white">
                                    <?php if($user->last_login_at): ?>
                                        <?php echo e($user->last_login_at->format('d M Y, H:i')); ?>

                                    <?php else: ?>
                                        <span class="text-slate-500">Belum pernah login</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Statistics -->
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">Statistik</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg p-4 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-blue-100 text-sm">Hari Sejak Gabung</p>
                                        <p class="text-2xl font-bold"><?php echo e($user->created_at->diffInDays(now())); ?></p>
                                    </div>
                                    <svg class="w-8 h-8 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-lg p-4 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-green-100 text-sm">Status</p>
                                        <p class="text-lg font-bold"><?php echo e($user->status === 'active' ? 'Aktif' : 'Tidak Aktif'); ?></p>
                                    </div>
                                    <svg class="w-8 h-8 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg p-4 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-purple-100 text-sm">Role Level</p>
                                        <p class="text-lg font-bold"><?php echo e($user->role->name ?? 'No Role'); ?></p>
                                    </div>
                                    <svg class="w-8 h-8 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Activity Tab -->
                <div x-show="activeTab === 'activity'" class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">Log Aktivitas</h3>
                    
                    <!-- Activity Timeline -->
                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-slate-800 rounded-lg">
                            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">Akun dibuat</p>
                                <p class="text-slate-400 text-sm">User bergabung dengan sistem</p>
                                <p class="text-slate-500 text-xs mt-1"><?php echo e($user->created_at->format('d M Y, H:i')); ?></p>
                            </div>
                        </div>
                        
                        <?php if($user->email_verified_at): ?>
                        <div class="flex items-start gap-4 p-4 bg-slate-800 rounded-lg">
                            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">Akun diverifikasi</p>
                                <p class="text-slate-400 text-sm">Email berhasil diverifikasi dan akun diaktifkan</p>
                                <p class="text-slate-500 text-xs mt-1"><?php echo e($user->email_verified_at->format('d M Y, H:i')); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($user->last_login_at): ?>
                        <div class="flex items-start gap-4 p-4 bg-slate-800 rounded-lg">
                            <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">Login terakhir</p>
                                <p class="text-slate-400 text-sm">User melakukan login ke sistem</p>
                                <p class="text-slate-500 text-xs mt-1"><?php echo e($user->last_login_at->format('d M Y, H:i')); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="flex items-start gap-4 p-4 bg-slate-800 rounded-lg">
                            <div class="w-10 h-10 bg-yellow-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">Profil diperbarui</p>
                                <p class="text-slate-400 text-sm">Data profil user terakhir diupdate</p>
                                <p class="text-slate-500 text-xs mt-1"><?php echo e($user->updated_at->format('d M Y, H:i')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/admin/users/show.blade.php ENDPATH**/ ?>