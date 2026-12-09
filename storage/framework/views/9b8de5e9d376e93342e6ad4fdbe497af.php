<?php $__env->startSection('title', 'Certificate Revoked — ' . $certificate->certificate_no); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .revoked-card {
            max-width: 720px;
            margin: 0 auto;
            border-top: 3px solid #DC2626;
        }
        .revoked-card .status-banner {
            background: linear-gradient(135deg, #7F1D1D 0%, #991B1B 65%, #B91C1C 100%);
            color: #FFFFFF;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .revoked-card .status-left { display: flex; align-items: center; gap: 14px; }
        .revoked-card .status-icon {
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.16); border: 1.5px solid rgba(255, 255, 255, 0.35);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .revoked-card .status-banner h1 { font-size: 20px; font-weight: 800; letter-spacing: -0.015em; margin: 0 0 3px; }
        .revoked-card .status-banner p { font-size: 13px; opacity: 0.9; margin: 0; }
        .revoked-card .status-pill {
            display: inline-flex; align-items: center; padding: 5px 12px; border-radius: 9999px;
            background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.28);
            font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; white-space: nowrap;
        }
        .revoked-card .card-body { padding: 28px 30px; }
        .revoked-card .cert-ref {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 14px 18px; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 10px; margin-bottom: 20px;
        }
        .revoked-card .cert-no-label { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #991B1B; margin-bottom: 2px; }
        .revoked-card .cert-no { font-family: var(--font-mono); font-size: 17px; font-weight: 800; color: #991B1B; }
        .revoked-card .reason-box {
            padding: 14px 18px; background: #F8FAFC; border: 1px solid #E2E8F0; border-left: 3px solid #DC2626;
            border-radius: 8px; margin-bottom: 18px;
        }
        .revoked-card .reason-box strong { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #991B1B; margin-bottom: 4px; }
        .revoked-card .reason-box p { margin: 0; font-size: 14px; font-weight: 600; color: #0A192F; }
        .revoked-card .notice-text { font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0; }
        .revoked-card .actions {
            margin-top: 22px; padding-top: 18px; border-top: 1px solid #E2E8F0;
            display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        }
        .revoked-card .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px;
            font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none; cursor: pointer;
            transition: all 0.15s ease; border: 1px solid transparent;
        }
        .revoked-card .btn svg { width: 14px; height: 14px; }
        .revoked-card .btn-primary { background: #0A192F; color: #FFFFFF; }
        .revoked-card .btn-primary:hover { background: #172A45; }
        .revoked-card .btn-ghost { background: transparent; color: #475569; }
        .revoked-card .btn-ghost:hover { background: #F1F5F9; color: #0A192F; }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="credential-card revoked-card">
    <div class="status-banner">
        <div class="status-left">
            <div class="status-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>
            <div>
                <h1>Certificate Revoked</h1>
                <p>This credential has been invalidated by <?php echo e($school['name']); ?>.</p>
            </div>
        </div>
        <span class="status-pill">Revoked &middot; 失効</span>
    </div>

    <div class="card-body">
        <div class="cert-ref">
            <div>
                <span class="cert-no-label">Certificate No.</span>
                <span class="cert-no"><?php echo e($certificate->certificate_no); ?></span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($certificate->revoked_at): ?>
                <div style="text-align: right;">
                    <span class="cert-no-label">Revoked Date</span>
                    <span style="font-size: 13.5px; font-weight: 700; color: #991B1B;"><?php echo e($certificate->revoked_at->format('Y-m-d')); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($certificate->revoke_reason): ?>
            <div class="reason-box">
                <strong>Revocation Reason</strong>
                <p><?php echo e($certificate->revoke_reason); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <p class="notice-text">
            Personal student details and academic records are withheld for revoked certificates. For formal clarification, please contact the Registrar.
        </p>

        <div class="actions">
            <a href="<?php echo e(route('verify.form')); ?>" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Verify Another</span>
            </a>
            <a href="<?php echo e($school['website'] ?? config('school.website', 'https://eminentoverseas.uk')); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                <span>Official Website</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('verify.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/verify/revoked.blade.php ENDPATH**/ ?>