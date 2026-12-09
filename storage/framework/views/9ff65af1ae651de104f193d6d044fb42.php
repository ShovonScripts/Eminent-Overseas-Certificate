<div class="card">
    <div class="toolbar">
        <div style="position: relative;">
            <input class="input" type="search" wire:model.live.debounce.300ms="search"
                   placeholder="Search instructor name or email..."
                   style="min-width: 300px; padding-left: 36px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== ''): ?>
            <button type="button" class="btn btn-ghost btn-sm" wire:click="clearSearch">Clear</button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="spacer"></div>
        <span class="badge badge-info"><?php echo e($instructors->total()); ?> instructor<?php echo e($instructors->total() === 1 ? '' : 's'); ?></span>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($instructors->isEmpty()): ?>
        <div class="empty">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 12px;">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>
            <strong>No instructors found</strong>
            <p class="text-muted" style="margin-bottom: 16px;">Add teaching instructors so their signatures appear on issued certificates.</p>
            <a class="btn btn-primary btn-sm" href="<?php echo e(route('admin.instructors.create')); ?>">Add First Instructor</a>
        </div>
    <?php else: ?>
        <div class="table-wrap" style="border: none; border-radius: 0;">
            <table class="table">
                <thead>
                <tr>
                    <th>Instructor</th>
                    <th>Professional Title</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="num">Signed Certificates</th>
                    <th class="actions">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $instructors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $instructor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'inst-'.e($instructor->id).''; ?>wire:key="inst-<?php echo e($instructor->id); ?>">
                        <td>
                            <strong style="color: #0F172A;"><?php echo e($instructor->name); ?></strong>
                        </td>
                        <td><?php echo e($instructor->title); ?></td>
                        <td class="text-muted"><?php echo e($instructor->email ?: '—'); ?></td>
                        <td>
                            <span class="badge <?php echo e($instructor->is_active ? 'badge-issued' : 'badge-draft'); ?>">
                                <?php echo e($instructor->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                        <td class="num">
                            <span class="badge badge-muted"><?php echo e($instructor->certificates_count); ?></span>
                        </td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="<?php echo e(route('admin.instructors.edit', $instructor)); ?>">Edit</a>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            <?php echo e($instructors->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/livewire/admin/instructor-table.blade.php ENDPATH**/ ?>