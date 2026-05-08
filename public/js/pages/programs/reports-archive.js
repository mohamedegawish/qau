/**
 * Reports Archive Page
 * صفحة أرشيف التقارير
 * View and manage historical program reports
 */

const ReportsArchive = {
    table: null,
    archiveData: [],
    programs: [],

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

        this.archiveData = [
            {
                id: 1,
                programId: 1,
                year: '2024-2025',
                reportType: 'annual',
                createdDate: '2025-01-15',
                createdBy: 'د. أحمد محمد',
                fileSize: '2.5 MB',
                downloads: 12
            },
            {
                id: 2,
                programId: 1,
                year: '2023-2024',
                reportType: 'annual',
                createdDate: '2024-01-10',
                createdBy: 'د. أحمد محمد',
                fileSize: '2.3 MB',
                downloads: 25
            },
            {
                id: 3,
                programId: 2,
                year: '2024-2025',
                reportType: 'annual',
                createdDate: '2025-01-12',
                createdBy: 'د. فاطمة علي',
                fileSize: '2.1 MB',
                downloads: 8
            },
            {
                id: 4,
                programId: 1,
                year: '2024-2025',
                reportType: 'semester',
                createdDate: '2024-12-20',
                createdBy: 'د. أحمد محمد',
                fileSize: '1.8 MB',
                downloads: 15
            }
        ];
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'أرشيف التقارير' : 'Reports Archive';
        const description = currentLang === 'ar'
            ? 'عرض وإدارة التقارير السابقة للبرامج الأكاديمية'
            : 'View and manage historical academic program reports';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="archive-filters">
                        <div class="filter-group">
                            <label>${currentLang === 'ar' ? 'البرنامج' : 'Program'}</label>
                            <select id="filter-program" class="form-control">
                                <option value="">${currentLang === 'ar' ? 'جميع البرامج' : 'All Programs'}</option>
                                ${this.programs.map(p => `
                                    <option value="${p.id}">${currentLang === 'ar' ? p.nameAr : p.nameEn}</option>
                                `).join('')}
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label>${currentLang === 'ar' ? 'نوع التقرير' : 'Report Type'}</label>
                            <select id="filter-type" class="form-control">
                                <option value="">${currentLang === 'ar' ? 'جميع الأنواع' : 'All Types'}</option>
                                <option value="annual">${currentLang === 'ar' ? 'سنوي' : 'Annual'}</option>
                                <option value="semester">${currentLang === 'ar' ? 'فصلي' : 'Semester'}</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label>${currentLang === 'ar' ? 'السنة' : 'Year'}</label>
                            <input type="text" id="filter-year" class="form-control" 
                                   placeholder="${currentLang === 'ar' ? 'مثال: 2024-2025' : 'Ex: 2024-2025'}">
                        </div>
                        
                        <div class="filter-actions">
                            <button class="btn btn-primary" id="apply-filters-btn">
                                ${currentLang === 'ar' ? 'بحث' : 'Search'}
                            </button>
                            <button class="btn btn-secondary" id="reset-filters-btn">
                                ${currentLang === 'ar' ? 'إعادة تعيين' : 'Reset'}
                            </button>
                        </div>
                    </div>
                    
                    <div id="archive-table"></div>
                </div>
            </div>
        `;

        this.attachStyles();
        this.renderTable();
    },

    attachStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .archive-filters {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 15px;
                margin-bottom: 25px;
                padding: 20px;
                background: #f8fafc;
                border-radius: 8px;
            }
            
            .filter-group label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
                color: #475569;
                font-size: 14px;
            }
            
            .filter-actions {
                display: flex;
                gap: 10px;
                align-items: flex-end;
            }
            
            .report-type-badge {
                display: inline-block;
                padding: 4px 12px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }
            
            .badge-annual {
                background-color: #dbeafe;
                color: #1e40af;
            }
            
            .badge-semester {
                background-color: #fef3c7;
                color: #92400e;
            }
        `;
        document.head.appendChild(style);
    },

    renderTable(filteredData = null) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const data = filteredData || this.archiveData;

        const tableData = data.map(report => {
            const program = this.programs.find(p => p.id === report.programId);
            const reportTypeText = report.reportType === 'annual'
                ? (currentLang === 'ar' ? 'سنوي' : 'Annual')
                : (currentLang === 'ar' ? 'فصلي' : 'Semester');

            const typeBadge = report.reportType === 'annual'
                ? `<span class="report-type-badge badge-annual">${reportTypeText}</span>`
                : `<span class="report-type-badge badge-semester">${reportTypeText}</span>`;

            return {
                ...report,
                programName: program ? (currentLang === 'ar' ? program.nameAr : program.nameEn) : '-',
                typeBadge
            };
        });

        this.table = new DataTable({
            containerId: 'archive-table',
            columns: [
                { key: 'year', headerAr: 'السنة الأكاديمية', headerEn: 'Academic Year', sortable: true },
                { key: 'programName', headerAr: 'البرنامج', headerEn: 'Program', sortable: true },
                { key: 'typeBadge', headerAr: 'النوع', headerEn: 'Type', sortable: false },
                { key: 'createdDate', headerAr: 'تاريخ الإنشاء', headerEn: 'Created Date', sortable: true },
                { key: 'createdBy', headerAr: 'أنشئ بواسطة', headerEn: 'Created By', sortable: true },
                { key: 'fileSize', headerAr: 'حجم الملف', headerEn: 'File Size', sortable: false },
                { key: 'downloads', headerAr: 'التحميلات', headerEn: 'Downloads', sortable: true }
            ],
            data: tableData,
            actions: ['view', 'delete'],
            pagination: true,
            pageSize: 10,
            searchable: true
        });
    },

    setupEventListeners() {
        const applyBtn = document.getElementById('apply-filters-btn');
        const resetBtn = document.getElementById('reset-filters-btn');

        applyBtn.addEventListener('click', () => this.applyFilters());
        resetBtn.addEventListener('click', () => this.resetFilters());

        document.addEventListener('datatable-action', (e) => {
            const { action, row } = e.detail;
            const originalRow = this.archiveData.find(r => r.id === row.id);

            if (!originalRow) return;

            switch (action) {
                case 'view':
                    this.viewReport(originalRow);
                    break;
                case 'delete':
                    this.deleteReport(originalRow);
                    break;
            }
        });
    },

    applyFilters() {
        const programId = document.getElementById('filter-program').value;
        const reportType = document.getElementById('filter-type').value;
        const year = document.getElementById('filter-year').value.trim();

        let filtered = this.archiveData;

        if (programId) {
            filtered = filtered.filter(r => r.programId == programId);
        }

        if (reportType) {
            filtered = filtered.filter(r => r.reportType === reportType);
        }

        if (year) {
            filtered = filtered.filter(r => r.year.includes(year));
        }

        this.renderTable(filtered);
    },

    resetFilters() {
        document.getElementById('filter-program').value = '';
        document.getElementById('filter-type').value = '';
        document.getElementById('filter-year').value = '';
        this.renderTable();
    },

    viewReport(report) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        Toast.info(currentLang === 'ar' ? 'جاري فتح التقرير...' : 'Opening report...');

        setTimeout(() => {
            Toast.success(currentLang === 'ar' ? 'تم فتح التقرير' : 'Report opened');
        }, 500);
    },

    deleteReport(report) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const confirmModal = new ConfirmModal({
            titleAr: 'تأكيد الحذف',
            titleEn: 'Confirm Delete',
            messageAr: `هل أنت متأكد من حذف تقرير ${report.year}؟`,
            messageEn: `Are you sure you want to delete the ${report.year} report?`,
            confirmText: currentLang === 'ar' ? 'حذف' : 'Delete',
            type: 'danger',
            onConfirm: () => {
                this.archiveData = this.archiveData.filter(r => r.id !== report.id);
                this.renderTable();
                Toast.success(currentLang === 'ar' ? 'تم حذف التقرير' : 'Report deleted');
            }
        });

        confirmModal.show();
    }
};

if (typeof window !== 'undefined') {
    window.ReportsArchive = ReportsArchive;
}
