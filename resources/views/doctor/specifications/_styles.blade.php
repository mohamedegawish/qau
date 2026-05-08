<style>
/**
 * Course Specification — professional UI system
 * Neutral slate surfaces, single accent, clear hierarchy & focus states
 */
:root {
    --cx-bg: #f1f5f9;
    --cx-surface: #ffffff;
    --cx-surface-raised: #f8fafc;
    --cx-border: #e2e8f0;
    --cx-border-strong: #cbd5e1;
    --cx-text: #0f172a;
    --cx-text-secondary: #475569;
    --cx-text-muted: #94a3b8;
    --cx-accent: #2563eb;
    --cx-accent-hover: #1d4ed8;
    --cx-accent-ring: rgba(37, 99, 235, 0.22);
    --cx-accent-soft: rgba(37, 99, 235, 0.09);
    --cx-success: #059669;
    --cx-success-hover: #047857;
    --cx-success-soft: #ecfdf5;
    --cx-danger: #dc2626;
    --cx-danger-soft: #fef2f2;
    --cx-warning: #d97706;
    --cx-warning-soft: #fffbeb;
    --cx-radius: 12px;
    --cx-radius-sm: 8px;
    --cx-radius-pill: 9999px;
    --cx-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
    --cx-shadow-md: 0 4px 24px rgba(15, 23, 42, 0.06);
    --cx-font: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Inter', 'Helvetica Neue', Arial, sans-serif;
    --cx-ilo-a: #0284c7;
    --cx-ilo-b: #7c3aed;
    --cx-ilo-c: #059669;
    --cx-ilo-d: #ca8a04;
}

.f13-wrapper {
    font-family: var(--cx-font);
    background: var(--cx-surface);
    border-radius: var(--cx-radius);
    border: 1px solid var(--cx-border);
    box-shadow: var(--cx-shadow-md);
    margin-bottom: 2.5rem;
    overflow: hidden;
    color: var(--cx-text);
    -webkit-font-smoothing: antialiased;
}

/* —— Header —— */
.f13-header {
    padding: 1.375rem 1.75rem;
    background: linear-gradient(180deg, #ffffff 0%, var(--cx-surface-raised) 100%);
    border-bottom: 1px solid var(--cx-border);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1.25rem;
    flex-wrap: wrap;
}

.f13-header::after { display: none; }

.f13-header-main { min-width: 0; flex: 1; }

.f13-header-title {
    margin: 0 0 0.5rem;
    font-size: 1.3125rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--cx-text);
    line-height: 1.25;
}

.f13-header-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem 1.25rem;
    font-size: 0.875rem;
    color: var(--cx-text-secondary);
    line-height: 1.45;
}

.f13-header-meta span {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
}

.f13-header-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
}

.f13-header-actions form { margin: 0; }

.f13-icon { width: 1.125rem; height: 1.125rem; display: inline-block; vertical-align: -0.2em; flex-shrink: 0; }

/* —— Status —— */
.f13-status {
    padding: 0.375rem 0.8125rem;
    border-radius: var(--cx-radius-pill);
    font-size: 0.6875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.055em;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    border: 1px solid transparent;
}
.f13-status.draft { background: var(--cx-accent-soft); color: var(--cx-accent); border-color: rgba(37, 99, 235, 0.18); }
.f13-status.under_review { background: var(--cx-warning-soft); color: var(--cx-warning); border-color: rgba(217, 119, 6, 0.2); }
.f13-status.approved { background: var(--cx-success-soft); color: var(--cx-success); border-color: rgba(5, 150, 105, 0.2); }
.f13-status.rejected { background: var(--cx-danger-soft); color: var(--cx-danger); border-color: rgba(220, 38, 38, 0.18); }

/* —— Buttons —— */
.f13-btn-primary,
.f13-btn-secondary,
.f13-btn-success,
.f13-btn-add,
.f13-btn-import {
    font-family: inherit;
    font-size: 0.875rem;
    font-weight: 600;
    line-height: 1.25;
    border-radius: var(--cx-radius-sm);
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease, transform 0.12s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    text-decoration: none;
    border: 1px solid transparent;
    min-height: 2.5rem;
    padding: 0 1.125rem;
    white-space: nowrap;
}

.f13-btn-primary:focus-visible,
.f13-btn-secondary:focus-visible,
.f13-btn-success:focus-visible,
.f13-btn-add:focus-visible,
.f13-btn-import:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px var(--cx-accent-ring);
}

.f13-btn-primary {
    background: var(--cx-accent);
    color: #fff !important;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.2);
}
.f13-btn-primary:hover {
    background: var(--cx-accent-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
}

.f13-btn-secondary {
    background: var(--cx-surface);
    color: var(--cx-text-secondary) !important;
    border-color: var(--cx-border-strong);
    box-shadow: var(--cx-shadow);
}
.f13-btn-secondary:hover {
    background: var(--cx-surface-raised);
    color: var(--cx-text) !important;
    border-color: var(--cx-text-muted);
}

.f13-btn-success {
    background: var(--cx-success);
    color: #fff !important;
    box-shadow: 0 1px 2px rgba(5, 150, 105, 0.2);
}
.f13-btn-success:hover {
    background: var(--cx-success-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
}

.f13-btn-add {
    background: var(--cx-accent);
    color: #fff !important;
    min-height: 2.25rem;
    padding: 0 1rem;
    font-size: 0.8125rem;
    box-shadow: 0 1px 2px rgba(37, 99, 235, 0.15);
}
.f13-btn-add:hover {
    background: var(--cx-accent-hover);
    transform: translateY(-1px);
}

.f13-btn-import {
    background: var(--cx-surface);
    color: var(--cx-text-secondary) !important;
    border: 1px solid var(--cx-border);
    min-height: 2.25rem;
    padding: 0 1rem;
    font-size: 0.8125rem;
    box-shadow: none;
}
.f13-btn-import:hover {
    background: var(--cx-surface-raised);
    color: var(--cx-text) !important;
    border-color: var(--cx-border-strong);
}

.f13-btn-delete {
    color: #fff;
    background: var(--cx-danger);
    border: none;
    width: 2rem;
    height: 2rem;
    min-width: 2rem;
    border-radius: var(--cx-radius-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.15s, transform 0.12s;
    box-shadow: 0 1px 2px rgba(220, 38, 38, 0.2);
}
.f13-btn-delete:hover {
    background: #b91c1c;
    transform: scale(1.04);
}

.f13-btn-sm { min-height: 2rem; padding: 0 0.75rem; font-size: 0.75rem; }

/* —— Tabs (underline, SaaS-style) —— */
.f13-tabs {
    display: flex;
    align-items: stretch;
    gap: 0;
    padding: 0 0.5rem;
    background: var(--cx-surface-raised);
    border-bottom: 1px solid var(--cx-border);
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: var(--cx-border-strong) transparent;
    -webkit-overflow-scrolling: touch;
}

.f13-tabs::-webkit-scrollbar { height: 6px; }
.f13-tabs::-webkit-scrollbar-thumb { background: var(--cx-border-strong); border-radius: 3px; }

.f13-tab-btn {
    flex-shrink: 0;
    padding: 0.9375rem 1rem;
    border: none;
    background: transparent;
    color: var(--cx-text-secondary);
    font-size: 0.8125rem;
    font-weight: 500;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    transition: color 0.15s ease, border-color 0.15s ease, background 0.15s ease;
}

.f13-tab-btn:hover {
    color: var(--cx-text);
    background: rgba(255, 255, 255, 0.75);
}

.f13-tab-btn.active {
    color: var(--cx-accent);
    border-bottom-color: var(--cx-accent);
    font-weight: 600;
    background: var(--cx-surface);
}

.f13-tab-btn span:not([x-html]) {
    font-size: inherit;
    letter-spacing: 0.01em;
    text-transform: none;
}

.f13-tab-content { min-height: 200px; }

/* —— ILO chips —— */
.ilo-chip-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.375rem;
    align-items: center;
    min-height: 2.5rem;
    padding: 0.5rem 0.625rem;
    background: var(--cx-surface-raised);
    border: 1px solid var(--cx-border);
    border-radius: var(--cx-radius-sm);
    max-width: 100%;
}

.ilo-chip-group--compact {
    padding: 0.375rem 0.5rem;
    gap: 0.3125rem;
    min-height: 2.125rem;
}

.ilo-chip {
    appearance: none;
    font-family: inherit;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.03em;
    padding: 0.375rem 0.625rem;
    min-width: 2rem;
    border-radius: 6px;
    border: 1px solid var(--cx-border);
    background: var(--cx-surface);
    color: var(--cx-text-secondary);
    cursor: pointer;
    line-height: 1.2;
    transition: background 0.12s ease, border-color 0.12s ease, color 0.12s ease, box-shadow 0.12s ease, transform 0.1s ease;
    box-shadow: var(--cx-shadow);
}

.ilo-chip:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.07);
}

.ilo-chip--a { border-color: #bae6fd; color: #0369a1; background: #f0f9ff; }
.ilo-chip--b { border-color: #ddd6fe; color: #5b21b6; background: #faf5ff; }
.ilo-chip--c { border-color: #a7f3d0; color: #047857; background: #f0fdf4; }
.ilo-chip--d { border-color: #fde68a; color: #a16207; background: #fffbeb; }

.ilo-chip--a.ilo-chip--selected {
    background: linear-gradient(160deg, #0ea5e9, var(--cx-ilo-a));
    color: #fff;
    border-color: var(--cx-ilo-a);
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
}
.ilo-chip--b.ilo-chip--selected {
    background: linear-gradient(160deg, #8b5cf6, var(--cx-ilo-b));
    color: #fff;
    border-color: var(--cx-ilo-b);
    box-shadow: 0 2px 8px rgba(124, 58, 237, 0.35);
}
.ilo-chip--c.ilo-chip--selected {
    background: linear-gradient(160deg, #10b981, var(--cx-ilo-c));
    color: #fff;
    border-color: var(--cx-ilo-c);
    box-shadow: 0 2px 8px rgba(5, 150, 105, 0.35);
}
.ilo-chip--d.ilo-chip--selected {
    background: linear-gradient(160deg, #eab308, var(--cx-ilo-d));
    color: #fff;
    border-color: var(--cx-ilo-d);
    box-shadow: 0 2px 8px rgba(202, 138, 4, 0.35);
}

.ilo-chip-hint {
    font-size: 0.6875rem;
    color: var(--cx-text-muted);
    width: 100%;
    margin-top: 0.125rem;
}

.f13-th-a { background: linear-gradient(180deg, #e0f2fe 0%, #f0f9ff 100%) !important; color: #0369a1 !important; border-bottom: 2px solid #38bdf8 !important; font-weight: 600 !important; }
.f13-th-b { background: linear-gradient(180deg, #ede9fe 0%, #faf5ff 100%) !important; color: #5b21b6 !important; border-bottom: 2px solid #a78bfa !important; font-weight: 600 !important; }
.f13-th-c { background: linear-gradient(180deg, #d1fae5 0%, #f0fdf4 100%) !important; color: #047857 !important; border-bottom: 2px solid #34d399 !important; font-weight: 600 !important; }
.f13-th-d { background: linear-gradient(180deg, #fef9c3 0%, #fffbeb 100%) !important; color: #a16207 !important; border-bottom: 2px solid #facc15 !important; font-weight: 600 !important; }

.f13-matrix-col-a { background: rgba(37, 99, 235, 0.035) !important; }
.f13-matrix-col-b { background: rgba(124, 58, 237, 0.04) !important; }
.f13-matrix-col-c { background: rgba(5, 150, 105, 0.04) !important; }
.f13-matrix-col-d { background: rgba(202, 138, 4, 0.06) !important; }

/* —— Form & sections —— */
.f13-form {
    padding: 1.75rem;
    background: var(--cx-bg);
}

.f13-section {
    background: var(--cx-surface);
    border: 1px solid var(--cx-border);
    border-radius: var(--cx-radius);
    padding: 1.5rem 1.75rem;
    margin-bottom: 1.25rem;
    box-shadow: var(--cx-shadow);
}

.f13-section-title {
    margin: 0 0 1.25rem;
    font-size: 1.0625rem;
    font-weight: 700;
    color: var(--cx-text);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    letter-spacing: -0.02em;
    line-height: 1.3;
}

.f13-section-title::before {
    content: '';
    width: 3px;
    height: 1.35rem;
    background: var(--cx-accent);
    border-radius: 3px;
    flex-shrink: 0;
}

.f13-subheading {
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--cx-text);
    margin: 1.5rem 0 0.75rem;
    letter-spacing: -0.01em;
}

.f13-help-text {
    font-size: 0.8125rem;
    color: var(--cx-text-secondary);
    line-height: 1.55;
    margin-bottom: 0.75rem;
    max-width: 65ch;
}

.f13-help-text .f13-legend-a { font-weight: 700; color: #0369a1; }
.f13-help-text .f13-legend-b { font-weight: 700; color: #5b21b6; }
.f13-help-text .f13-legend-c { font-weight: 700; color: #047857; }
.f13-help-text .f13-legend-d { font-weight: 700; color: #a16207; }

.f13-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.f13-toolbar .f13-section-title { margin: 0; }

.f13-field-narrow { max-width: 17.5rem; }

/* —— Fields —— */
.f13-field { margin-bottom: 1.25rem; }

.f13-field label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--cx-text-secondary);
    margin-bottom: 0.375rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.f13-input {
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1px solid var(--cx-border);
    border-radius: var(--cx-radius-sm);
    font-size: 0.875rem;
    color: var(--cx-text);
    background: var(--cx-surface);
    transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    line-height: 1.45;
}

.f13-input:hover { border-color: var(--cx-border-strong); }

.f13-input:focus {
    outline: none;
    border-color: var(--cx-accent);
    box-shadow: 0 0 0 3px var(--cx-accent-ring);
    background: #fff;
}

.f13-input:disabled {
    background: var(--cx-surface-raised);
    color: var(--cx-text-muted);
    cursor: not-allowed;
    border-style: dashed;
}

/* —— Tables —— */
.f13-table-wrapper {
    border: 1px solid var(--cx-border);
    border-radius: var(--cx-radius);
    overflow: hidden;
    background: var(--cx-surface);
    box-shadow: var(--cx-shadow);
}

.f13-table-header {
    background: linear-gradient(180deg, #334155 0%, #1e293b 100%);
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.f13-table-title {
    margin: 0;
    font-size: 0.875rem;
    font-weight: 600;
    color: #f8fafc;
    letter-spacing: 0.01em;
}

.f13-table-header .f13-btn-import {
    background: rgba(255, 255, 255, 0.1);
    color: #f1f5f9 !important;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: none;
}
.f13-table-header .f13-btn-import:hover {
    background: rgba(255, 255, 255, 0.18);
    color: #fff !important;
    border-color: rgba(255, 255, 255, 0.22);
}

.f13-table-header .f13-btn-add {
    background: #fff;
    color: var(--cx-accent) !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
}
.f13-table-header .f13-btn-add:hover {
    background: #f8fafc;
    color: var(--cx-accent-hover) !important;
}

.f13-table {
    width: 100%;
    border-collapse: collapse;
}

.f13-table thead th {
    background: var(--cx-surface-raised);
    color: var(--cx-text-secondary);
    font-size: 0.6875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.625rem 0.75rem;
    text-align: left;
    border-bottom: 1px solid var(--cx-border);
}

.f13-table tbody td {
    padding: 0.625rem 0.75rem;
    border-bottom: 1px solid var(--cx-border);
    font-size: 0.875rem;
    vertical-align: middle;
}

.f13-table tbody tr:last-child td { border-bottom: none; }

.f13-table tbody tr:hover td { background: rgba(241, 245, 249, 0.5); }

.f13-table-footer {
    padding: 0.5rem 0.75rem;
    background: var(--cx-surface-raised);
    border-top: 1px solid var(--cx-border);
}

/* —— Alerts —— */
.f13-alert {
    padding: 0.875rem 1.125rem;
    border-radius: var(--cx-radius-sm);
    margin: 1rem 1.75rem 0;
    font-size: 0.875rem;
    font-weight: 500;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    border: 1px solid transparent;
    line-height: 1.5;
}

.f13-alert.success {
    background: var(--cx-success-soft);
    color: #065f46;
    border-color: rgba(16, 185, 129, 0.25);
}

.f13-alert.error {
    background: var(--cx-danger-soft);
    color: #991b1b;
    border-color: rgba(239, 68, 68, 0.22);
}

/* —— Modal —— */
.f13-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
}

.f13-modal {
    background: var(--cx-surface);
    border-radius: var(--cx-radius);
    max-width: 34rem;
    width: 100%;
    max-height: 85vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    border: 1px solid var(--cx-border);
}

.f13-modal-head {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--cx-border);
    font-weight: 700;
    font-size: 1rem;
    color: var(--cx-text);
    background: var(--cx-surface-raised);
}

.f13-modal-body {
    padding: 1rem 1.25rem;
    overflow-y: auto;
    flex: 1;
}

.f13-modal-foot {
    padding: 0.75rem 1.25rem;
    border-top: 1px solid var(--cx-border);
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
    background: var(--cx-surface-raised);
}

.f13-modal-item {
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
    padding: 0.75rem;
    border-radius: var(--cx-radius-sm);
    border: 1px solid var(--cx-border);
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: background 0.12s ease, border-color 0.12s ease;
}

.f13-modal-item:hover {
    background: var(--cx-surface-raised);
    border-color: var(--cx-border-strong);
}

.f13-modal-item-text { font-size: 0.8125rem; font-weight: 600; color: var(--cx-text); line-height: 1.4; }
.f13-modal-item-source { font-size: 0.6875rem; color: var(--cx-text-muted); margin-top: 0.25rem; }

/* —— Grid —— */
.f13-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }
.f13-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }

.f13-signoff {
    margin-top: 1.75rem;
    padding: 1.5rem 1.75rem;
    background: var(--cx-surface-raised);
    border-radius: var(--cx-radius);
    border: 1px solid var(--cx-border);
    box-shadow: var(--cx-shadow);
}

.f13-signoff .f13-field { margin-bottom: 0; }

.f13-matrix-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.f13-matrix-table { min-width: 920px; }

@media (max-width: 900px) {
    .f13-grid-2, .f13-grid-3 { grid-template-columns: 1fr; }
    .f13-form { padding: 1rem; }
    .f13-header { padding: 1.125rem 1.25rem; }
}

[x-cloak] { display: none !important; }
</style>
