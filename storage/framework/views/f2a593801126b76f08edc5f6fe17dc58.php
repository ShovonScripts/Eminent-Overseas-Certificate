<?php $__env->startSection('title', 'Record Not Found — ' . $school['name']); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .not-found-card {
            max-width: 720px;
            margin: 0 auto;
            border-top: 3px solid #64748B;
        }
        .not-found-card .status-banner {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            color: #FFFFFF;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .not-found-card .status-left { display: flex; align-items: center; gap: 14px; }
        .not-found-card .status-icon {
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.12); border: 1.5px solid rgba(255, 255, 255, 0.28);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .not-found-card .status-banner h1 { font-size: 20px; font-weight: 800; letter-spacing: -0.015em; margin: 0 0 3px; }
        .not-found-card .status-banner p { font-size: 13px; opacity: 0.88; margin: 0; }
        .not-found-card .status-pill {
            display: inline-flex; align-items: center; padding: 5px 12px; border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.24);
            font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; white-space: nowrap;
        }
        .not-found-card .card-body { padding: 28px 30px; }
        .not-found-card .query-box {
            padding: 14px 18px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px;
            margin-bottom: 18px; font-size: 13.5px; color: #475569; line-height: 1.6;
        }
        .not-found-card .query-box code {
            font-family: var(--font-mono); font-weight: 700; color: #0A192F;
            background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 5px; padding: 2px 7px;
        }
        .not-found-card .tips {
            margin: 0 0 4px 18px; color: #64748B; font-size: 13px; line-height: 1.65;
        }
        .not-found-card .actions {
            margin-top: 22px; padding-top: 18px; border-top: 1px solid #E2E8F0;
            display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        }
        .not-found-card .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 18px;
            font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none; cursor: pointer;
            transition: all 0.15s ease; border: 1px solid transparent;
        }
        .not-found-card .btn svg { width: 14px; height: 14px; }
        .not-found-card .btn-primary { background: #0A192F; color: #FFFFFF; }
        .not-found-card .btn-primary:hover { background: #172A45; }
        .not-found-card .btn-ghost { background: transparent; color: #475569; }
        .not-found-card .btn-ghost:hover { background: #F1F5F9; color: #0A192F; }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="credential-card not-found-card">
    <div class="status-banner">
        <div class="status-left">
            <div class="status-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div>
                <h1>Record Not Found</h1>
                <p>No issued certificate matches this code in <?php echo e($school['name']); ?> records.</p>
            </div>
        </div>
        <span class="status-pill">Unverified</span>
    </div>

    <div class="card-body">
        <div class="query-box">
            The verification code <code><?php echo e($code ?? ''); ?></code> does not match any issued certificate in our registry.
        </div>

        <ul class="tips">
            <li>Verify that the Certificate Number or QR code URL was entered without missing characters.</li>
            <li>Unissued draft certificates do not appear in the public registry.</li>
        </ul>

        <div class="actions">
            <a href="<?php echo e(route('verify.form')); ?>" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Search Another Certificate</span>
            </a>
            <a href="<?php echo e($school['website'] ?? config('school.website', 'https://eminentoverseas.uk')); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                <span>Official Website</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('verify.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/verify/not-found.blade.php ENDPATH**/ ?>