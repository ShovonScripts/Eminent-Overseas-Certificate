    <style>
        [hidden] { display: none !important; }

        /* ========== Sticky Stepper Navigation ========== */
        .stepper-sticky-container {
            position: sticky;
            top: 64px;
            z-index: 40;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            padding: 8px 12px;
            margin-bottom: var(--space-6);
            box-shadow: var(--shadow-sm);
        }
        .stepper-progress-track {
            height: 3px;
            background: #E2E8F0;
            border-radius: var(--radius-full);
            overflow: hidden;
            margin-bottom: 8px;
        }
        .stepper-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--color-accent), #38BDF8);
            border-radius: var(--radius-full);
            transition: width 0.3s ease;
        }
        .form-steps {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            overflow-x: auto;
            padding: 2px 0;
            scrollbar-width: none;
        }
        .form-steps::-webkit-scrollbar { display: none; }
        .form-step {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--color-muted-foreground);
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-full);
            text-decoration: none;
            white-space: nowrap;
            transition: all var(--duration-fast) var(--ease-out);
        }
        .form-step .step-num {
            font-family: var(--font-mono);
            font-size: 0.6875rem;
            color: var(--color-muted-foreground);
            background: #F1F5F9;
            padding: 1px 6px;
            border-radius: var(--radius-full);
        }
        .form-step .step-check {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #10B981;
            color: #FFFFFF;
            font-size: 0.625rem;
            font-weight: 800;
            opacity: 0;
            transform: scale(0.6);
            transition: all var(--duration-fast) var(--ease-out);
        }
        .form-step.is-completed .step-check {
            opacity: 1;
            transform: scale(1);
        }
        .form-step:hover {
            border-color: var(--color-accent);
            color: var(--color-accent);
        }
        .form-step.active {
            background: var(--color-accent);
            border-color: var(--color-accent);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
        }
        .form-step.active .step-num {
            background: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
        }

        /* ========== Card Polish ========== */
        .form-section-card {
            margin-bottom: var(--space-6);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            scroll-margin-top: 140px;
        }
        .step-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            font-family: var(--font-mono);
            font-size: 0.9375rem;
            font-weight: 800;
            color: #FFFFFF;
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            box-shadow: 0 2px 6px rgba(30, 58, 138, 0.3);
            flex-shrink: 0;
        }
        .step-card-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: var(--space-3);
            margin-top: var(--space-5);
            padding-top: var(--space-4);
            border-top: 1px solid var(--color-border-subtle);
        }
        .req-star {
            color: var(--color-destructive);
            font-weight: bold;
        }

        /* ========== Field Polish ========== */
        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-with-icon .field-icon {
            position: absolute;
            left: 12px;
            width: 17px;
            height: 17px;
            color: var(--color-muted-foreground);
            pointer-events: none;
            transition: color var(--duration-fast);
        }
        .input-with-icon .input,
        .input-with-icon .select {
            padding-left: 38px;
        }
        .input-with-icon:focus-within .field-icon {
            color: var(--color-accent);
        }
        .select-lg {
            font-size: 0.9375rem;
            padding-top: 10px;
            padding-bottom: 10px;
        }
        .age-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 10px;
            border-radius: var(--radius-full);
            background: #EFF6FF;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .auto-fit-pill {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            font-size: 0.6875rem;
            font-weight: 600;
            color: #0369A1;
            background: #E0F2FE;
            border: 1px solid #BAE6FD;
            border-radius: var(--radius-full);
            transition: all var(--duration-fast);
        }
        .auto-fit-pill.is-ok {
            background: #DCFCE7;
            color: #15803D;
            border-color: #86EFAC;
        }
        .auto-fit-pill.is-warn {
            background: #FEF3C7;
            color: #B45309;
            border-color: #FDE68A;
        }
        /* ========== Government Holiday Banner ========== */
        .govt-holiday-banner {
            display: flex;
            align-items: flex-start;
            gap: var(--space-4);
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            border: 1px solid #FCD34D;
            border-radius: var(--radius-md);
            padding: var(--space-4);
            margin-bottom: var(--space-5);
            box-shadow: 0 1px 3px rgba(245, 158, 11, 0.08);
        }
        .govt-holiday-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            background: #F59E0B;
            color: #FFFFFF;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(245, 158, 11, 0.35);
        }
        .govt-holiday-text {
            flex: 1;
            min-width: 0;
        }
        .banner-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-2);
            flex-wrap: wrap;
            margin-bottom: 4px;
        }
        .banner-title-row strong {
            font-size: 0.9375rem;
            color: #78350F;
            font-weight: 700;
        }
        .banner-tag {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: var(--radius-full);
            background: #B45309;
            color: #FFFFFF;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .govt-holiday-text p {
            margin: 0;
            font-size: 0.8125rem;
            line-height: 1.5;
            color: #92400E;
        }

        /* ========== Weekday Selector (Friday Highlighted) ========== */
        .day-toggles-container {
            background: #F8FAFC;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-3);
        }
        .day-toggles {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .day-toggle {
            position: relative;
            display: inline-flex;
            cursor: pointer;
            user-select: none;
            margin: 0;
        }
        .day-toggle input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }
        .day-toggle-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #334155;
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-full);
            transition: all var(--duration-fast) var(--ease-out);
        }
        .day-toggle:hover .day-toggle-pill {
            border-color: var(--color-accent);
            color: var(--color-accent);
        }
        .day-toggle input:focus-visible + .day-toggle-pill {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
        }
        .day-toggle input:checked + .day-toggle-pill {
            background: var(--color-accent);
            border-color: var(--color-accent);
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }
        /* Friday Specific Styling */
        .day-toggle.is-friday-toggle .day-toggle-pill {
            border-color: #FCD34D;
            background: #FFFBEB;
            color: #92400E;
        }
        .govt-holiday-pill-mini {
            display: inline-block;
            font-size: 0.625rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 1px 6px;
            border-radius: var(--radius-full);
            background: #FDE68A;
            color: #78350F;
        }
        .day-toggle.is-friday-toggle input:checked + .day-toggle-pill {
            background: #D97706;
            border-color: #B45309;
            color: #FFFFFF;
        }
        .day-toggle.is-friday-toggle input:checked + .day-toggle-pill .govt-holiday-pill-mini {
            background: rgba(255, 255, 255, 0.25);
            color: #FFFFFF;
        }

        .friday-selection-warning {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            color: #92400E;
            font-size: 0.8125rem;
            line-height: 1.45;
        }
        .friday-selection-warning svg {
            flex-shrink: 0;
            color: #D97706;
            margin-top: 1px;
        }
        .days-selected-count {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            font-size: 0.6875rem;
            font-weight: 700;
            color: var(--color-accent);
            background: var(--color-accent-subtle);
            border: 1px solid #BFDBFE;
            border-radius: var(--radius-full);
        }

        /* ========== Holiday Layout & Calendar (All in English) ========== */
        .holiday-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
            gap: var(--space-4);
            background: #F8FAFC;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-4);
        }
        .holiday-calendar {
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-3);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }
        .cal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-2);
            margin-bottom: var(--space-2);
        }
        .cal-title { text-align: center; }
        .cal-title strong {
            display: block;
            font-size: var(--text-base);
            color: var(--color-foreground);
            font-weight: 700;
        }
        .cal-title span {
            display: block;
            font-size: 0.6875rem;
            color: var(--color-muted-foreground);
            margin-top: 1px;
        }
        .cal-shortcuts {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-bottom: var(--space-3);
            padding-bottom: 6px;
            border-bottom: 1px dashed var(--color-border);
        }
        .btn-xs {
            padding: 2px 8px;
            font-size: 0.6875rem;
            height: auto;
        }
        .cal-weekdays,
        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 4px;
        }
        .cal-weekdays { margin-bottom: 6px; }
        .cal-weekdays span {
            text-align: center;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--color-muted-foreground);
            padding: 3px 0;
        }
        .cal-weekdays .cal-fri-header {
            color: #B45309;
            background: #FEF3C7;
            border-radius: var(--radius-xs);
        }
        .cal-weekdays .cal-fri-header small {
            display: block;
            font-size: 0.5625rem;
            font-weight: 800;
        }
        .cal-day {
            position: relative;
            aspect-ratio: 1 / 1;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: var(--font-mono);
            color: #475569;
            background: #FFFFFF;
            border: 1px solid var(--color-border-subtle);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all var(--duration-fast) var(--ease-out);
        }
        .cal-day:hover {
            background: #F1F5F9;
            border-color: var(--color-accent);
        }
        .cal-day.is-empty { visibility: hidden; cursor: default; }
        /* Class Day */
        .cal-day.is-class {
            background: var(--color-accent-subtle);
            border-color: #BFDBFE;
            color: var(--color-accent);
            font-weight: 700;
        }
        .cal-day.is-class:hover { background: #DBEAFE; }
        /* Friday Weekly Holiday */
        .cal-day.is-friday-holiday {
            background: #FEF3C7;
            border-color: #FDE68A;
            color: #92400E;
        }
        .cal-day.is-friday-holiday:hover { background: #FDE68A; }
        /* Excluded Holiday */
        .cal-day.is-holiday {
            background: var(--color-destructive);
            border-color: var(--color-destructive);
            color: #FFFFFF !important;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.35);
        }
        .cal-day.is-holiday:hover { background: #DC2626; }
        .cal-day.is-today {
            outline: 2px solid var(--color-gold);
            outline-offset: 1px;
        }
        .cal-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 14px;
            margin-top: var(--space-3);
            padding-top: var(--space-2);
            border-top: 1px dashed var(--color-border);
            font-size: 0.6875rem;
            color: var(--color-muted-foreground);
        }
        .cal-legend span { display: inline-flex; align-items: center; gap: 5px; }
        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 3px;
            display: inline-block;
        }
        .legend-dot.is-class { background: var(--color-accent-subtle); border: 1px solid #BFDBFE; }
        .legend-dot.is-friday { background: #FEF3C7; border: 1px solid #FCD34D; }
        .legend-dot.is-holiday { background: var(--color-destructive); }
        .legend-dot.is-today-dot { background: #FFFFFF; border: 2px solid var(--color-gold); }

        /* Holiday Side */
        .holiday-side {
            display: flex;
            flex-direction: column;
            gap: var(--space-3);
            min-width: 0;
        }
        .chips-container-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .label-muted {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--color-muted-foreground);
        }
        .holiday-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            min-height: 32px;
        }
        .holiday-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 6px 3px 10px;
            font-size: 0.72rem;
            font-weight: 600;
            background: var(--color-destructive-bg);
            color: var(--color-destructive-text);
            border: 1px solid var(--color-destructive-border);
            border-radius: var(--radius-full);
        }
        .holiday-chip button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: none;
            background: rgba(153, 27, 27, 0.1);
            color: var(--color-destructive-text);
            cursor: pointer;
            font-size: 0.85rem;
            line-height: 1;
        }
        .holiday-chip button:hover { background: var(--color-destructive); color: #FFFFFF; }
        .holiday-advanced {
            border-top: 1px dashed var(--color-border);
            padding-top: var(--space-2);
        }
        .holiday-advanced summary {
            cursor: pointer;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--color-muted-foreground);
        }
        .holiday-advanced summary:hover { color: var(--color-accent); }

        /* ========== Course Info Display ========== */
        .course-info {
            background: linear-gradient(135deg, #F8FAFC, #FFFFFF);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-4);
            box-shadow: var(--shadow-sm);
        }
        .course-info-head {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            margin-bottom: var(--space-4);
            flex-wrap: wrap;
        }
        .course-code {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 52px;
            padding: 6px 12px;
            font-family: var(--font-mono);
            font-weight: 800;
            font-size: 0.9375rem;
            color: var(--color-accent);
            background: var(--color-accent-subtle);
            border: 1px solid #BFDBFE;
            border-radius: var(--radius-sm);
        }
        .course-info-titles {
            flex: 1;
            min-width: 200px;
        }
        .course-info-titles strong {
            display: block;
            font-size: var(--text-base);
            color: var(--color-foreground);
        }
        .course-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: var(--space-3);
            margin: 0;
        }
        .course-meta dt {
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-muted-foreground);
            margin-bottom: 2px;
        }
        .course-meta dd {
            margin: 0;
            font-size: var(--text-sm);
            font-weight: 600;
            color: var(--color-foreground);
        }
        .badge-total-hours {
            display: inline-block;
            padding: 2px 8px;
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
            border-radius: var(--radius-xs);
            font-family: var(--font-mono);
            font-weight: 700;
        }

        /* ========== 180-Hour Compliance Card & Calculated Display ========== */
        .calculated-hours-display {
            background: #F8FAFC;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-4);
        }
        .target-180-compliance-card {
            background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
            border: 1px solid #CBD5E1;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            position: relative;
        }
        .compliance-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-3);
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .compliance-title-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .compliance-title {
            font-size: 0.8125rem;
            color: var(--color-foreground);
        }
        .compliance-title strong {
            color: var(--color-primary);
        }
        .compliance-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 10px;
            font-size: 0.72rem;
            font-weight: 700;
            border-radius: var(--radius-full);
            background: #F1F5F9;
            color: #475569;
            border: 1px solid var(--color-border);
            transition: all var(--duration-fast);
        }
        .compliance-badge.is-ok {
            background: #DCFCE7;
            color: #15803D;
            border-color: #86EFAC;
        }
        .compliance-badge.is-warn {
            background: #FEF3C7;
            color: #B45309;
            border-color: #FDE68A;
        }
        .compliance-badge.is-info {
            background: #E0E7FF;
            color: #4338CA;
            border-color: #C7D2FE;
        }
        .compliance-badge.is-danger {
            background: #FEE2E2;
            color: #B91C1C;
            border-color: #FCA5A5;
        }
        .compliance-sessions-counter {
            font-family: var(--font-mono);
            font-size: 0.78125rem;
            font-weight: 800;
            color: var(--color-primary);
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            padding: 3px 10px;
            border-radius: var(--radius-sm);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }
        .compliance-bar-track {
            width: 100%;
            height: 8px;
            background: #E2E8F0;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 14px;
        }
        .compliance-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #3B82F6, #10B981);
            transition: width 0.35s ease, background 0.35s ease;
            border-radius: 4px;
        }
        .calc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: var(--space-3);
            margin-bottom: var(--space-4);
        }
        .calc-stat { display: flex; flex-direction: column; gap: 2px; }
        .calc-stat .label {
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-muted-foreground);
        }
        .calc-stat .value {
            font-size: var(--text-base);
            font-weight: 700;
            color: var(--color-foreground);
        }
        .compliance-action-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-4);
            flex-wrap: wrap;
            margin-top: 10px;
            padding-top: 12px;
            border-top: 1px dashed var(--color-border);
        }

        /* ========== Summary Toolbar & KPI Cards ========== */
        .summary-toolbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: var(--space-6);
            flex-wrap: wrap;
            margin-bottom: var(--space-4);
        }
        .rate-control-group {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            margin-top: 6px;
        }
        .rate-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 96px;
        }
        .rate-input-wrap .input {
            font-family: var(--font-mono);
            font-weight: 700;
            padding-right: 24px;
        }
        .rate-input-wrap .rate-suffix {
            position: absolute;
            right: 10px;
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--color-muted-foreground);
            pointer-events: none;
        }
        .rate-slider {
            flex: 1;
            accent-color: var(--color-accent);
            cursor: pointer;
        }
        .rate-preset-chips {
            display: flex;
            gap: 6px;
            margin-top: 8px;
        }
        .rate-chip {
            padding: 2px 8px;
            font-size: 0.6875rem;
            font-weight: 600;
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-full);
            cursor: pointer;
            transition: all var(--duration-fast);
        }
        .rate-chip:hover {
            border-color: var(--color-accent);
            color: var(--color-accent);
        }

        .summary-totals-cards {
            display: flex;
            gap: var(--space-3);
            flex-wrap: wrap;
        }
        .summary-kpi-card {
            min-width: 120px;
            padding: 12px 16px;
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .summary-kpi-card .kpi-label {
            display: block;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-muted-foreground);
            margin-bottom: 2px;
        }
        .summary-kpi-card .kpi-value {
            font-size: var(--text-xl);
            color: var(--color-foreground);
            font-weight: 800;
            display: block;
        }
        .summary-kpi-card .kpi-sub {
            display: block;
            font-size: 0.6875rem;
            color: var(--color-muted-foreground);
            margin-top: 2px;
        }

        /* ========== Status Banner ========== */
        .status-banner {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-3) var(--space-4);
            border-radius: var(--radius-md);
            font-size: var(--text-sm);
            margin-bottom: var(--space-4);
            border: 1px solid transparent;
        }
        .status-banner strong { font-weight: 700; }
        .status-banner .btn { margin-left: auto; }
        .status-banner.is-ok {
            background: var(--color-success-bg);
            border-color: var(--color-success-border);
            color: var(--color-success-text);
        }
        .status-banner.is-warn {
            background: var(--color-warning-bg);
            border-color: var(--color-warning-border);
            color: var(--color-warning-text);
        }
        .status-banner.is-danger {
            background: var(--color-destructive-bg);
            border-color: var(--color-destructive-border);
            color: var(--color-destructive-text);
        }
        .status-banner.is-info {
            background: var(--color-info-bg);
            border-color: var(--color-info-border);
            color: var(--color-info-text);
        }

        /* ========== Schedule Summary Card & Table ========== */
        .schedule-summary {
            background: #FFFFFF;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: var(--space-4);
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: var(--space-4);
            margin-bottom: var(--space-5);
            padding-bottom: var(--space-4);
            border-bottom: 1px solid var(--color-border);
        }
        .summary-item { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
        .summary-item.is-wide { grid-column: span 2; }
        .summary-item .label {
            color: var(--color-muted-foreground);
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .summary-item .value {
            font-weight: 700;
            font-size: var(--text-base);
            color: var(--color-foreground);
        }
        .summary-item .value.mono { font-family: var(--font-mono); }
        .summary-item .value-sm { font-size: var(--text-sm); font-weight: 600; }
        .monthly-breakdown-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: var(--space-3);
            margin-bottom: var(--space-3);
        }
        .monthly-breakdown h4 {
            font-size: var(--text-base);
            font-weight: 700;
            color: var(--color-foreground);
            margin: 0;
        }
        .table-total-row {
            background: #F8FAFC;
            font-weight: 700;
        }
        .row-rate-pill {
            display: inline-block;
            padding: 1px 7px;
            border-radius: var(--radius-full);
            font-size: 0.72rem;
            font-family: var(--font-mono);
            font-weight: 700;
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        /* ========== Pre-Submission Checklist ========== */
        .form-ready-checklist {
            background: #F8FAFC;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            margin-top: var(--space-5);
        }
        .checklist-title {
            display: block;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-muted-foreground);
            margin-bottom: 8px;
        }
        .checklist-items {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 18px;
        }
        .checklist-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--color-muted-foreground);
        }
        .checklist-item .chk-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #E2E8F0;
            color: #94A3B8;
            font-size: 0.625rem;
            font-weight: 800;
            font-style: normal;
        }
        .checklist-item.is-valid {
            color: var(--color-foreground);
        }
        .checklist-item.is-valid .chk-icon {
            background: #10B981;
            color: #FFFFFF;
        }

        /* ========== Actions Bar ========== */
        .form-actions-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-4);
            margin-top: var(--space-6);
            padding-top: var(--space-4);
            border-top: 1px solid var(--color-border);
        }
        .btn-kbd {
            display: inline-block;
            padding: 1px 6px;
            font-size: 0.6875rem;
            font-family: var(--font-mono);
            background: rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-xs);
            margin-left: 6px;
        }
        .issue-date-shortcuts {
            display: inline-flex;
            gap: 6px;
        }

        .spinner {
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.45);
            border-top-color: #FFFFFF;
            border-radius: 50%;
            display: inline-block;
            animation: spin 0.7s linear infinite;
            margin-right: 6px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 960px) {
            .holiday-layout { grid-template-columns: minmax(0, 1fr); }
            .summary-item.is-wide { grid-column: span 1; }
        }
        @media (max-width: 720px) {
            .stepper-sticky-container { top: 56px; }
            .form-grid { grid-template-columns: minmax(0, 1fr); }
            .form-grid .span-2 { grid-column: auto; }
            .summary-toolbar { flex-direction: column; }
            .form-actions-bar { flex-direction: column-reverse; align-items: stretch; }
        }

        /* Keep the long certificate workflow calm, readable, and easy to scan. */
        #certificate-form { width: 100%; max-width: 1180px; margin: 0 auto; }
        .stepper-sticky-container {
            top: 76px;
            padding: 10px 14px 8px;
            background: rgba(255, 255, 255, .97);
            border-color: #d9e2ec;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .07);
        }
        .stepper-progress-track { height: 3px; margin-bottom: 10px; background: #e8edf3; }
        .stepper-progress-fill { background: #315b83; }
        .form-steps { justify-content: flex-start; gap: 8px; }
        .form-step {
            flex: 1 0 auto;
            justify-content: center;
            min-height: 40px;
            padding: 7px 12px;
            color: #526174;
            background: #fff;
            border-color: #e1e7ee;
            border-radius: 8px;
            font-size: .8rem;
        }
        .form-step .step-num { color: #596b80; background: #f1f4f8; }
        .form-step.active {
            color: #fff;
            background: #17385b;
            border-color: #17385b;
            box-shadow: none;
        }
        .form-step.active .step-num { color: #fff; background: rgba(255, 255, 255, .16); }
        .form-step:hover:not(.active) { color: #17385b; background: #f7f9fb; border-color: #b8c7d8; }
        .form-section-card {
            margin-bottom: 20px;
            border-color: #dce4ed;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
            scroll-margin-top: 150px;
        }
        .form-section-card .card-head { padding: 18px 24px; background: #fbfcfe; }
        .form-section-card .card-body { padding: 24px; }
        .step-badge { width: 36px; height: 36px; color: #17385b; background: #eaf0f6; box-shadow: none; }
        .field label { color: #25364a; }
        .computed-end-field { align-self: start; }
        .computed-end-date { display: flex; min-height: 44px; align-items: center; padding: 9px 12px; color: #17385b; background: #f5f8fb; border: 1px solid #d8e2ec; border-radius: 7px; font-size: .94rem; font-weight: 700; }
        .computed-end-date[aria-busy="true"] { color: #526174; font-weight: 600; }
        .auto-schedule-note { color: #526174; font-size: .78rem; }
        .target-180-compliance-card { background: #f8fafc; border-color: #dce4ed; box-shadow: none; }
        .compliance-bar-track { height: 5px; }
        .compliance-bar-fill { background: #315b83; }
        .compliance-action-row { margin-top: 6px; padding-top: 8px; border-top: 0; }
        #certificate-form .input,
        #certificate-form .select { min-height: 44px; border-color: #cbd5e1; }
        #certificate-form .input:focus,
        #certificate-form .select:focus { border-color: #315b83; box-shadow: 0 0 0 3px rgba(49, 91, 131, .14); }
        #certificate-form :is(input, select, button, a, summary):focus-visible {
            outline: 3px solid rgba(49, 91, 131, .32);
            outline-offset: 2px;
        }
        .form-actions-bar { position: sticky; bottom: 12px; z-index: 30; margin-top: 22px; padding: 14px 16px; background: rgba(255, 255, 255, .97); border: 1px solid #dce4ed; border-radius: 12px; box-shadow: 0 5px 18px rgba(15, 23, 42, .1); }
        .form-ready-checklist { border-radius: 10px; }
        .step-card-footer { margin-top: 22px; }

        /* Compact study period and schedule controls. */
        #step-3 .card-body { padding-top: 20px; }
        #step-3 .form-grid { gap: 16px 22px; }
        .schedule-policy-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 9px 12px;
            color: #45566b;
            background: #f5f8fb;
            border: 1px solid #e1e8ef;
            border-radius: 8px;
            font-size: .8rem;
            line-height: 1.4;
        }
        .schedule-policy-note svg { flex: 0 0 16px; color: #647b94; }
        #step-3 .field-label-row { gap: 10px; }
        #step-3 .days-field-label-row { display: flex; align-items: center; justify-content: space-between; flex-wrap: nowrap; }
        #step-3 .days-field-label-row label { margin: 0; }
        #step-3 .days-field-label-row .days-selected-count { flex: 0 0 auto; white-space: nowrap; }
        #step-3 .day-toggles-container { padding: 8px; background: #f8fafc; }
        #step-3 .day-toggles { justify-content: space-between; gap: 6px; }
        #step-3 .day-toggle-pill { justify-content: center; min-width: 86px; padding: 7px 10px; font-size: .75rem; }
        .holiday-details { margin-top: 10px; }
        .holiday-details > summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 40px;
            padding: 8px 12px;
            color: #334155;
            background: #fff;
            border: 1px solid #dce4ed;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 650;
            cursor: pointer;
            list-style: none;
        }
        .holiday-details > summary::-webkit-details-marker { display: none; }
        .holiday-details > summary svg { color: #64748b; transition: transform .15s ease; }
        .holiday-details[open] > summary { margin-bottom: 10px; border-color: #b9c8d8; }
        .holiday-details[open] > summary svg { transform: rotate(180deg); }
        .holiday-details .holiday-layout { padding: 10px; gap: 12px; }
        .holiday-details .holiday-calendar { padding: 10px; }
        .holiday-details .holiday-side { gap: 10px; }

        @media (max-width: 720px) {
            #certificate-form { max-width: none; }
            .stepper-sticky-container { top: 60px; padding: 8px; }
            .form-steps { justify-content: flex-start; gap: 6px; }
            .form-step { flex: 0 0 auto; min-height: 38px; padding: 6px 9px; }
            .form-step .step-label { max-width: 118px; overflow: hidden; text-overflow: ellipsis; }
            .form-section-card .card-head { padding: 16px; }
            .form-section-card .card-body { padding: 18px 16px; }
            .form-section-card { scroll-margin-top: 128px; }
            .form-actions-bar { bottom: 8px; }
            #step-3 .field-label-row { align-items: center; gap: 8px; }
            #step-3 .days-field-label-row { flex-direction: row; }
            #step-3 .day-toggles { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
            #step-3 .day-toggle-pill { width: 100%; min-width: 0; padding: 7px 5px; }
            .holiday-details .holiday-layout { grid-template-columns: minmax(0, 1fr); }
        }

        @media (prefers-reduced-motion: reduce) {
            .form-step, .stepper-progress-fill, .step-check { transition: none; }
        }
    </style>
<?php /**PATH C:\xampp\htdocs\2026 New Project\Eminent Overseas Certificate\resources\views/admin/certificates/_form-styles.blade.php ENDPATH**/ ?>