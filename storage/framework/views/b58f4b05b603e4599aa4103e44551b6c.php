<?php $__env->startSection('title', 'System Settings'); ?>
<?php $__env->startSection('eyebrow', 'System Configuration'); ?>

<?php $__env->startSection('topbar_actions'); ?>
    <a class="btn btn-ghost" href="<?php echo e(route('admin.dashboard')); ?>">&larr; Back to dashboard</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <form method="post" action="<?php echo e(route('admin.settings.update')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('put'); ?>

        <div class="card">
            <div class="card-head">
                <div>
                    <h2>School Information</h2>
                    <p>These institutional details appear on certificates, verification pages, and correspondence.</p>
                </div>
            </div>

            <div class="card-body">
                <div class="form-grid">
                    <div class="field span-2">
                        <label for="school_name">Official School Name</label>
                        <input id="school_name" class="input" name="school_name" type="text" required
                               value="<?php echo e(old('school_name', $settings['school_name'] ?? config('school.name'))); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['school_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="field span-2">
                        <label for="school_address">Campus Address</label>
                        <textarea id="school_address" class="textarea" name="school_address" required rows="3"><?php echo e(old('school_address', $settings['school_address'] ?? config('school.address'))); ?></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['school_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="school_phone">Contact Phone</label>
                        <input id="school_phone" class="input" name="school_phone" type="text" required
                               value="<?php echo e(old('school_phone', $settings['school_phone'] ?? config('school.phone'))); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['school_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="school_email">Official Email</label>
                        <input id="school_email" class="input" name="school_email" type="email" required
                               value="<?php echo e(old('school_email', $settings['school_email'] ?? config('school.email'))); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['school_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="school_website">Website</label>
                        <input id="school_website" class="input" name="school_website" type="url"
                               value="<?php echo e(old('school_website', $settings['school_website'] ?? config('school.website'))); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['school_website'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="verify_base_url">Verification Base URL</label>
                        <input id="verify_base_url" class="input" name="verify_base_url" type="url"
                               placeholder="<?php echo e(config('school.verify_base_url')); ?>"
                               value="<?php echo e(old('verify_base_url', $settings['verify_base_url'] ?? '')); ?>">
                        <div class="help">Optional override for QR verification links.</div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['verify_base_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="field span-2">
                        <label for="number_prefix">Certificate Number Prefix</label>
                        <input id="number_prefix" class="input" name="number_prefix" type="text" maxlength="10"
                               placeholder="<?php echo e(config('school.number_prefix')); ?>"
                               value="<?php echo e(old('number_prefix', $settings['number_prefix'] ?? '')); ?>">
                        <div class="help">Max 10 characters, letters/numbers/hyphens only (e.g. EOC).</div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['number_prefix'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h2>Certificate Graphical Assets</h2>
                    <p>High-resolution images embedded directly in DomPDF certificate generation.</p>
                </div>
            </div>

            <div class="card-body">
                <div class="form-grid">
                    <?php
                        $assetFields = [
                            [
                                'key' => 'logo_path',
                                'reset' => 'reset_logo',
                                'label' => 'School Logo',
                                'default' => config('school.images.logo'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: 300x300px transparent PNG.',
                                'resetLabel' => 'Reset to default logo',
                            ],
                            [
                                'key' => 'background_path',
                                'reset' => 'reset_background',
                                'label' => 'A4 Certificate Border Background',
                                'default' => config('school.images.background'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: A4 2480x3508px portrait.',
                                'resetLabel' => 'Reset to default border background',
                            ],
                            [
                                'key' => 'divider_path',
                                'reset' => 'reset_divider',
                                'label' => 'Gold Header Divider',
                                'default' => config('school.images.divider'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: wide tapered gold line (e.g. 1400x20px).',
                                'resetLabel' => 'Reset to default divider',
                            ],
                            [
                                'key' => 'seal_path',
                                'reset' => 'reset_seal',
                                'label' => 'Official School Seal / Stamp',
                                'default' => config('school.images.seal'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: 300x300px transparent PNG.',
                                'resetLabel' => 'Reset to default seal',
                            ],
                        ];
                    ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $assetFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $customPath = $settings[$asset['key']] ?? null;
                            $previewPath = $customPath ?: $asset['default'];
                        ?>
                        <div class="field">
                            <label for="<?php echo e($asset['key']); ?>"><?php echo e($asset['label']); ?></label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previewPath): ?>
                                <div class="current-asset">
                                    <img src="<?php echo e(asset($previewPath)); ?>" alt="<?php echo e($asset['label']); ?> preview" style="max-height: 56px; max-width: 140px; object-fit: contain;">
                                    <span><?php echo e($customPath ? 'Custom asset active' : 'Default asset active'); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($customPath): ?>
                                <label class="check" style="margin-bottom: 6px;">
                                    <input type="checkbox" name="<?php echo e($asset['reset']); ?>" value="1">
                                    <span><?php echo e($asset['resetLabel']); ?></span>
                                </label>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <input id="<?php echo e($asset['key']); ?>" class="input" name="<?php echo e($asset['key']); ?>" type="file" accept="image/png,image/jpeg,image/gif">
                            <div class="help"><?php echo e($asset['help']); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = [$asset['key']];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-text"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="<?php echo e(route('admin.dashboard')); ?>">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span>Save Settings</span>
                </button>
            </div>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/admin/settings/edit.blade.php ENDPATH**/ ?>