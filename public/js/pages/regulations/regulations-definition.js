/**
 * Regulations Definition Page
 * صفحة تعريف اللوائح
 * CRUD operations for academic regulations
 */

const RegulationsDefinition = {
    table: null,
    currentData: [],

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
        this.currentData = [
            { id: 1, nameAr: 'لائحة 2020', nameEn: 'Regulation 2020', year: 2020, status: 'نشطة', statusEn: 'Active' },
            { id: 2, nameAr: 'لائحة 2021', nameEn: 'Regulation 2021', year: 2021, status: 'نشطة', statusEn: 'Active' },
            { id: 3, nameAr: 'لائحة 2022', nameEn: 'Regulation 2022', year: 2022, status: 'نشطة', statusEn: 'Active' },
            { id: 4, nameAr: 'لائحة 2023', nameEn: 'Regulation 2023', year: 2023, status: 'نشطة', statusEn: 'Active' },
            { id: 5, nameAr: 'لائحة 2024', nameEn: 'Regulation 2024', year: 2024, status: 'نشطة', statusEn: 'Active' }
        ];
    },

    renderPage() {
        const currentLang = getCurrentLang();
        const pageContent = document.getElementById('pageContent');

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${t('تعريف اللوائح', 'Regulations Definition')}</h2>
                    <p class="page-description">${t('إدارة اللوائح الدراسية', 'Manage academic regulations')}</p>
                </div>
                <button class="btn btn-primary" id="add-regulation-btn">
                    <span>+</span> ${t('إضافة لائحة', 'Add Regulation')}
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div id="regulations-table"></div>
                </div>
            </div>
        `;

        this.renderTable();
    },

    renderTable() {
        const currentLang = getCurrentLang();

        const columns = [
            { key: 'id', label: t('الرقم', 'ID'), sortable: true },
            { key: 'name', label: t('اسم اللائحة', 'Regulation Name'), sortable: true },
            { key: 'year', label: t('السنة', 'Year'), sortable: true },
            { key: 'status', label: t('الحالة', 'Status'), sortable: false },
            { key: 'actions', label: t('الإجراءات', 'Actions'), sortable: false }
        ];

        const data = this.currentData.map(reg => ({
            id: reg.id,
            name: currentLang === 'ar' ? reg.nameAr : reg.nameEn,
            year: reg.year,
            status: `<span class="status-badge status-success">${currentLang === 'ar' ? reg.status : reg.statusEn}</span>`,
            actions: ''
        }));

        this.table = new DataTable('regulations-table', {
            columns: columns,
            data: data,
            actions: ['edit', 'delete', 'view'],
            onEdit: (row, index) => this.handleEdit(index),
            onDelete: (row, index) => this.handleDelete(index),
            onView: (row, index) => this.handleView(index)
        });
    },

    setupEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('#add-regulation-btn')) {
                this.showAddModal();
            }
        });
    },

    showAddModal() {
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('إضافة لائحة جديدة', 'Add New Regulation'),
            content: `
                <form id="add-regulation-form">
                    <div class="form-group">
                        <label>${t('اسم اللائحة (عربي)', 'Regulation Name (Arabic)')}</label>
                        <input type="text" name="nameAr" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>${t('اسم اللائحة (إنجليزي)', 'Regulation Name (English)')}</label>
                        <input type="text" name="nameEn" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>${t('السنة', 'Year')}</label>
                        <input type="number" name="year" class="form-control" min="2000" max="2099" required>
                    </div>
                </form>
            `,
            size: 'medium',
            onConfirm: () => {
                console.log('🔍 onConfirm called for Add Regulation');
                const form = document.getElementById('add-regulation-form');
                console.log('📝 Form found:', !!form);

                if (form) {
                    const isValid = form.checkValidity();
                    console.log('✔️ Form valid:', isValid);

                    if (isValid) {
                        const formData = new FormData(form);
                        console.log('📊 Form data:', {
                            nameAr: formData.get('nameAr'),
                            nameEn: formData.get('nameEn'),
                            year: formData.get('year')
                        });

                        this.addRegulation({
                            nameAr: formData.get('nameAr'),
                            nameEn: formData.get('nameEn'),
                            year: parseInt(formData.get('year')),
                            status: 'نشطة',
                            statusEn: 'Active'
                        });
                        return true; // Close modal
                    } else {
                        console.log('❌ Form validation failed');
                        form.reportValidity();
                        return false; // Keep modal open
                    }
                } else {
                    console.error('❌ Form not found!');
                    return false;
                }
            }
        });

        modal.show();
    },

    addRegulation(data) {
        const newId = Math.max(...this.currentData.map(r => r.id)) + 1;
        this.currentData.push({ id: newId, ...data });
        this.renderTable();
        showToast(t('تم إضافة اللائحة بنجاح', 'Regulation added successfully'), 'success');
    },

    handleEdit(index) {
        const regulation = this.currentData[index];
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('تعديل اللائحة', 'Edit Regulation'),
            content: `
                <form id="edit-regulation-form">
                    <div class="form-group">
                        <label>${t('اسم اللائحة (عربي)', 'Regulation Name (Arabic)')}</label>
                        <input type="text" name="nameAr" class="form-control" value="${regulation.nameAr}" required>
                    </div>
                    <div class="form-group">
                        <label>${t('اسم اللائحة (إنجليزي)', 'Regulation Name (English)')}</label>
                        <input type="text" name="nameEn" class="form-control" value="${regulation.nameEn}" required>
                    </div>
                    <div class="form-group">
                        <label>${t('السنة', 'Year')}</label>
                        <input type="number" name="year" class="form-control" value="${regulation.year}" min="2000" max="2099" required>
                    </div>
                </form>
            `,
            size: 'medium',
            onConfirm: () => {
                const form = document.getElementById('edit-regulation-form');
                if (form.checkValidity()) {
                    const formData = new FormData(form);
                    this.currentData[index] = {
                        ...regulation,
                        nameAr: formData.get('nameAr'),
                        nameEn: formData.get('nameEn'),
                        year: parseInt(formData.get('year'))
                    };
                    this.renderTable();
                    showToast(t('تم تحديث اللائحة بنجاح', 'Regulation updated successfully'), 'success');
                    return true;
                }
                return false;
            }
        });

        modal.show();
    },

    handleDelete(index) {
        const regulation = this.currentData[index];
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('حذف اللائحة', 'Delete Regulation'),
            content: `
                <p>${t('هل أنت متأكد من حذف اللائحة:', 'Are you sure you want to delete the regulation:')}</p>
                <p><strong>${currentLang === 'ar' ? regulation.nameAr : regulation.nameEn}</strong></p>
            `,
            size: 'small',
            type: 'danger',
            onConfirm: () => {
                this.currentData.splice(index, 1);
                this.renderTable();
                showToast(t('تم حذف اللائحة بنجاح', 'Regulation deleted successfully'), 'success');
                return true;
            }
        });

        modal.show();
    },

    handleView(index) {
        const regulation = this.currentData[index];
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('تفاصيل اللائحة', 'Regulation Details'),
            content: `
                <div class="details-view">
                    <div class="detail-row">
                        <span class="detail-label">${t('الرقم:', 'ID:')}</span>
                        <span class="detail-value">${regulation.id}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('الاسم (عربي):', 'Name (Arabic):')}</span>
                        <span class="detail-value">${regulation.nameAr}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('الاسم (إنجليزي):', 'Name (English):')}</span>
                        <span class="detail-value">${regulation.nameEn}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('السنة:', 'Year:')}</span>
                        <span class="detail-value">${regulation.year}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('الحالة:', 'Status:')}</span>
                        <span class="detail-value"><span class="status-badge status-success">${currentLang === 'ar' ? regulation.status : regulation.statusEn}</span></span>
                    </div>
                </div>
                <style>
                    .details-view { padding: 10px 0; }
                    .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
                    .detail-row:last-child { border-bottom: none; }
                    .detail-label { font-weight: 600; color: #64748b; }
                    .detail-value { color: #1e293b; }
                </style>
            `,
            size: 'medium',
            showCancel: false,
            confirmText: t('إغلاق', 'Close')
        });

        modal.show();
    }
};

// Initialize when page loads
if (typeof window.pageHandlers !== 'undefined') {
    window.pageHandlers['regulations-definition'] = RegulationsDefinition;
}
