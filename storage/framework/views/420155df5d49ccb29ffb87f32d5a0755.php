<?php $__env->startSection('title', 'Certificate Verified — ' . $certificate->certificate_no); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .valid-card {
            max-width: 720px;
            margin: 0 auto;
            border-top: 3px solid #059669;
        }

        .valid-card .status-banner {
            background: linear-gradient(135deg, #064E3B 0%, #065F46 65%, #047857 100%);
            color: #FFFFFF;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .valid-card .status-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .valid-card .status-check {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .valid-card .status-banner h1 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.015em;
            margin: 0 0 3px;
        }

        .valid-card .status-banner p {
            font-size: 13px;
            opacity: 0.9;
            margin: 0;
        }

        .valid-card .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .valid-card .card-body {
            padding: 28px 30px;
        }

        /* Certificate Reference Strip */
        .valid-card .cert-ref {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 18px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .valid-card .cert-no-label {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748B;
            margin-bottom: 2px;
        }

        .valid-card .cert-no-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .valid-card .cert-no {
            font-family: var(--font-mono);
            font-size: 17px;
            font-weight: 800;
            color: #0A192F;
        }

        .valid-card .cert-issued {
            text-align: right;
        }

        .valid-card .cert-issued time {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #0A192F;
        }

        /* Core Credential Grid */
        .valid-card .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 24px;
            margin-bottom: 24px;
        }

        .valid-card .item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .valid-card .item dt {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748B;
        }

        .valid-card .item dd {
            font-size: 14.5px;
            font-weight: 600;
            color: #0A192F;
            line-height: 1.45;
        }

        .valid-card .student-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .valid-card .ja-tag {
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 1px 8px;
        }

        .valid-card .level-badge {
            display: inline-flex;
            align-items: center;
            padding: 1px 8px;
            font-size: 11px;
            font-weight: 700;
            color: #1E40AF;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 4px;
            margin-left: 6px;
        }

        /* Compact 3-Metric Attendance Strip */
        .valid-card .metrics-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .valid-card .metric-box {
            padding: 14px 16px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            text-align: center;
        }

        .valid-card .metric-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            margin-bottom: 4px;
        }

        .valid-card .metric-value {
            font-family: var(--font-mono);
            font-size: 20px;
            font-weight: 800;
            color: #0A192F;
            line-height: 1.2;
        }

        .valid-card .metric-value.is-rate {
            color: #065F46;
        }

        .valid-card .metric-unit {
            font-family: var(--font-sans);
            font-size: 12px;
            font-weight: 600;
            color: #64748B;
            margin-left: 2px;
        }

        /* Attestation + Seal */
        .valid-card .attestation {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
            padding: 16px 20px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
        }

        .valid-card .attestation-text {
            font-size: 12px;
            color: #475569;
            line-height: 1.6;
        }

        .valid-card .attestation-text strong {
            color: #0A192F;
        }

        .valid-card .attestation-meta {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed #CBD5E1;
            font-size: 11px;
            color: #64748B;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .valid-card .attestation-meta code {
            font-family: var(--font-mono);
            font-size: 10.5px;
            color: #334155;
        }

        .valid-card .seal {
            width: 78px;
            height: 78px;
            flex-shrink: 0;
        }

        /* Actions */
        .valid-card .actions {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .valid-card .actions-left {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .valid-card .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
            border: 1px solid transparent;
        }

        .valid-card .btn svg {
            width: 14px;
            height: 14px;
        }

        .valid-card .btn-primary {
            background: #0A192F;
            color: #FFFFFF;
        }

        .valid-card .btn-primary:hover {
            background: #172A45;
        }

        .valid-card .btn-secondary {
            background: #FFFFFF;
            color: #0A192F;
            border-color: #E2E8F0;
        }

        .valid-card .btn-secondary:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
        }

        .valid-card .btn-ghost {
            background: transparent;
            color: #475569;
        }

        .valid-card .btn-ghost:hover {
            background: #F1F5F9;
            color: #0A192F;
        }

        @media (max-width: 680px) {
            .valid-card .status-banner {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
            }
            .valid-card .card-body {
                padding: 20px;
            }
            .valid-card .cert-ref {
                flex-direction: column;
                align-items: flex-start;
            }
            .valid-card .cert-issued {
                text-align: left;
            }
            .valid-card .info-grid {
                grid-template-columns: 1fr;
            }
            .valid-card .metrics-strip {
                grid-template-columns: 1fr;
            }
            .valid-card .attestation {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .valid-card .seal {
                margin: 0 auto;
            }
            .valid-card .actions,
            .valid-card .actions-left {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }
            .valid-card .btn {
                width: 100%;
            }
        }

        @media print {
            .valid-card {
                max-width: 100% !important;
                border: 1px solid #CBD5E1 !important;
                border-top: 3px solid #059669 !important;
                border-radius: 12px !important;
                box-shadow: none !important;
            }
            .valid-card .card-body {
                padding: 24px 28px !important;
            }
            .valid-card .print-footer-note {
                display: block !important;
                margin-top: 18px;
                padding-top: 12px;
                border-top: 1px solid #E2E8F0;
                font-size: 11px;
                color: #64748B;
                text-align: center;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="credential-card valid-card">
    <!-- Status Banner -->
    <div class="status-banner">
        <div class="status-left">
            <div class="status-check" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div>
                <h1>Certificate Verified</h1>
                <p>Authentic Japanese language study credential registered with <?php echo e($school['name']); ?>.</p>
            </div>
        </div>
        <span class="status-pill">Active &middot; 有効</span>
    </div>

    <div class="card-body">
        <!-- Certificate Reference -->
        <div class="cert-ref">
            <div>
                <span class="cert-no-label">Certificate No. (証明書番号)</span>
                <div class="cert-no-row">
                    <span class="cert-no"><?php echo e($certificate->certificate_no); ?></span>
                    <button type="button" class="btn-copy" onclick="copyText('<?php echo e($certificate->certificate_no); ?>', 'Certificate No.')" title="Copy certificate number">
                        Copy
                    </button>
                </div>
            </div>
            <div class="cert-issued">
                <span class="cert-no-label">Issued Date</span>
                <time><?php echo e($certificate->issued_on?->format('Y-m-d') ?? '—'); ?></time>
            </div>
        </div>

        <!-- Essential Credential Summary -->
        <dl class="info-grid">
            <div class="item">
                <dt>Student Name (氏名)</dt>
                <dd class="student-name">
                    <span><?php echo e($certificate->student_name_en); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($certificate->student_name_ja): ?>
                        <span class="ja-tag"><?php echo e($certificate->student_name_ja); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </dd>
            </div>

            <div class="item">
                <dt>Course (受講コース)</dt>
                <dd>
                    <span><?php echo e($certificate->course->name_en); ?></span>
                    <span class="level-badge"><?php echo e($certificate->course->level_code); ?></span>
                </dd>
            </div>

            <div class="item">
                <dt>Study Period (就学期間)</dt>
                <dd><?php echo e($certificate->study_start?->format('Y-m-d')); ?> &rarr; <?php echo e($certificate->study_end?->format('Y-m-d')); ?></dd>
            </div>

            <div class="item">
                <dt>Issuing Authority</dt>
                <dd><?php echo e($school['name']); ?></dd>
            </div>
        </dl>

        <!-- Compact Attendance Metrics -->
        <div class="metrics-strip">
            <div class="metric-box">
                <div class="metric-label">Course Hours</div>
                <div class="metric-value"><?php echo e($certificate->total_class_hours); ?><span class="metric-unit">hrs</span></div>
            </div>
            <div class="metric-box">
                <div class="metric-label">Attended Hours</div>
                <div class="metric-value"><?php echo e($certificate->total_attendance_hours); ?><span class="metric-unit">hrs</span></div>
            </div>
            <div class="metric-box">
                <div class="metric-label">Attendance Rate</div>
                <div class="metric-value is-rate"><?php echo e(round((float) $certificate->attendance_rate)); ?><span class="metric-unit">%</span></div>
            </div>
        </div>

        <!-- Attestation + Seal -->
        <div class="attestation">
            <div class="attestation-text">
                <strong>Official Registry Attestation:</strong>
                Verified against the archival records of <strong><?php echo e($school['name']); ?></strong>. Personal contact details and date of birth are omitted for privacy.
                <div class="attestation-meta">
                    <span>Verified: <?php echo e(now()->format('Y-m-d')); ?></span>
                    <span>Record ID: <code><?php echo e($code); ?></code></span>
                </div>
            </div>
            <div class="seal" title="Official Seal" aria-label="Official institutional seal">
                <svg viewBox="0 0 90 90" width="78" height="78" style="color: #0A192F;">
                    <circle cx="45" cy="45" r="42" fill="white" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4,3"/>
                    <circle cx="45" cy="45" r="37" fill="none" stroke="currentColor" stroke-width="1"/>
                    <circle cx="45" cy="45" r="25" fill="none" stroke="currentColor" stroke-width="0.6"/>
                    <path id="arcTop" d="M 13,45 A 32,32 0 0,1 77,45" fill="none"/>
                    <path id="arcBot" d="M 77,45 A 32,32 0 0,1 13,45" fill="none"/>
                    <text font-size="5" font-family="'Cinzel',serif" font-weight="800" fill="currentColor" letter-spacing="0.8"><textPath href="#arcTop" startOffset="50%" text-anchor="middle">EMINENT OVERSEAS</textPath></text>
                    <text font-size="4.5" font-family="'Plus Jakarta Sans',sans-serif" font-weight="700" fill="currentColor" letter-spacing="0.8"><textPath href="#arcBot" startOffset="50%" text-anchor="middle">&middot; VERIFIED &middot;</textPath></text>
                    <text x="45" y="38" font-size="4.5" font-family="'Plus Jakarta Sans',sans-serif" font-weight="800" fill="currentColor" text-anchor="middle">REGISTRAR</text>
                    <line x1="28" y1="41" x2="62" y2="41" stroke="currentColor" stroke-width="0.6"/>
                    <text x="45" y="48" font-size="5.5" font-family="'Plus Jakarta Sans',sans-serif" font-weight="900" fill="currentColor" text-anchor="middle">AUTHENTIC</text>
                    <line x1="28" y1="51" x2="62" y2="51" stroke="currentColor" stroke-width="0.6"/>
                    <text x="45" y="57" font-size="3.5" font-family="'Plus Jakarta Sans',sans-serif" font-weight="700" fill="currentColor" text-anchor="middle">OFFICIAL SEAL</text>
                </svg>
            </div>
        </div>

        <!-- Print Footer Note -->
        <div class="print-only print-footer-note">
            Official verification printout from the <?php echo e($school['name']); ?> Credential Registry. Verify online at: <?php echo e(url('/verify/' . $code)); ?>

        </div>

        <!-- Actions -->
        <div class="actions screen-only">
            <div class="actions-left">
                <button type="button" onclick="window.print()" class="btn btn-primary" title="Print verification">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                    <span>Print Verification</span>
                </button>
                <a href="<?php echo e(route('verify.form')); ?>" class="btn btn-secondary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span>Verify Another</span>
                </a>
            </div>
            <a href="<?php echo e($school['website'] ?? 'https://eminentoverseas.uk'); ?>" target="_blank" rel="noopener" class="btn btn-ghost">
                <span>Official Website</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('verify.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/verify/valid.blade.php ENDPATH**/ ?>