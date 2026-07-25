<?php $__env->startSection('title', 'Risk Scores — Global Supply Chain'); ?>
<?php $__env->startSection('page_title', 'Risk Scores'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-semibold text-white">Country Risk Scores</h2>
        <p class="text-sm text-slate-400 mt-0.5">Latest calculated risk score per country.</p>
    </div>
</div>


<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
           placeholder="Search country…"
           class="rounded-lg bg-slate-800 border border-slate-700 px-4 py-2 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 min-w-[200px]">
    <select name="risk_level"
            class="rounded-lg bg-slate-800 border border-slate-700 px-4 py-2 text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
        <option value="">All Levels</option>
        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($level); ?>" <?php echo e(request('risk_level') === $level ? 'selected' : ''); ?>>
                <?php echo e($level); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="submit"
            class="rounded-lg bg-slate-700 hover:bg-slate-600 px-4 py-2 text-sm font-medium text-white transition-colors">
        Filter
    </button>
    <?php if(request()->hasAny(['search', 'risk_level'])): ?>
        <a href="<?php echo e(route('admin.risk_scores.index')); ?>"
           class="rounded-lg bg-slate-700 hover:bg-slate-600 px-4 py-2 text-sm font-medium text-slate-300 transition-colors">
            Clear
        </a>
    <?php endif; ?>
</form>


<div class="rounded-xl bg-slate-800 border border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700 bg-slate-800/80">
                    <th class="px-5 py-3 text-left font-medium">Country</th>
                    <th class="px-5 py-3 text-right font-medium">Total</th>
                    <th class="px-5 py-3 text-right font-medium">Currency</th>
                    <th class="px-5 py-3 text-right font-medium">Weather</th>
                    <th class="px-5 py-3 text-right font-medium">Disaster</th>
                    <th class="px-5 py-3 text-right font-medium">Economy</th>
                    <th class="px-5 py-3 text-center font-medium">Level</th>
                    <th class="px-5 py-3 text-left font-medium">Calculated</th>
                    <th class="px-2 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                <?php $__empty_1 = true; $__currentLoopData = $scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-700/30 transition-colors">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <?php if($score->country?->flag_url): ?>
                                    <img src="<?php echo e($score->country->flag_url); ?>" alt=""
                                         class="w-5 h-3.5 object-cover rounded-sm shrink-0">
                                <?php endif; ?>
                                <a href="<?php echo e(route('admin.risk_scores.show', $score->country)); ?>"
                                   class="font-medium text-slate-200 hover:text-sky-400 transition-colors">
                                    <?php echo e($score->country?->name ?? '—'); ?>

                                </a>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-right font-mono font-bold text-white">
                            <?php echo e(number_format($score->total_score, 1)); ?>

                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            <?php echo e(number_format($score->currency_score ?? 0, 0)); ?>

                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            <?php echo e(number_format($score->weather_score ?? 0, 0)); ?>

                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            <?php echo e(number_format($score->disaster_score ?? 0, 0)); ?>

                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            <?php echo e(number_format($score->economy_score ?? 0, 0)); ?>

                        </td>
                        <td class="px-5 py-3 text-center">
                            <?php echo $__env->make('partials.risk-badge', ['level' => $score->risk_level], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </td>
                        <td class="px-5 py-3 text-slate-500 text-xs">
                            <?php echo e($score->calculated_at?->format('Y-m-d H:i') ?? '—'); ?>

                        </td>
                        <td class="px-2 py-3">
                            <a href="<?php echo e(route('admin.risk_scores.show', $score->country)); ?>"
                               class="text-slate-500 hover:text-sky-400 transition-colors text-xs px-2">
                                Detail →
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center text-slate-500 text-sm">
                            No risk scores yet.
                            Run <code class="text-slate-400">php artisan countries:sync --risk</code> to calculate.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($scores->hasPages()): ?>
        <div class="px-5 py-4 border-t border-slate-700">
            <?php echo e($scores->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/admin/risk_scores/index.blade.php ENDPATH**/ ?>