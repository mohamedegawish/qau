/**
 * Export Reports Page - REDESIGNED
 * صفحة تصدير تقارير البرامج
 * Simple form-based export with professional design
 */

const ExportReports = {
    programs: [],

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();

        // Listen for language changes
        document.addEventListener('languageChanged', () => {
            this.renderPage();
        });
    },

    loadSampleData() {
        this.programs = [
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science' },
            { id: 2, code: 'IS', nameAr: 'نظم المعلومات', nameEn: 'Information Systems' },
            { id: 3, code: 'AI', nameAr: 'الذكاء الاصطناعي', nameEn: 'Artificial Intelligence' },
            { id: 4, code: 'SE', nameAr: 'هندسة البرمجيات', nameEn: 'Software Engineering' },
            { id: 5, code: 'IT', nameAr: 'تقنية المعلومات', nameEn: 'Information Technology' }
        ];
    },

    renderPage() {
        const currentLang = getCurrentLang();
        const pageContent = document.getElementById('pageContent');

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${t('تصدير تقارير البرامج', 'Export Program Reports')}</h2>
                    <p class="page-description">${t('تصدير التقارير بصيغ متعددة (PDF, Excel, Word, CSV)', 'Export reports in multiple formats (PDF, Excel, Word, CSV)')}</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <form id="export-form" class="export-form">
                        <!-- Program Selection -->
                        <div class="form-section">
                            <h3 class="section-title">${t('اختيار البرنامج', 'Select Program')}</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">${t('البرنامج', 'Program')} <span class="required">*</span></label>
                                    <select name="programId" class="form-control" required>
                                        <option value="">${t('اختر برنامج...', 'Select a program...')}</option>
                                        ${this.programs.map(p => `
                                            <option value="${p.id}">${currentLang === 'ar' ? p.nameAr : p.nameEn} (${p.code})</option>
                                        `).join('')}
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">${t('السنة الأكاديمية', 'Academic Year')} <span class="required">*</span></label>
                                    <input type="text" name="year" class="form-control" 
                                           placeholder="${t('مثال: 2024-2025', 'Ex: 2024-2025')}" 
                                           value="2024-2025" required>
                                </div>
                            </div>
                        </div>

                        <!-- Format Selection -->
                        <div class="form-section">
                            <h3 class="section-title">${t('صيغة التصدير', 'Export Format')}</h3>
                            <div class="format-grid">
                                <label class="format-option">
                                    <input type="radio" name="format" value="pdf" checked>
                                    <div class="format-card">
                                        <div class="format-icon pdf-icon">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                                <polyline points="10 9 9 9 8 9"></polyline>
                                            </svg>
                                        </div>
                                        <div class="format-name">PDF</div>
                                        <div class="format-desc">${t('ملف PDF للطباعة', 'PDF file for printing')}</div>
                                    </div>
                                </label>

                                <label class="format-option">
                                    <input type="radio" name="format" value="excel">
                                    <div class="format-card">
                                        <div class="format-icon excel-icon">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="8" y1="13" x2="16" y2="13"></line>
                                                <line x1="8" y1="17" x2="16" y2="17"></line>
                                                <line x1="8" y1="9" x2="16" y2="9"></line>
                                            </svg>
                                        </div>
                                        <div class="format-name">Excel</div>
                                        <div class="format-desc">${t('جداول بيانات', 'Spreadsheet data')}</div>
                                    </div>
                                </label>

                                <label class="format-option">
                                    <input type="radio" name="format" value="word">
                                    <div class="format-card">
                                        <div class="format-icon word-icon">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="12" y1="18" x2="12" y2="12"></line>
                                                <line x1="9" y1="15" x2="15" y2="15"></line>
                                            </svg>
                                        </div>
                                        <div class="format-name">Word</div>
                                        <div class="format-desc">${t('مستند قابل للتعديل', 'Editable document')}</div>
                                    </div>
                                </label>

                                <label class="format-option">
                                    <input type="radio" name="format" value="csv">
                                    <div class="format-card">
                                        <div class="format-icon csv-icon">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="8" y1="13" x2="8" y2="13"></line>
                                                <line x1="12" y1="13" x2="12" y2="13"></line>
                                                <line x1="16" y1="13" x2="16" y2="13"></line>
                                            </svg>
                                        </div>
                                        <div class="format-name">CSV</div>
                                        <div class="format-desc">${t('بيانات منفصلة بفواصل', 'Comma-separated values')}</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Additional Options -->
                        <div class="form-section">
                            <h3 class="section-title">${t('خيارات إضافية', 'Additional Options')}</h3>
                            <div class="options-grid">
                                <label class="checkbox-option">
                                    <input type="checkbox" name="includeCharts" checked>
                                    <span class="checkmark"></span>
                                    <span class="option-text">${t('تضمين الرسوم البيانية', 'Include charts')}</span>
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="includeMatrix" checked>
                                    <span class="checkmark"></span>
                                    <span class="option-text">${t('تضمين مصفوفة المهارات', 'Include skills matrix')}</span>
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="includeStats" checked>
                                    <span class="checkmark"></span>
                                    <span class="option-text">${t('تضمين الإحصائيات', 'Include statistics')}</span>
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="includeLearningOutcomes">
                                    <span class="checkmark"></span>
                                    <span class="option-text">${t('تضمين نواتج التعلم', 'Include learning outcomes')}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                ${t('تصدير التقرير', 'Export Report')}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        `;

        this.attachStyles();
    },

    attachStyles() {
        if (document.getElementById('export-reports-styles')) return;

        const style = document.createElement('style');
        style.id = 'export-reports-styles';
        style.textContent = `
            .export-form {
                max-width: 900px;
                margin: 0 auto;
            }

            .form-section {
                margin-bottom: 40px;
                padding-bottom: 30px;
                border-bottom: 1px solid #e2e8f0;
            }

            .form-section:last-of-type {
                border-bottom: none;
            }

            .section-title {
                font-size: 18px;
                font-weight: 600;
                color: #1e293b;
                margin-bottom: 20px;
            }

            .form-row {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }

            .form-group {
                margin-bottom: 0;
            }

            .form-label {
                display: block;
                font-size: 14px;
                font-weight: 500;
                color: #334155;
                margin-bottom: 8px;
            }

            .required {
                color: #ef4444;
                margin-left: 4px;
            }

            body.rtl .required {
                margin-left: 0;
                margin-right: 4px;
            }

            .format-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 16px;
            }

            .format-option {
                cursor: pointer;
                position: relative;
            }

            .format-option input[type="radio"] {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .format-card {
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                padding: 24px 16px;
                text-align: center;
                transition: all 0.3s;
                background: white;
                height: 100%;
            }

            .format-option:hover .format-card {
                border-color: #213555;
                box-shadow: 0 4px 12px rgba(33, 53, 85, 0.1);
                transform: translateY(-2px);
            }

            .format-option input[type="radio"]:checked + .format-card {
                border-color: #213555;
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                box-shadow: 0 4px 12px rgba(33, 53, 85, 0.15);
            }

            .format-icon {
                width: 64px;
                height: 64px;
                margin: 0 auto 16px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s;
            }

            .pdf-icon {
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: white;
            }

            .excel-icon {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
            }

            .word-icon {
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                color: white;
            }

            .csv-icon {
                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                color: white;
            }

            .format-name {
                font-size: 16px;
                font-weight: 600;
                color: #1e293b;
                margin-bottom: 6px;
            }

            .format-desc {
                font-size: 13px;
                color: #64748b;
            }

            .options-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 16px;
            }

            .checkbox-option {
                display: flex;
                align-items: center;
                padding: 12px 16px;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                cursor: pointer;
                transition: all 0.2s;
                background: white;
            }

            .checkbox-option:hover {
                border-color: #213555;
                background: #f8fafc;
            }

            .checkbox-option input[type="checkbox"] {
                width: 20px;
                height: 20px;
                margin-right: 12px;
                cursor: pointer;
                accent-color: #213555;
            }

            body.rtl .checkbox-option input[type="checkbox"] {
                margin-right: 0;
                margin-left: 12px;
            }

            .option-text {
                font-size: 14px;
                color: #334155;
                user-select: none;
            }

            .form-actions {
                margin-top: 40px;
                text-align: center;
            }

            .btn-lg {
                padding: 14px 40px;
                font-size: 16px;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 10px;
            }

            @media (max-width: 768px) {
                .format-grid {
                    grid-template-columns: 1fr 1fr;
                }

                .options-grid {
                    grid-template-columns: 1fr;
                }

                .btn-lg {
                    width: 100%;
                    justify-content: center;
                }
            }
        `;

        document.head.appendChild(style);
    },

    setupEventListeners() {
        const form = document.getElementById('export-form');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.exportReport(new FormData(form));
        });
    },

    exportReport(formData) {
        const currentLang = getCurrentLang();
        const format = formData.get('format');
        const programId = formData.get('programId');
        const year = formData.get('year');

        const program = this.programs.find(p => p.id == programId);
        const programName = currentLang === 'ar' ? program.nameAr : program.nameEn;

        showToast(
            currentLang === 'ar'
                ? `جاري تصدير التقرير بصيغة ${format.toUpperCase()}...`
                : `Exporting report as ${format.toUpperCase()}...`,
            'info'
        );

        setTimeout(() => {
            showToast(
                currentLang === 'ar'
                    ? `تم تصدير تقرير ${programName} بنجاح`
                    : `${programName} report exported successfully`,
                'success'
            );
        }, 2000);
    }
};

if (typeof window !== 'undefined') {
    window.ExportReports = ExportReports;
}
