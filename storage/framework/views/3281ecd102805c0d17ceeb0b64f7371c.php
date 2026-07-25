<?php $__env->startSection('title', 'Port Dataset — DaisyRisk Admin'); ?>
<?php $__env->startSection('page-title', 'Port Dataset'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
/* ══════════════════════════════════════════════════════════════
   PORT DATASET PAGE — MODERN DAISYRISK ADMIN STYLE
   ══════════════════════════════════════════════════════════════ */

/* ── Page Header ─────────────────────────────────────────── */
.pd-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 28px;
}
.pd-header-title {
    font-size: 24px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 4px 0;
    letter-spacing: -0.3px;
}
.pd-header-subtitle {
    font-size: 14px;
    color: #6B7280;
    margin: 0;
}
.pd-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* ── Buttons ──────────────────────────────────────────────── */
.btn-pd-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #3B82F6;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    line-height: 1;
}
.btn-pd-primary:hover {
    background: #2563EB;
    box-shadow: 0 4px 12px rgba(59,130,246,0.35);
    transform: translateY(-1px);
    color: #fff;
    text-decoration: none;
}
.btn-pd-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}
.btn-pd-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: #fff;
    color: #374151;
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    line-height: 1;
}
.btn-pd-secondary:hover {
    background: #F9FAFB;
    border-color: #D1D5DB;
    color: #111827;
    transform: translateY(-1px);
    text-decoration: none;
}

/* ── Stat Cards ───────────────────────────────────────────── */
.pd-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 24px;
}
@media (max-width: 991px) {
    .pd-stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 575px) {
    .pd-stats-grid { grid-template-columns: 1fr; }
}
.pd-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 22px 20px;
    border: 1px solid #F3F4F6;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.25s ease;
}
.pd-stat-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.09);
    transform: translateY(-2px);
}
.pd-stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.pd-stat-icon.blue  { background: #EFF6FF; color: #3B82F6; }
.pd-stat-icon.green { background: #ECFDF5; color: #10B981; }
.pd-stat-icon.gray  { background: #F3F4F6; color: #6B7280; }
.pd-stat-icon.red   { background: #FEF2F2; color: #EF4444; }
.pd-stat-body { flex: 1; }
.pd-stat-label {
    font-size: 12px;
    font-weight: 600;
    color: #9CA3AF;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 4px;
}
.pd-stat-value {
    font-size: 28px;
    font-weight: 800;
    color: #111827;
    line-height: 1.1;
    margin-bottom: 3px;
}
.pd-stat-sub { font-size: 12px; color: #9CA3AF; }

/* ── Filter Card ──────────────────────────────────────────── */
.pd-filter-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #F3F4F6;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    padding: 20px 22px;
    margin-bottom: 20px;
}
.pd-filter-row {
    display: flex;
    align-items: flex-end;
    gap: 14px;
    flex-wrap: wrap;
}
.pd-filter-group { display: flex; flex-direction: column; gap: 5px; }
.pd-filter-group.search-group { flex: 1; min-width: 200px; }
.pd-filter-group.select-group { min-width: 155px; }
.pd-filter-label {
    font-size: 12px;
    font-weight: 600;
    color: #6B7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.pd-filter-input, .pd-filter-select {
    height: 40px;
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    padding: 0 12px;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    color: #111827;
    background: #F9FAFB;
    transition: all 0.2s;
    outline: none;
}
.pd-filter-input { padding-left: 38px; }
.pd-filter-input:focus, .pd-filter-select:focus {
    border-color: #3B82F6;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
}
.pd-search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}
.pd-search-wrapper .bi-search {
    position: absolute;
    left: 12px;
    color: #9CA3AF;
    font-size: 15px;
    pointer-events: none;
    z-index: 1;
}
.pd-filter-select { padding: 0 12px; cursor: pointer; }
.pd-filter-actions {
    display: flex;
    gap: 8px;
    align-items: flex-end;
    margin-left: auto;
}
.btn-filter-reset {
    height: 40px;
    padding: 0 16px;
    background: #fff;
    color: #6B7280;
    border: 1.5px solid #E5E7EB;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-filter-reset:hover {
    background: #F9FAFB;
    border-color: #D1D5DB;
    color: #374151;
    text-decoration: none;
}
.btn-filter-apply {
    height: 40px;
    padding: 0 18px;
    background: #3B82F6;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-filter-apply:hover {
    background: #2563EB;
    box-shadow: 0 3px 10px rgba(59,130,246,0.3);
}

/* ── Table Card ───────────────────────────────────────────── */
.pd-table-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #F3F4F6;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    overflow: hidden;
    margin-bottom: 20px;
}
.pd-table-wrapper { overflow-x: auto; }
.pd-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    min-width: 900px;
}
.pd-table thead th {
    background: #F9FAFB;
    color: #6B7280;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    padding: 12px 16px;
    border-bottom: 1px solid #F3F4F6;
    white-space: nowrap;
}
.pd-table tbody tr {
    border-bottom: 1px solid #F9FAFB;
    transition: background 0.15s;
}
.pd-table tbody tr:last-child { border-bottom: none; }
.pd-table tbody tr:hover { background: #F0F7FF; }
.pd-table td {
    padding: 13px 16px;
    vertical-align: middle;
    color: #374151;
}
.pd-table td.td-no {
    color: #9CA3AF;
    font-weight: 600;
    font-size: 13px;
    width: 46px;
}
.pd-table td.td-port-name {
    font-weight: 600;
    color: #111827;
    min-width: 160px;
}
.td-country {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 110px;
}
.td-mono {
    font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
    font-size: 13px;
    color: #3B82F6;
    font-weight: 600;
    background: #EFF6FF;
    padding: 2px 7px;
    border-radius: 5px;
}
.td-coord {
    font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
    font-size: 12px;
    color: #6B7280;
}
.td-date { font-size: 13px; color: #6B7280; white-space: nowrap; }

/* ── Status Badges ────────────────────────────────────────── */
.pd-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}
.pd-badge::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}
.pd-badge-open      { background: #ECFDF5; color: #059669; }
.pd-badge-open::before { background: #10B981; }
.pd-badge-closed    { background: #F3F4F6; color: #6B7280; }
.pd-badge-closed::before { background: #9CA3AF; }
.pd-badge-congested { background: #FEF2F2; color: #DC2626; }
.pd-badge-congested::before { background: #EF4444; }
.pd-badge-limited   { background: #FFFBEB; color: #D97706; }
.pd-badge-limited::before { background: #F59E0B; }
.pd-badge-default   { background: #F3F4F6; color: #6B7280; }
.pd-badge-default::before { background: #9CA3AF; }

/* ── Action Buttons ───────────────────────────────────────── */
.pd-action-btns {
    display: flex;
    align-items: center;
    gap: 5px;
    justify-content: center;
}
.pd-action-btn {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    text-decoration: none;
    transition: all 0.18s;
}
.pd-action-btn-view   { background: #EFF6FF; color: #3B82F6; }
.pd-action-btn-view:hover   { background: #3B82F6; color: #fff; }
.pd-action-btn-edit   { background: #FFFBEB; color: #D97706; }
.pd-action-btn-edit:hover   { background: #F59E0B; color: #fff; }
.pd-action-btn-delete { background: #FEF2F2; color: #EF4444; }
.pd-action-btn-delete:hover { background: #EF4444; color: #fff; }

/* ── Empty State ──────────────────────────────────────────── */
.pd-empty-state {
    text-align: center;
    padding: 64px 32px;
}
.pd-empty-icon {
    width: 72px;
    height: 72px;
    background: #EFF6FF;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #3B82F6;
    margin-bottom: 20px;
}
.pd-empty-title {
    font-size: 17px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 8px;
}
.pd-empty-sub {
    font-size: 14px;
    color: #9CA3AF;
    margin-bottom: 24px;
}

/* ── Table Footer ─────────────────────────────────────────── */
.pd-table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-top: 1px solid #F3F4F6;
    gap: 12px;
    flex-wrap: wrap;
    background: #FAFAFA;
}
.pd-pagination-info { font-size: 13px; color: #6B7280; }
.pd-pagination-info strong { color: #374151; }
.pd-pagination .pagination { margin: 0; gap: 3px; }
.pd-pagination .page-link {
    border-radius: 8px !important;
    border: 1.5px solid #E5E7EB;
    color: #374151;
    font-size: 13px;
    font-weight: 600;
    padding: 5px 11px;
    min-width: 34px;
    text-align: center;
    font-family: 'Inter', sans-serif;
    transition: all 0.18s;
}
.pd-pagination .page-link:hover { background: #F3F4F6; border-color: #D1D5DB; color: #111827; }
.pd-pagination .page-item.active .page-link {
    background: #3B82F6;
    border-color: #3B82F6;
    color: #fff;
    box-shadow: 0 2px 8px rgba(59,130,246,0.3);
}
.pd-pagination .page-item.disabled .page-link { opacity: 0.4; cursor: not-allowed; }

/* ── Flash Alerts ─────────────────────────────────────────── */
.pd-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 20px;
    transition: opacity 0.4s ease, transform 0.4s ease;
}
.pd-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
.pd-alert-error   { background: #FEF2F2; color: #991B1B; border: 1px solid #FCA5A5; }
.pd-alert i { font-size: 17px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<?php if(session('success')): ?>
    <div class="pd-alert pd-alert-success" id="flash-success">
        <i class="bi bi-check-circle-fill"></i>
        <span><?php echo e(session('success')); ?></span>
    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="pd-alert pd-alert-error" id="flash-error">
        <i class="bi bi-x-circle-fill"></i>
        <span><?php echo e(session('error')); ?></span>
    </div>
<?php endif; ?>


<div class="pd-header">
    <div>
        <h1 class="pd-header-title">Port Dataset</h1>
        <p class="pd-header-subtitle">Kelola dataset pelabuhan global dan sinkronisasi data.</p>
    </div>
    <div class="pd-header-actions">
        <form method="POST" action="<?php echo e(route('admin.ports.sync')); ?>" id="syncForm">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-pd-primary" id="syncBtn">
                <i class="bi bi-arrow-repeat"></i>
                Sync API
            </button>
        </form>
    </div>
</div>


<div class="pd-stats-grid">

    <div class="pd-stat-card">
        <div class="pd-stat-icon blue">
            <i class="bi bi-anchor"></i>
        </div>
        <div class="pd-stat-body">
            <div class="pd-stat-label">Total Ports</div>
            <div class="pd-stat-value"><?php echo e(number_format($stats['total'])); ?></div>
            <div class="pd-stat-sub">Semua pelabuhan</div>
        </div>
    </div>

    <div class="pd-stat-card">
        <div class="pd-stat-icon green">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="pd-stat-body">
            <div class="pd-stat-label">Open Ports</div>
            <div class="pd-stat-value"><?php echo e(number_format($stats['open'])); ?></div>
            <div class="pd-stat-sub">Pelabuhan aktif</div>
        </div>
    </div>

    <div class="pd-stat-card">
        <div class="pd-stat-icon gray">
            <i class="bi bi-dash-circle-fill"></i>
        </div>
        <div class="pd-stat-body">
            <div class="pd-stat-label">Closed Ports</div>
            <div class="pd-stat-value"><?php echo e(number_format($stats['closed'])); ?></div>
            <div class="pd-stat-sub">Pelabuhan tutup</div>
        </div>
    </div>

    <div class="pd-stat-card">
        <div class="pd-stat-icon red">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="pd-stat-body">
            <div class="pd-stat-label">Congested Ports</div>
            <div class="pd-stat-value"><?php echo e(number_format($stats['congested'])); ?></div>
            <div class="pd-stat-sub">Pelabuhan padat</div>
        </div>
    </div>

</div>


<div class="pd-filter-card">
    <form method="GET" action="<?php echo e(route('admin.ports.index')); ?>" id="filterForm">
        <div class="pd-filter-row">

            <div class="pd-filter-group search-group">
                <label class="pd-filter-label" for="searchInput">Search</label>
                <div class="pd-search-wrapper">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        name="search"
                        id="searchInput"
                        class="pd-filter-input"
                        style="width:100%;"
                        placeholder="Cari nama pelabuhan, kode, kota…"
                        value="<?php echo e($search); ?>"
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="pd-filter-group select-group">
                <label class="pd-filter-label">Country</label>
                <select name="country_id" class="pd-filter-select" style="width:100%;">
                    <option value="">Pilih negara</option>
                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if((int) $countryId === $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="pd-filter-group select-group">
                <label class="pd-filter-label">Status</label>
                <select name="status" class="pd-filter-select" style="width:100%;">
                    <option value="">Pilih status</option>
                    <?php $__currentLoopData = ['Open','Limited','Congested','Closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php if($status === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="pd-filter-actions">
                <a href="<?php echo e(route('admin.ports.index')); ?>" class="btn-filter-reset">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
                <button type="submit" class="btn-filter-apply">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
            </div>

        </div>
    </form>
</div>


<div class="pd-table-card">
    <div class="pd-table-wrapper">
        <table class="pd-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Port Name</th>
                    <th>Country</th>
                    <th>City</th>
                    <th>UN/LOCODE</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th style="text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $ports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $port): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusKey = strtolower($port->status ?? 'default');
                        $badgeClass = match($statusKey) {
                            'open'      => 'pd-badge-open',
                            'closed'    => 'pd-badge-closed',
                            'congested' => 'pd-badge-congested',
                            'limited'   => 'pd-badge-limited',
                            default     => 'pd-badge-default',
                        };
                    ?>
                    <tr>
                        <td class="td-no"><?php echo e($ports->firstItem() + $loop->index); ?></td>
                        <td class="td-port-name"><?php echo e($port->port_name); ?></td>
                        <td>
                            <div class="td-country">
                                <span><?php echo e($port->country?->name ?? '—'); ?></span>
                            </div>
                        </td>
                        <td><?php echo e($port->city ?: '—'); ?></td>
                        <td>
                            <?php if($port->port_code): ?>
                                <span class="td-mono"><?php echo e($port->port_code); ?></span>
                            <?php else: ?>
                                <span style="color:#D1D5DB;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($port->latitude !== null): ?>
                                <span class="td-coord"><?php echo e(number_format($port->latitude, 4)); ?></span>
                            <?php else: ?>
                                <span style="color:#D1D5DB;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($port->longitude !== null): ?>
                                <span class="td-coord"><?php echo e(number_format($port->longitude, 4)); ?></span>
                            <?php else: ?>
                                <span style="color:#D1D5DB;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="pd-badge <?php echo e($badgeClass); ?>"><?php echo e($port->status ?? 'Unknown'); ?></span>
                        </td>
                        <td class="td-date">
                            <?php echo e($port->updated_at?->format('d M Y') ?? '—'); ?>

                        </td>
                        <td>
                            <div class="pd-action-btns">
                                <a href="<?php echo e(route('admin.ports.show', $port)); ?>"
                                   class="pd-action-btn pd-action-btn-view"
                                   title="View Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="<?php echo e(route('admin.ports.show', $port)); ?>"
                                   class="pd-action-btn pd-action-btn-edit"
                                   title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <button type="button"
                                        class="pd-action-btn pd-action-btn-delete"
                                        title="Delete"
                                        onclick="confirmDelete(<?php echo e($port->id); ?>, '<?php echo e(addslashes($port->port_name)); ?>')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" style="padding:0; border-bottom:none;">
                            <div class="pd-empty-state">
                                <div class="pd-empty-icon">
                                    <i class="bi bi-anchor"></i>
                                </div>
                                <div class="pd-empty-title">No Port Data Found</div>
                                <div class="pd-empty-sub">
                                    <?php if($search || $status || $countryId): ?>
                                        Tidak ada pelabuhan yang sesuai filter. Coba reset filter.
                                    <?php else: ?>
                                        Belum ada data pelabuhan. Klik Sync API untuk mengambil data.
                                    <?php endif; ?>
                                </div>
                                <?php if(!$search && !$status && !$countryId): ?>
                                    <form method="POST" action="<?php echo e(route('admin.ports.sync')); ?>" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn-pd-primary">
                                            <i class="bi bi-arrow-repeat"></i> Sync Data
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="<?php echo e(route('admin.ports.index')); ?>" class="btn-pd-secondary">
                                        <i class="bi bi-x-lg"></i> Reset Filter
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($ports->total() > 0): ?>
    <div class="pd-table-footer">
        <div class="pd-pagination-info">
            Showing
            <strong><?php echo e(number_format($ports->firstItem())); ?>–<?php echo e(number_format($ports->lastItem())); ?></strong>
            of
            <strong><?php echo e(number_format($ports->total())); ?></strong> ports
        </div>
        <?php if($ports->hasPages()): ?>
            <div class="pd-pagination">
                <?php echo e($ports->withQueryString()->links('pagination::bootstrap-5')); ?>

            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* Sync button loading state */
    const syncForm = document.getElementById('syncForm');
    const syncBtn  = document.getElementById('syncBtn');
    if (syncForm && syncBtn) {
        syncForm.addEventListener('submit', function () {
            syncBtn.disabled = true;
            syncBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" ' +
                'style="width:14px;height:14px;border-width:2px;"></span> Syncing...';
        });
    }

    /* Search on Enter */
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('filterForm').submit();
            }
        });
    }

    /* Auto-dismiss alerts after 5 seconds */
    ['flash-success', 'flash-error'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) {
            setTimeout(function () {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                setTimeout(function () { el.remove(); }, 430);
            }, 5000);
        }
    });

});

/* Delete confirmation */
function confirmDelete(portId, portName) {
    if (!confirm('Hapus pelabuhan "' + portName + '"?\n\nTindakan ini tidak dapat dibatalkan.')) return;
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/ports/' + portId;
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
        var csrf = document.createElement('input');
        csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = csrfMeta.content;
        form.appendChild(csrf);
    }
    var method = document.createElement('input');
    method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
    form.appendChild(method);
    document.body.appendChild(form);
    form.submit();
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/admin/ports/index.blade.php ENDPATH**/ ?>