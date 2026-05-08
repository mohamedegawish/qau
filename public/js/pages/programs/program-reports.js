/**
 * Program Reports Page
 * صفحة تقارير البرامج
 * View and generate program reports with statistics
 */

const ProgramReports = {
    programs: [],
    reports: [],

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();
    },

    loadSampleData() {
        this.programs = [
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science' },
            { id: 2, code: 'IS', nameAr: 'نظم المعلومات', nameEn: 'Information Systems' }
        ];

        this.reports = [
            {
                id: 1,
                programId: 1,
                year: '2024-2025',
                status: 'completed',
                ilosAchieved: 85,
                studentsCount: 120,
                coursesCount: 32,
                generatedDate: '2025-01-15'
            },
            {
                id: 2,
                programId: 1,
                year: '2023-2024',
                status: 'completed',
                ilosAchieved: 82,
                studentsCount: 115,
                coursesCount: 30,
                generatedDate: '2024-01-10'
            }
        ];
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'تقارير البرامج' : 'Program Reports';
        const description = currentLang === 'ar'
            ? 'عرض وإنشاء تقارير البرامج الأكاديمية مع الإحصائيات'
            : 'View and generate program reports with statistics';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
                <button class="btn btn-primary" id="generate-report-btn">
                    <span></span> ${currentLang === 'ar' ? 'إنشاء تقرير جديد' : 'Generate New Report'}
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div id="reports-table"></div>
                </div>
            </div>
        `;

        this.renderTable();
    },

    renderTable() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const tableData = this.reports.map(report => {
            const program = this.programs.find(p => p.id === report.programId);
            const statusText = report.status === 'completed'
                ? (currentLang === 'ar' ? 'مكتمل' : 'Completed')
                : (currentLang === 'ar' ? 'قيد الإعداد' : 'In Progress');

            const statusBadge = report.status === 'completed'
                ? `<span class="badge badge-success">${statusText}</span>`
                : `<span class="badge badge-warning">${statusText}</span>`;

            return {
                ...report,
                programName: program ? (currentLang === 'ar' ? program.nameAr : program.nameEn) : '-',
                statusBadge,
                ilosText: `${report.ilosAchieved}%`
            };
        });

        const table = new DataTable({
            containerId: 'reports-table',
            columns: [
                { key: 'year', headerAr: 'السنة الأكاديمية', headerEn: 'Academic Year', sortable: true },
                { key: 'programName', headerAr: 'البرنامج', headerEn: 'Program', sortable: true },
                { key: 'ilosText', headerAr: 'نسبة تحقق النواتج', headerEn: 'ILOs Achievement', sortable: true },
                { key: 'studentsCount', headerAr: 'عدد الطلاب', headerEn: 'Students', sortable: true },
                { key: 'statusBadge', headerAr: 'الحالة', headerEn: 'Status', sortable: false },
                { key: 'generatedDate', headerAr: 'تاريخ الإنشاء', headerEn: 'Generated Date', sortable: true }
            ],
            data: tableData,
            actions: ['view'],
            pagination: true,
            pageSize: 10,
            searchable: true
        });

        this.attachBadgeStyles();
    },

    attachBadgeStyles() {
        if (document.getElementById('badge-styles')) return;

        const style = document.createElement('style');
        style.id = 'badge-styles';
        style.textContent = `
            .badge {
                display: inline-block;
                padding: 4px 12px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }
            
            .badge-success {
                background-color: #d1fae5;
                color: #065f46;
            }
            
            .badge-warning {
                background-color: #fef3c7;
                color: #92400e;
            }
        `;
        document.head.appendChild(style);
    },

    setupEventListeners() {
        const generateBtn = document.getElementById('generate-report-btn');
        if (generateBtn) {
            generateBtn.addEventListener('click', () => this.showGenerateModal());
        }

        document.addEventListener('datatable-action', (e) => {
            const { action, row } = e.detail;
            const originalRow = this.reports.find(r => r.year === row.year);

            if (action === 'view' && originalRow) {
                this.viewReport(originalRow);
            }
        });
    },

    showGenerateModal() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const modal = new Modal({
            titleAr: 'إنشاء تقرير برنامج',
            titleEn: 'Generate Program Report',
            fields: [
                {
                    name: 'programId',
                    labelAr: 'البرنامج',
                    labelEn: 'Program',
                    type: 'select',
                    options: this.programs.map(p => ({
                        value: p.id,
                        labelAr: p.nameAr,
                        labelEn: p.nameEn
                    })),
                    required: true
                },
                {
                    name: 'year',
                    labelAr: 'السنة الأكاديمية',
                    labelEn: 'Academic Year',
                    type: 'text',
                    placeholderAr: 'مثال: 2024-2025',
                    placeholderEn: 'Ex: 2024-2025',
                    required: true
                }
            ],
            onSubmit: (data) => {
                this.generateReport(data);
            }
        });

        modal.show();
    },

    generateReport(data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        Toast.info(currentLang === 'ar' ? 'جاري إنشاء التقرير...' : 'Generating report...');

        setTimeout(() => {
            Toast.success(currentLang === 'ar' ? 'تم إنشاء التقرير بنجاح' : 'Report generated successfully');
            this.renderTable();
        }, 1500);
    },

    viewReport(report) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const program = this.programs.find(p => p.id === report.programId);

        const reportHTML = `
            <div class="report-preview">
                <div class="report-header">
                    <h3>${currentLang === 'ar' ? 'تقرير البرنامج الأكاديمي' : 'Academic Program Report'}</h3>
                    <p><strong>${currentLang === 'ar' ? 'البرنامج:' : 'Program:'}</strong> ${currentLang === 'ar' ? program.nameAr : program.nameEn}</p>
                    <p><strong>${currentLang === 'ar' ? 'السنة الأكاديمية:' : 'Academic Year:'}</strong> ${report.year}</p>
                </div>
                
                <div class="report-stats">
                    <div class="stat-card">
                        <div class="stat-value">${report.ilosAchieved}%</div>
                        <div class="stat-label">${currentLang === 'ar' ? 'نسبة تحقق النواتج' : 'ILOs Achievement'}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">${report.studentsCount}</div>
                        <div class="stat-label">${currentLang === 'ar' ? 'عدد الطلاب' : 'Students Count'}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">${report.coursesCount}</div>
                        <div class="stat-label">${currentLang === 'ar' ? 'عدد المقررات' : 'Courses Count'}</div>
                    </div>
                </div>
                
                <div class="report-actions">
                    <button class="btn btn-primary" onclick="alert('Download PDF')">
                        ${currentLang === 'ar' ? 'تحميل PDF' : 'Download PDF'}
                    </button>
                    <button class="btn btn-secondary" onclick="alert('Print')">
                        ${currentLang === 'ar' ? 'طباعة' : 'Print'}
                    </button>
                </div>
            </div>
            
            <style>
                .report-preview {
                    padding: 20px;
                }
                .report-header {
                    text-align: center;
                    margin-bottom: 30px;
                    padding-bottom: 20px;
                    border-bottom: 2px solid #e2e8f0;
                }
                .report-header h3 {
                    color: #3E5879;
                    margin-bottom: 15px;
                }
                .report-stats {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 20px;
                    margin-bottom: 30px;
                }
                .stat-card {
                    background: #f8fafc;
                    padding: 20px;
                    border-radius: 8px;
                    text-align: center;
                }
                .stat-value {
                    font-size: 32px;
                    font-weight: bold;
                    color: #3E5879;
                    margin-bottom: 8px;
                }
                .stat-label {
                    color: #64748b;
                    font-size: 14px;
                }
                .report-actions {
                    display: flex;
                    gap: 10px;
                    justify-content: center;
                }
            </style>
        `;

        const modal = new Modal({
            titleAr: 'عرض التقرير',
            titleEn: 'View Report',
            fields: [],
            size: 'large'
        });

        modal.renderFields = () => reportHTML;
        modal.show();

        setTimeout(() => {
            const submitBtn = document.querySelector('.modal-submit');
            if (submitBtn) submitBtn.style.display = 'none';
        }, 50);
    }
};

if (typeof window !== 'undefined') {
    window.ProgramReports = ProgramReports;
}
