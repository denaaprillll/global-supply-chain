<?php
    $colors = [
        'Low'      => 'bg-emerald-500/20 text-emerald-300 ring-emerald-500/40',
        'Medium'   => 'bg-amber-500/20   text-amber-300   ring-amber-500/40',
        'High'     => 'bg-orange-500/20  text-orange-300  ring-orange-500/40',
        'Critical' => 'bg-red-500/20     text-red-300     ring-red-500/40',
    ];
    $cls = $colors[$level ?? ''] ?? 'bg-slate-500/20 text-slate-300 ring-slate-500/40';
?>
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset <?php echo e($cls); ?>">
    <?php echo e($level ?? '—'); ?>

</span>
<?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/partials/risk-badge.blade.php ENDPATH**/ ?>