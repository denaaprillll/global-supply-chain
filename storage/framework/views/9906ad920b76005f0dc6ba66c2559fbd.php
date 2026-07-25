<?php $__env->startSection('title', 'User Management — Admin DaisyRisk'); ?>
<?php $__env->startSection('page-title', 'User Management'); ?>

<?php $__env->startSection('content'); ?>


<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-primary-light text-primary">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo e(\App\Models\User::count()); ?></div>
            <div class="stat-label">Total Users</div>
            <div class="stat-trend text-primary">Semua pengguna terdaftar</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon bg-success-light text-success">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo e(\App\Models\User::where('status', 'active')->count()); ?></div>
            <div class="stat-label">Active Users</div>
            <div class="stat-trend text-success">Pengguna aktif</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon bg-danger-light text-danger">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo e(\App\Models\User::where('status', 'inactive')->count()); ?></div>
            <div class="stat-label">Inactive Users</div>
            <div class="stat-trend text-danger">Pengguna tidak aktif</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon bg-warning-light text-warning">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo e(\App\Models\User::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count()); ?></div>
            <div class="stat-label">New This Month</div>
            <div class="stat-trend text-warning">Pengguna baru bulan ini</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title">🔍 Cari & Filter User</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Search</label>
                <input type="text" name="search" value="<?php echo e($search); ?>" 
                       placeholder="Nama, email, atau perusahaan..."
                       class="form-control">
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($roleOption->id); ?>" <?php echo e($role == $roleOption->id ? 'selected' : ''); ?>>
                            <?php echo e($roleOption->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" <?php echo e($status === 'active' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="inactive" <?php echo e($status === 'inactive' ? 'selected' : ''); ?>>Tidak Aktif</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Filter
                </button>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">👥 Daftar User (<?php echo e($users->total()); ?>)</h4>
        <p class="text-muted mb-0">Kelola data pengguna sistem</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('admin.users.export', request()->query())); ?>" 
           class="btn btn-success">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
            </svg>
            Export CSV
        </a>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Tambah User
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if($users->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-semibold">User</th>
                            <th class="fw-semibold">Role</th>
                            <th class="fw-semibold">Company</th>
                            <th class="fw-semibold">Status</th>
                            <th class="fw-semibold">Joined</th>
                            <th class="fw-semibold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if($user->profile_photo): ?>
                                        <img src="<?php echo e(asset('storage/' . $user->profile_photo)); ?>" 
                                             alt="Avatar" class="rounded-circle me-3" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="user-avatar me-3" style="width: 40px; height: 40px; font-size: 14px;">
                                            <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold text-dark"><?php echo e($user->name); ?></div>
                                        <small class="text-muted"><?php echo e($user->email); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary-light text-primary">
                                    <?php echo e($user->role->name ?? 'No Role'); ?>

                                </span>
                            </td>
                            <td>
                                <?php echo e($user->company_name ?: '-'); ?>

                            </td>
                            <td>
                                <?php if($user->status === 'active'): ?>
                                    <span class="badge bg-success-light text-success">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-light text-danger">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                                        </svg>
                                        Tidak Aktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><?php echo e($user->created_at->format('M d, Y')); ?></div>
                                <small class="text-muted"><?php echo e($user->created_at->diffForHumans()); ?></small>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    
                                    <a href="<?php echo e(route('admin.users.show', $user)); ?>" 
                                       class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    
                                    
                                    <a href="<?php echo e(route('admin.users.edit', $user)); ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Edit User">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    
                                    <?php if($user->id !== auth()->id()): ?>
                                    <form method="POST" action="<?php echo e(route('admin.users.toggle-status', $user)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" 
                                                class="btn btn-sm <?php echo e($user->status === 'active' ? 'btn-outline-secondary' : 'btn-outline-success'); ?>"
                                                title="<?php echo e($user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan'); ?> User"
                                                onclick="return confirm('Apakah Anda yakin ingin mengubah status user ini?')">
                                            <?php if($user->status === 'active'): ?>
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                                                </svg>
                                            <?php else: ?>
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            <?php endif; ?>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    
                                    
                                    <?php
                                        $isCurrentUser = $user->id === auth()->id();
                                        $isLastAdmin = ($user->role && $user->role->name === 'Administrator' && \App\Models\User::whereHas('role', function($q) { $q->where('role_name', 'Administrator'); })->count() <= 1);
                                    ?>
                                    <?php if(!$isCurrentUser && !$isLastAdmin): ?>
                                    <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger" title="Hapus User"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    <?php elseif($isCurrentUser): ?>
                                        <span class="btn btn-sm btn-outline-secondary disabled" title="Tidak dapat menghapus akun sendiri">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                                            </svg>
                                        </span>
                                    <?php elseif($isLastAdmin): ?>
                                        <span class="btn btn-sm btn-outline-secondary disabled" title="Administrator terakhir tidak dapat dihapus">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            
            <div class="text-center py-5">
                <div class="mb-4">
                    <svg width="64" height="64" class="text-muted mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h5 class="text-muted">Tidak ada user ditemukan</h5>
                <p class="text-muted mb-4">Coba ubah filter pencarian atau tambahkan user baru</p>
                <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah User Pertama
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>


<?php if($users->hasPages()): ?>
<div class="d-flex justify-content-center mt-4">
    <nav aria-label="User pagination">
        <?php echo e($users->appends(request()->query())->links()); ?>

    </nav>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<style>
/* ══════════════════════════════════════════════════════════════
   USER MANAGEMENT - ADDITIONAL STYLES
   ══════════════════════════════════════════════════════════════ */

.user-avatar {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-weight: 600;
}

.table th {
    border-bottom: 2px solid #E5E7EB;
    font-weight: 600;
    color: var(--dark-color);
    padding: 16px 12px;
}

.table td {
    padding: 16px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #F3F4F6;
}

.table-hover tbody tr:hover {
    background-color: #F8FAFC;
}

.badge {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-sm {
    padding: 6px 10px;
    font-size: 12px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Action buttons hover effects */
.btn-outline-info:hover {
    background-color: var(--info-color);
    border-color: var(--info-color);
}

.btn-outline-warning:hover {
    background-color: var(--warning-color);
    border-color: var(--warning-color);
}

.btn-outline-success:hover {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.btn-outline-secondary:hover {
    background-color: #6C757D;
    border-color: #6C757D;
}

.btn-outline-danger:hover {
    background-color: var(--danger-color);
    border-color: var(--danger-color);
}
/* Responsive table */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 12px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    
    .stat-card {
        padding: 16px;
    }
    
    .stat-number {
        font-size: 24px;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 8px !important;
    }
    
    .btn {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form on select change for better UX
    const statusSelect = document.querySelector('select[name="status"]');
    const roleSelect = document.querySelector('select[name="role"]');
    
    function autoSubmit() {
        // Optional: Auto-submit on select change
        // this.form.submit();
    }
    
    if (statusSelect) statusSelect.addEventListener('change', autoSubmit);
    if (roleSelect) roleSelect.addEventListener('change', autoSubmit);
    
    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('form[action*="destroy"] button');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Confirm status toggle actions  
    const toggleButtons = document.querySelectorAll('form[action*="toggle-status"] button');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const isActive = this.innerHTML.includes('18.364 18.364A9'); // Check if deactivate icon
            const action = isActive ? 'menonaktifkan' : 'mengaktifkan';
            if (!confirm(`Apakah Anda yakin ingin ${action} user ini?`)) {
                e.preventDefault();
                return false;
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/admin/users/index.blade.php ENDPATH**/ ?>