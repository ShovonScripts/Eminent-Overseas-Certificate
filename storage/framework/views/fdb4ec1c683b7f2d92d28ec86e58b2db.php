<div class="card">
    <div class="toolbar">
        <div class="flex items-center gap-2" style="flex-wrap: wrap;">
            <button type="button" wire:click="setResult('')"
                    class="btn <?php echo e($activeResult === '' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm">
                All Queries
            </button>
            <button type="button" wire:click="setResult('valid')"
                    class="btn <?php echo e($activeResult === 'valid' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm">
                Valid <span style="opacity: 0.8; font-weight: 500;">(<?php echo e($counts['valid']); ?>)</span>
            </button>
            <button type="button" wire:click="setResult('revoked')"
                    class="btn <?php echo e($activeResult === 'revoked' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm">
                Revoked <span style="opacity: 0.8; font-weight: 500;">(<?php echo e($counts['revoked']); ?>)</span>
            </button>
            <button type="button" wire:click="setResult('not_found')"
                    class="btn <?php echo e($activeResult === 'not_found' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm">
                Not Found <span style="opacity: 0.8; font-weight: 500;">(<?php echo e($counts['not_found']); ?>)</span>
            </button>
        </div>

        <div class="spacer"></div>

        <div class="flex items-center gap-2">
            <div style="position: relative;">
                <input class="input" type="search" wire:model.live.debounce.300ms="search"
                       placeholder="Code, cert no. or IP..."
                       style="min-width: 260px; padding-left: 36px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== '' || $activeResult !== ''): ?>
                <button type="button" class="btn btn-ghost btn-sm" wire:click="clearFilters">Clear</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div wire:loading.delay class="text-muted" style="padding: 8px 24px; font-size: var(--text-xs); border-bottom: 1px solid var(--color-border-subtle); background: #F8FAFC;">
        Loading logs...
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logs->isEmpty()): ?>
        <div class="empty">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px;">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
            </svg>
            <strong>No verification attempts recorded</strong>
            <p class="text-muted">Every scan of a QR code or manual lookup on the public verify portal will be permanently recorded here.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap" style="border: none; border-radius: 0;">
            <table class="table">
                <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Code / Query Tried</th>
                    <th>Matched Certificate</th>
                    <th>Verification Result</th>
                    <th>IP Address</th>
                </tr>
                </thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'vlog-'.e($log->id).''; ?>wire:key="vlog-<?php echo e($log->id); ?>">
                        <td class="text-muted" style="font-size: var(--text-xs); white-space: nowrap;">
                            <?php echo e($log->created_at?->format('Y-m-d H:i:s')); ?>

                            <div class="cell-sub"><?php echo e($log->created_at?->diffForHumans()); ?></div>
                        </td>
                        <td class="mono" style="font-weight: 600;"><?php echo e($log->code_tried); ?></td>
                        <td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->certificate): ?>
                                <a class="cell-title" href="<?php echo e(route('admin.certificates.show', $log->certificate)); ?>">
                                    <?php echo e($log->certificate->certificate_no); ?>

                                </a>
                                <div class="cell-sub"><?php echo e($log->certificate->student_name_en); ?></div>
                            <?php else: ?>
                                <span class="text-muted">Unrecognized code</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo e($log->result === 'valid' ? 'badge-issued' : ($log->result === 'revoked' ? 'badge-revoked' : 'badge-muted')); ?>">
                                <?php echo e(str_replace('_', ' ', $log->result)); ?>

                            </span>
                        </td>
                        <td class="mono" style="font-size: var(--text-xs); color: #64748B;"><?php echo e($log->ip_address ?: '—'); ?></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            <?php echo e($logs->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/livewire/admin/verification-log-table.blade.php ENDPATH**/ ?>