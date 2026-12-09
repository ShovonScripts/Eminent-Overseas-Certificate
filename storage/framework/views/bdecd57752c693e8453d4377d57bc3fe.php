<div>
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Admin Activity Log</h2>
                <p>Immutable audit trail of all staff and system administrator operations</p>
            </div>
            <div class="flex items-center gap-2" style="flex-wrap: wrap;">
                <select class="select" wire:model.live="action" aria-label="Filter by action" style="min-width: 160px;">
                    <option value="">All operations</option>
                    <option value="created">Created</option>
                    <option value="updated">Updated</option>
                    <option value="deleted">Deleted</option>
                    <option value="issued">Issued</option>
                    <option value="revoked">Revoked</option>
                    <option value="imported">Imported</option>
                    <option value="settings_changed">Settings Changed</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                </select>
                <span class="badge badge-muted"><?php echo e($logs->total()); ?> recorded events</span>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logs->isEmpty()): ?>
            <div class="empty">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px;">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                    <path d="M3 3v5h5"/>
                    <path d="M12 7v5l4 2"/>
                </svg>
                <strong>No administrative activity recorded yet</strong>
                <p class="text-muted">Staff actions such as creating, updating, issuing and revoking certificates will be tracked here.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap" style="border: none; border-radius: 0;">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Operation</th>
                        <th>Target Model</th>
                        <th class="actions">Details</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'alog-'.e($log->id).''; ?>wire:key="alog-<?php echo e($log->id); ?>">
                            <td class="text-muted" style="font-size: var(--text-xs); white-space: nowrap;">
                                <?php echo e($log->created_at->diffForHumans()); ?>

                                <div class="cell-sub"><?php echo e($log->created_at->format('Y-m-d H:i:s')); ?></div>
                            </td>
                            <td>
                                <strong style="color: #0F172A;"><?php echo e($log->user?->name ?? 'System'); ?></strong>
                                <div class="cell-sub"><?php echo e($log->user?->email ?? '—'); ?></div>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo e($log->actionColor()); ?>"><?php echo e($log->action); ?></span>
                            </td>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->model_type): ?>
                                    <div class="mono" style="font-weight: 600; color: #1E3A8A;"><?php echo e(class_basename($log->model_type)); ?></div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->model_id): ?>
                                        <div class="cell-sub mono">#<?php echo e($log->model_id); ?></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="actions">
                                <button type="button" class="btn btn-secondary btn-sm" wire:click="inspectLog(<?php echo e($log->id); ?>)">
                                    View Payload
                                </button>
                            </td>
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

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedLog): ?>
        <div class="modal-overlay open" wire:click.self="closeModal">
            <div class="modal">
                <div class="modal-head">
                    <h3>Activity Event Details</h3>
                    <button type="button" class="modal-close" wire:click="closeModal" aria-label="Close modal">&times;</button>
                </div>
                <div class="modal-body">
                    <dl class="detail-grid">
                        <dt>Action</dt>
                        <dd><span class="badge badge-<?php echo e($selectedLog->actionColor()); ?>"><?php echo e($selectedLog->action); ?></span></dd>
                        <dt>User</dt>
                        <dd><strong><?php echo e($selectedLog->user?->name ?? 'System'); ?></strong> <span class="text-muted">(<?php echo e($selectedLog->user?->email ?? '—'); ?>)</span></dd>
                        <dt>Timestamp</dt>
                        <dd><?php echo e($selectedLog->created_at?->format('Y-m-d H:i:s')); ?></dd>
                        <dt>IP Address</dt>
                        <dd class="mono"><?php echo e($selectedLog->ip_address ?? '—'); ?></dd>
                        <dt>User Agent</dt>
                        <dd class="text-muted" style="font-size: 11px; word-break: break-all;"><?php echo e($selectedLog->user_agent ?? '—'); ?></dd>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedLog->model_type): ?>
                            <dt>Target</dt>
                            <dd><strong><?php echo e($selectedLog->model_type); ?></strong> #<?php echo e($selectedLog->model_id ?? '—'); ?></dd>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedLog->old_values): ?>
                            <dt>Previous State</dt>
                            <dd><pre style="font-size: 11px; max-height: 180px; overflow: auto; border-radius: 8px;"><?php echo e(json_encode($selectedLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre></dd>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedLog->new_values): ?>
                            <dt>New State</dt>
                            <dd><pre style="font-size: 11px; max-height: 180px; overflow: auto; border-radius: 8px;"><?php echo e(json_encode($selectedLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre></dd>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dl>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/livewire/admin/activity-log-table.blade.php ENDPATH**/ ?>