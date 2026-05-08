<style>
/* Modern Premium Redesign for Department Head (Program Specification) */
:root {
    --pr: #4F46E5;
    --pr-h: #3730A3;
    --pr-l: #EEF2FF;
    --sc: #64748B;
    --su: #10B981;
    --su-l: #ECFDF5;
    --wa: #F59E0B;
    --wa-l: #FFFBEB;
    --da: #EF4444;
    --bg: #F8FAFC;
    --card: #FFFFFF;
    --tx: #1E293B;
    --tm: #64748B;
    --bd: #E2E8F0;
    --sh: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Header Section */
.f13-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 24px 32px;
    border-radius: 16px;
    border: 1px solid var(--bd);
    margin-bottom: 24px;
    box-shadow: var(--sh);
    position: relative;
    overflow: hidden;
}
.f13-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 6px;
    height: 100%;
    background: var(--pr);
}
.f13-header h2 { margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--tx); letter-spacing: -0.5px; }
.f13-header p { margin: 4px 0 0; color: var(--tm); font-size: 0.9rem; font-weight: 500; }

/* Badges */
.f13-badge {
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    letter-spacing: 0.5px;
}
.f13-badge.draft { background: #E2E8F0; color: #475569; }
.f13-badge.review { background: var(--wa-l); color: var(--wa); border: 1px solid #FEF3C7; }
.f13-badge.approved { background: var(--su-l); color: var(--su); border: 1px solid #A7F3D0; }

/* Info Grid */
.f13-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1.5rem;
    background: white;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid var(--bd);
    margin-bottom: 24px;
    box-shadow: var(--sh);
}
.f13-info .il { font-size: 0.7rem; color: var(--tm); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px; display: block; }
.f13-info .iv { font-size: 0.95rem; font-weight: 600; color: var(--tx); }

/* Modern Dark Tabs */
.f13-tabs {
    display: flex;
    gap: 4px;
    padding: 6px 6px 0;
    background: #1e293b;
    border-radius: 12px;
    margin-bottom: 24px;
    overflow-x: auto;
    border: 1px solid rgba(255,255,255,0.1);
}
.f13-tabs button {
    padding: 12px 20px;
    border: none;
    background: transparent;
    border-radius: 8px 8px 0 0;
    font-size: 0.8rem;
    font-weight: 600;
    color: #94a3b8;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.3s;
    position: relative;
}
.f13-tabs button:hover:not(.active) { color: #f8fafc; background: rgba(255,255,255,0.05); }
.f13-tabs button.active {
    background: #334155;
    color: white;
}
.f13-tabs button.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--pr);
}

/* Panel & Sections */
.f13-panel {
    background: white;
    border-radius: 16px;
    padding: 32px;
    border: 1px solid var(--bd);
    box-shadow: var(--sh);
    animation: fadeIn 0.4s ease-out;
}
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

.f13-panel h3 {
    margin: 0 0 24px;
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--tx);
    display: flex;
    align-items: center;
    gap: 12px;
}
.f13-panel h3::before { content: ''; width: 4px; height: 24px; background: var(--pr); border-radius: 10px; }

/* Form Controls */
.f13-fg { margin-bottom: 20px; }
.f13-fg label { display: block; font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
.f13-input, .f13-ta {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid var(--bd);
    border-radius: 10px;
    font-size: 0.9rem;
    color: var(--tx);
    background: #fdfdfd;
    transition: all 0.2s;
}
.f13-input:focus, .f13-ta:focus { outline: none; border-color: var(--pr); box-shadow: 0 0 0 4px var(--pr-l); background: white; }

/* Modern Table */
.f13-table { width: 100%; border-collapse: collapse; margin-top: 1rem; border-radius: 12px; overflow: hidden; border: 1px solid var(--bd); }
.f13-table th { background: #F8FAFC; padding: 14px 20px; text-align: left; font-size: 0.75rem; font-weight: 800; color: #64748B; text-transform: uppercase; border-bottom: 2px solid var(--bd); }
.f13-table td { padding: 14px 20px; border-bottom: 1px solid #F1F5F9; color: var(--tx); }
.f13-table tr:last-child td { border-bottom: none; }

/* Dynamic List & Buttons */
.f13-dyn-list .dyn-row, .f13-ilo-row { display: flex; gap: 10px; margin-bottom: 12px; align-items: center; }
.f13-btn {
    padding: 10px 24px;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}
.f13-btn-pr { background: var(--pr); color: white; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2); }
.f13-btn-pr:hover { background: var(--pr-h); transform: translateY(-1px); box-shadow: 0 6px 12px rgba(79, 70, 229, 0.3); }

.f13-btn-sm {
    background: var(--pr);
    color: white;
    padding: 10px 20px;
    font-size: 0.8rem;
    border: none;
    box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
}
.f13-btn-sm:hover { 
    background: var(--pr-h); 
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(79, 70, 229, 0.3);
}

.f13-btn-da {
    background: var(--da);
    color: white;
    width: 36px;
    height: 36px;
    padding: 0;
    justify-content: center;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
}
.f13-btn-da:hover { 
    background: #dc2626; 
    transform: scale(1.05);
}

.f13-btn-su { background: var(--su); color: white; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2); }
.f13-btn-su:hover { background: var(--su-dark); transform: translateY(-1px); box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3); }

.f13-btn-sc { 
    background: #334155; 
    color: white !important; 
    border: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
    padding: 10px 24px;
}
.f13-btn-sc:hover { 
    background: #475569; 
    transform: translateY(-1px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

/* Footer */
.f13-footer {
    position: sticky;
    bottom: 24px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(12px);
    padding: 16px 32px;
    border-radius: 16px;
    margin-top: 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 -10px 20px rgba(0,0,0,0.05);
    border: 1px solid var(--bd);
    z-index: 100;
}

.f13-alert { padding: 16px 24px; border-radius: 12px; margin-bottom: 24px; font-size: 0.9rem; font-weight: 600; border: 1px solid; }
.f13-alert.success { background: #ECFDF5; color: #065F46; border-color: #A7F3D0; }
.f13-section-hint { background: var(--pr-l); border: 1px solid #BFDBFE; padding: 16px; border-radius: 12px; font-size: 0.85rem; color: #1E40AF; margin-bottom: 20px; }

/* ILO Chips */
.mx-chip { padding: 4px 10px; border-radius: 4px; cursor: pointer; border: 1.5px solid #cbd5e1; font-size: .75rem; font-weight: 700; user-select: none; transition: all .15s; display: inline-block; background: #f8fafc; color: #475569; text-align: center; min-width: 24px; }
.mx-chip:hover { opacity: .85; transform: scale(1.05); }
.mx-chip.mx-on { color: #fff; }
.mx-chip.mx-blue.mx-on { background: #2563eb; border-color: #2563eb; }
.mx-chip.mx-green.mx-on { background: #059669; border-color: #059669; }
.mx-chip.mx-orange.mx-on { background: #d97706; border-color: #d97706; }
.mx-chip.mx-red.mx-on { background: #dc2626; border-color: #dc2626; }
</style>
