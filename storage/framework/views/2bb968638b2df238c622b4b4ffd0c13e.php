<?php $__env->startSection('title', 'Verify a certificate — ' . $school['name']); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .verify-page {
            width: 100%;
            max-width: 720px;
            margin: 12px auto 0;
        }

        .gov-header-actions .btn-outline { display: none; }

        .verify-card {
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-top: 3px solid #B45309;
            border-radius: 16px;
            box-shadow: 0 12px 32px -8px rgba(10, 25, 47, 0.10), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
        }

        /* Institutional Navy Hero Band */
        .verify-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 28px 34px;
            background: linear-gradient(135deg, #0A192F 0%, #132847 65%, #172A45 100%);
            color: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
        }

        .verify-hero-left {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .verify-hero-icon {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            place-items: center;
            color: #FDE68A;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(253, 230, 138, 0.28);
            border-radius: 12px;
        }

        .verify-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #FDE68A;
            margin-bottom: 5px;
        }

        .verify-hero h1 {
            margin: 0;
            color: #FFFFFF;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.015em;
            line-height: 1.25;
        }

        .verify-hero p {
            margin: 5px 0 0;
            color: #CBD5E1;
            font-size: 13.5px;
            line-height: 1.5;
        }

        .verify-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(110, 231, 183, 0.30);
            color: #A7F3D0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .verify-hero-badge .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34D399;
            box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.22);
        }

        /* Form Body */
        .verify-content {
            padding: 30px 34px 32px;
        }

        .verify-description {
            margin: 0 0 22px;
            color: #475569;
            font-size: 14.5px;
            line-height: 1.65;
        }

        .verify-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .verify-label {
            color: #0A192F;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .verify-format-hint {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: #64748B;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 2px 8px;
        }

        .verify-input-wrap {
            position: relative;
        }

        .verify-input-wrap svg {
            position: absolute;
            top: 50%;
            left: 16px;
            color: #64748B;
            transform: translateY(-50%);
            pointer-events: none;
            transition: color 0.15s ease;
        }

        .verify-input {
            display: block;
            width: 100%;
            min-height: 54px;
            padding: 13px 16px 13px 48px;
            color: #0A192F;
            background: #F8FAFC;
            border: 1.5px solid #CBD5E1;
            border-radius: 10px;
            font-family: var(--font-mono);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.03em;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .verify-input::placeholder {
            color: #94A3B8;
            font-weight: 500;
            letter-spacing: 0.01em;
        }

        .verify-input:hover {
            border-color: #94A3B8;
            background: #FFFFFF;
        }

        .verify-input:focus {
            outline: none;
            border-color: #0A192F;
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(10, 25, 47, 0.10);
        }

        .verify-input-wrap:focus-within svg {
            color: #0A192F;
        }

        .verify-input.is-invalid {
            border-color: #DC2626;
            background: #FEF2F2;
        }

        .verify-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 12px;
            padding: 11px 14px;
            color: #991B1B;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-left: 3px solid #DC2626;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.45;
        }

        .verify-error svg {
            flex: 0 0 16px;
            margin-top: 2px;
        }

        .verify-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .verify-button,
        .verify-link {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 24px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .verify-button {
            color: #FFFFFF;
            background: #0A192F;
            border-color: #0A192F;
            box-shadow: 0 4px 12px rgba(10, 25, 47, 0.16);
        }

        .verify-button:hover {
            background: #172A45;
            border-color: #172A45;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(10, 25, 47, 0.22);
        }

        .verify-button:active {
            transform: translateY(0);
        }

        .verify-link {
            color: #334155;
            background: #FFFFFF;
            border-color: #E2E8F0;
        }

        .verify-link:hover {
            color: #0A192F;
            background: #F8FAFC;
            border-color: #CBD5E1;
        }

        .verify-button:focus-visible,
        .verify-link:focus-visible {
            outline: 3px solid rgba(10, 25, 47, 0.30);
            outline-offset: 2px;
        }

        /* Trust & Guidance Pillars */
        .verify-pillars {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid #E2E8F0;
        }

        .verify-pillar {
            padding: 14px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
        }

        .verify-pillar-head {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            color: #0A192F;
            font-size: 12.5px;
            font-weight: 700;
        }

        .verify-pillar-head svg {
            width: 15px;
            height: 15px;
            color: #B45309;
            flex-shrink: 0;
        }

        .verify-pillar p {
            margin: 0;
            color: #64748B;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (max-width: 680px) {
            .verify-page { margin-top: 4px; }
            .verify-hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 22px 20px;
                gap: 14px;
            }
            .verify-hero h1 { font-size: 19px; }
            .verify-content { padding: 22px 20px 24px; }
            .verify-input { min-height: 48px; font-size: 15px; }
            .verify-actions { flex-direction: column; align-items: stretch; }
            .verify-button, .verify-link { width: 100%; }
            .verify-pillars { grid-template-columns: 1fr; }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="verify-page" aria-labelledby="verify-title">
        <div class="verify-card">
            <div class="verify-hero">
                <div class="verify-hero-left">
                    <div class="verify-hero-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="verify-eyebrow">Official Credential Verification &middot; 修了証明書 認証</div>
                        <h1 id="verify-title">Verify a certificate</h1>
                        <p>Authenticate Japanese language study credentials issued by <?php echo e($school['name']); ?>.</p>
                    </div>
                </div>
                <div class="verify-hero-badge" aria-label="Registry online">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    <span>Live Registry</span>
                </div>
            </div>

            <div class="verify-content">
                <p class="verify-description">
                    Enter the registration number printed on the certificate to confirm its authenticity, course completion hours, and current status. You may also scan the verification QR code on the document.
                </p>

                <form method="POST" action="<?php echo e(route('verify.lookup')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="verify-label-row">
                        <label class="verify-label" for="certificate_no">Certificate registration number</label>
                        <span class="verify-format-hint">Format: <?php echo e($school['number_prefix'] ?? 'EOC'); ?>-YYYY-000001</span>
                    </div>

                    <div class="verify-input-wrap">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 3h7l5 5v13H5V3h2Z" />
                            <path d="M14 3v6h6M8 13h8M8 17h8" />
                        </svg>
                        <input
                            class="verify-input <?php $__errorArgs = ['certificate_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            id="certificate_no"
                            name="certificate_no"
                            type="text"
                            value="<?php echo e(old('certificate_no')); ?>"
                            placeholder="e.g. <?php echo e($school['number_prefix'] ?? 'EOC'); ?>-2026-000001"
                            autocomplete="off"
                            spellcheck="false"
                            autofocus
                            <?php $__errorArgs = ['certificate_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" aria-describedby="certificate_no_error" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        >
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['certificate_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="verify-error" id="certificate_no_error" role="alert">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4m0 4h.01" />
                            </svg>
                            <span><?php echo e($message); ?></span>
                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="verify-actions">
                        <button class="verify-button" type="submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <span>Verify certificate</span>
                        </button>
                        <a class="verify-link" href="<?php echo e($school['website'] ?? config('school.website', 'https://eminentoverseas.uk')); ?>" target="_blank" rel="noopener noreferrer">
                            <span>Visit school website</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                <polyline points="15 3 21 3 21 9"/>
                                <line x1="10" y1="14" x2="21" y2="3"/>
                            </svg>
                        </a>
                    </div>
                </form>

                <div class="verify-pillars" aria-label="Verification assurances">
                    <div class="verify-pillar">
                        <div class="verify-pillar-head">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                            <span>Instant Registry Check</span>
                        </div>
                        <p>Validates against the official archival record and shows active or revoked status.</p>
                    </div>

                    <div class="verify-pillar">
                        <div class="verify-pillar-head">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="5" height="5" x="3" y="3" rx="1"/>
                                <rect width="5" height="5" x="16" y="3" rx="1"/>
                                <rect width="5" height="5" x="3" y="16" rx="1"/>
                                <path d="M21 16h-3a2 2 0 0 0-2 2v3"/>
                                <path d="M21 21v.01"/>
                                <path d="M12 7v3a2 2 0 0 1-2 2H7"/>
                                <path d="M3 12h.01"/>
                                <path d="M12 3h.01"/>
                                <path d="M12 16v.01"/>
                                <path d="M16 12h1"/>
                                <path d="M21 12v.01"/>
                                <path d="M12 21v-1"/>
                            </svg>
                            <span>QR Code &amp; Hash</span>
                        </div>
                        <p>Matches the printed QR code and SHA-256 PDF fingerprint for tamper detection.</p>
                    </div>

                    <div class="verify-pillar">
                        <div class="verify-pillar-head">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <span>Privacy Protected</span>
                        </div>
                        <p>Confirms course hours and attendance without exposing private contact details or DOB.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('verify.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/verify/form.blade.php ENDPATH**/ ?>