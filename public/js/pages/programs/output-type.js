/**
 * Output Type Page
 * صفحة تحديد نوع النواتج
 * Manage learning outcome types (Knowledge, Cognitive, Professional, General)
 */

const OutputType = {
    table: null,
    currentData: [],

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();
    },

    loadSampleData() {
        // Sample data - will be replaced with API calls
        this.currentData = [
            {
                id: 1,
                code: 'K',
                nameAr: 'معرفية',
                nameEn: 'Knowledge',
                descriptionAr: 'المعارف والمفاهيم الأساسية',
                descriptionEn: 'Basic knowledge and concepts',
                color: '#3b82f6'
            },
            {
                id: 2,
                code: 'C',
                nameAr: 'مهارية',
                nameEn: 'Cognitive Skills',
                descriptionAr: 'المهارات الذهنية والتحليلية',
                descriptionEn: 'Mental and analytical skills',
                color: '#10b981'
            },
            {
                id: 3,
                code: 'P',
                nameAr: 'مهنية',
                nameEn: 'Professional Skills',
                descriptionAr: 'المهارات المهنية والعملية',
                descriptionEn: 'Professional and practical skills',
                color: '#f59e0b'
            },
            {
                id: 4,
                code: 'G',
                nameAr: 'عامة',
                nameEn: 'General Skills',
                descriptionAr: 'المهارات العامة والقابلة للنقل',
                descriptionEn: 'General and transferable skills',
                color: '#8b5cf6'
            }
        ];
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'تحديد نوع النواتج' : 'Output Type Definition';
        const description = currentLang === 'ar'
            ? 'إدارة أنواع نواتج التعلم المستهدفة (معرفية، مهارية، مهنية، عامة)'
            : 'Manage learning outcome types (Knowledge, Cognitive, Professional, General)';
        const addBtnText = currentLang === 'ar' ? 'إضافة نوع جديد' : 'Add New Type';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
                <button class="btn btn-primary" id="add-output-type-btn">
                    <span></span> ${addBtnText}
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div id="output-types-table"></div>
                </div>
            </div>
        `;

        this.renderTable();
    },

    renderTable() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        // Transform data to include color badge
        const tableData = this.currentData.map(item => ({
            ...item,
            colorBadge: `<span class="color-badge" style="background-color: ${item.color}"></span>`
        }));

        this.table = new DataTable({
            containerId: 'output-types-table',
            columns: [
                { key: 'code', headerAr: 'الكود', headerEn: 'Code', sortable: true },
                { key: currentLang === 'ar' ? 'nameAr' : 'nameEn', headerAr: 'النوع', headerEn: 'Type', sortable: true },
                { key: currentLang === 'ar' ? 'descriptionAr' : 'descriptionEn', headerAr: 'الوصف', headerEn: 'Description', sortable: false },
                { key: 'colorBadge', headerAr: 'اللون', headerEn: 'Color', sortable: false }
            ],
            data: tableData,
            actions: ['edit', 'delete', 'view'],
            pagination: true,
            pageSize: 10,
            searchable: true
        });
    },

    setupEventListeners() {
        // Add button
        const addBtn = document.getElementById('add-output-type-btn');
        if (addBtn) {
            addBtn.addEventListener('click', () => this.showAddModal());
        }

        // Table actions
        document.addEventListener('datatable-action', (e) => {
            const { action, row } = e.detail;

            // Find original data (without colorBadge)
            const originalRow = this.currentData.find(item => item.code === row.code);
            if (!originalRow) return;

            switch (action) {
                case 'edit':
                    this.showEditModal(originalRow);
                    break;
                case 'delete':
                    this.showDeleteConfirm(originalRow);
                    break;
                case 'view':
                    this.showViewModal(originalRow);
                    break;
            }
        });
    },

    showAddModal() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const modal = new Modal({
            titleAr: 'إضافة نوع ناتج جديد',
            titleEn: 'Add New Output Type',
            fields: [
                {
                    name: 'code',
                    labelAr: 'الكود',
                    labelEn: 'Code',
                    type: 'text',
                    placeholderAr: 'مثال: K',
                    placeholderEn: 'Ex: K',
                    required: true
                },
                {
                    name: 'nameAr',
                    labelAr: 'الاسم (عربي)',
                    labelEn: 'Name (Arabic)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'nameEn',
                    labelAr: 'الاسم (إنجليزي)',
                    labelEn: 'Name (English)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'descriptionAr',
                    labelAr: 'الوصف (عربي)',
                    labelEn: 'Description (Arabic)',
                    type: 'textarea',
                    rows: 3
                },
                {
                    name: 'descriptionEn',
                    labelAr: 'الوصف (إنجليزي)',
                    labelEn: 'Description (English)',
                    type: 'textarea',
                    rows: 3
                },
                {
                    name: 'color',
                    labelAr: 'اللون',
                    labelEn: 'Color',
                    type: 'select',
                    options: [
                        { value: '#3b82f6', labelAr: 'أزرق', labelEn: 'Blue' },
                        { value: '#10b981', labelAr: 'أخضر', labelEn: 'Green' },
                        { value: '#f59e0b', labelAr: 'برتقالي', labelEn: 'Orange' },
                        { value: '#8b5cf6', labelAr: 'بنفسجي', labelEn: 'Purple' },
                        { value: '#ef4444', labelAr: 'أحمر', labelEn: 'Red' },
                        { value: '#06b6d4', labelAr: 'سماوي', labelEn: 'Cyan' }
                    ],
                    required: true
                }
            ],
            onSubmit: (data) => {
                this.addOutputType(data);
            }
        });

        modal.show();
    },

    showEditModal(row) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const modal = new Modal({
            titleAr: 'تعديل نوع الناتج',
            titleEn: 'Edit Output Type',
            fields: [
                {
                    name: 'code',
                    labelAr: 'الكود',
                    labelEn: 'Code',
                    type: 'text',
                    required: true
                },
                {
                    name: 'nameAr',
                    labelAr: 'الاسم (عربي)',
                    labelEn: 'Name (Arabic)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'nameEn',
                    labelAr: 'الاسم (إنجليزي)',
                    labelEn: 'Name (English)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'descriptionAr',
                    labelAr: 'الوصف (عربي)',
                    labelEn: 'Description (Arabic)',
                    type: 'textarea',
                    rows: 3
                },
                {
                    name: 'descriptionEn',
                    labelAr: 'الوصف (إنجليزي)',
                    labelEn: 'Description (English)',
                    type: 'textarea',
                    rows: 3
                },
                {
                    name: 'color',
                    labelAr: 'اللون',
                    labelEn: 'Color',
                    type: 'select',
                    options: [
                        { value: '#3b82f6', labelAr: 'أزرق', labelEn: 'Blue' },
                        { value: '#10b981', labelAr: 'أخضر', labelEn: 'Green' },
                        { value: '#f59e0b', labelAr: 'برتقالي', labelEn: 'Orange' },
                        { value: '#8b5cf6', labelAr: 'بنفسجي', labelEn: 'Purple' },
                        { value: '#ef4444', labelAr: 'أحمر', labelEn: 'Red' },
                        { value: '#06b6d4', labelAr: 'سماوي', labelEn: 'Cyan' }
                    ],
                    required: true
                }
            ],
            data: row,
            submitText: currentLang === 'ar' ? 'تحديث' : 'Update',
            onSubmit: (data) => {
                this.updateOutputType(row.id, data);
            }
        });

        modal.show();
    },

    showViewModal(row) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const details = `
            <div class="view-details">
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الكود:' : 'Code:'}</strong>
                    <span>${row.code}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الاسم (عربي):' : 'Name (Arabic):'}</strong>
                    <span>${row.nameAr}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الاسم (إنجليزي):' : 'Name (English):'}</strong>
                    <span>${row.nameEn}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الوصف (عربي):' : 'Description (Arabic):'}</strong>
                    <span>${row.descriptionAr || '-'}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الوصف (إنجليزي):' : 'Description (English):'}</strong>
                    <span>${row.descriptionEn || '-'}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'اللون:' : 'Color:'}</strong>
                    <span class="color-badge" style="background-color: ${row.color}; width: 50px; height: 25px; display: inline-block; border-radius: 4px;"></span>
                </div>
            </div>
        `;

        const modal = new Modal({
            titleAr: 'تفاصيل نوع الناتج',
            titleEn: 'Output Type Details',
            fields: [],
            size: 'medium'
        });

        modal.renderFields = () => details;
        modal.show();

        setTimeout(() => {
            const submitBtn = document.querySelector('.modal-submit');
            if (submitBtn) submitBtn.style.display = 'none';
        }, 50);
    },

    showDeleteConfirm(row) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const confirmModal = new ConfirmModal({
            titleAr: 'تأكيد الحذف',
            titleEn: 'Confirm Delete',
            messageAr: `هل أنت متأكد من حذف نوع الناتج "${row.nameAr}"؟`,
            messageEn: `Are you sure you want to delete the output type "${row.nameEn}"?`,
            confirmText: currentLang === 'ar' ? 'حذف' : 'Delete',
            type: 'danger',
            onConfirm: () => {
                this.deleteOutputType(row.id);
            }
        });

        confirmModal.show();
    },

    addOutputType(data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const newId = Math.max(...this.currentData.map(p => p.id)) + 1;
        const newType = { id: newId, ...data };

        this.currentData.push(newType);
        this.renderTable();

        Toast.success(
            currentLang === 'ar' ? 'تم إضافة نوع الناتج بنجاح' : 'Output type added successfully'
        );
    },

    updateOutputType(id, data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const index = this.currentData.findIndex(p => p.id === id);
        if (index !== -1) {
            this.currentData[index] = { ...this.currentData[index], ...data };
            this.renderTable();

            Toast.success(
                currentLang === 'ar' ? 'تم تحديث نوع الناتج بنجاح' : 'Output type updated successfully'
            );
        }
    },

    deleteOutputType(id) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        this.currentData = this.currentData.filter(p => p.id !== id);
        this.renderTable();

        Toast.success(
            currentLang === 'ar' ? 'تم حذف نوع الناتج بنجاح' : 'Output type deleted successfully'
        );
    }
};

// Initialize when page is loaded
if (typeof window !== 'undefined') {
    window.OutputType = OutputType;
}
