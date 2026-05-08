/**
 * Program Definition Page
 * صفحة تعريف البرامج الأكاديمية
 * CRUD operations for academic programs
 */

const ProgramDefinition = {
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
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science', department: 'Computer Science', coordinator: 'Dr. Ahmed Ali' },
            { id: 2, code: 'IS', nameAr: 'نظم المعلومات', nameEn: 'Information Systems', department: 'Information Systems', coordinator: 'Dr. Sara Mohamed' },
            { id: 3, code: 'AI', nameAr: 'الذكاء الاصطناعي', nameEn: 'Artificial Intelligence', department: 'AI', coordinator: 'Dr. Omar Hassan' },
            { id: 4, code: 'SE', nameAr: 'هندسة البرمجيات', nameEn: 'Software Engineering', department: 'Computer Science', coordinator: 'Dr. Fatima Ibrahim' },
            { id: 5, code: 'DS', nameAr: 'علوم البيانات', nameEn: 'Data Science', department: 'AI', coordinator: 'Dr. Khaled Nasser' }
        ];
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'تعريف البرامج' : 'Program Definition';
        const description = currentLang === 'ar'
            ? 'إدارة وتعريف البرامج الأكاديمية في الكلية'
            : 'Manage and define academic programs in the faculty';
        const addBtnText = currentLang === 'ar' ? 'إضافة برنامج جديد' : 'Add New Program';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
                <button class="btn btn-primary" id="add-program-btn">
                    <span></span> ${addBtnText}
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div id="programs-table"></div>
                </div>
            </div>
        `;

        this.renderTable();
    },

    renderTable() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        this.table = new DataTable({
            containerId: 'programs-table',
            columns: [
                { key: 'code', headerAr: 'الكود', headerEn: 'Code', sortable: true },
                { key: currentLang === 'ar' ? 'nameAr' : 'nameEn', headerAr: 'البرنامج', headerEn: 'Program', sortable: true },
                { key: 'department', headerAr: 'القسم', headerEn: 'Department', sortable: true },
                { key: 'coordinator', headerAr: 'المنسق', headerEn: 'Coordinator', sortable: true }
            ],
            data: this.currentData,
            actions: ['edit', 'delete', 'view'],
            pagination: true,
            pageSize: 10,
            searchable: true
        });
    },

    setupEventListeners() {
        // Add button
        const addBtn = document.getElementById('add-program-btn');
        if (addBtn) {
            addBtn.addEventListener('click', () => this.showAddModal());
        }

        // Table actions
        document.addEventListener('datatable-action', (e) => {
            const { action, row } = e.detail;

            switch (action) {
                case 'edit':
                    this.showEditModal(row);
                    break;
                case 'delete':
                    this.showDeleteConfirm(row);
                    break;
                case 'view':
                    this.showViewModal(row);
                    break;
            }
        });
    },

    showAddModal() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const modal = new Modal({
            titleAr: 'إضافة برنامج جديد',
            titleEn: 'Add New Program',
            fields: [
                {
                    name: 'code',
                    labelAr: 'كود البرنامج',
                    labelEn: 'Program Code',
                    type: 'text',
                    placeholderAr: 'مثال: CS',
                    placeholderEn: 'Ex: CS',
                    required: true
                },
                {
                    name: 'nameAr',
                    labelAr: 'اسم البرنامج (عربي)',
                    labelEn: 'Program Name (Arabic)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'nameEn',
                    labelAr: 'اسم البرنامج (إنجليزي)',
                    labelEn: 'Program Name (English)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'department',
                    labelAr: 'القسم العلمي',
                    labelEn: 'Department',
                    type: 'select',
                    options: ['Computer Science', 'Information Systems', 'AI'],
                    required: true
                },
                {
                    name: 'coordinator',
                    labelAr: 'منسق البرنامج',
                    labelEn: 'Program Coordinator',
                    type: 'text'
                }
            ],
            onSubmit: (data) => {
                this.addProgram(data);
            }
        });

        modal.show();
    },

    showEditModal(row) {
        const modal = new Modal({
            titleAr: 'تعديل البرنامج',
            titleEn: 'Edit Program',
            fields: [
                {
                    name: 'code',
                    labelAr: 'كود البرنامج',
                    labelEn: 'Program Code',
                    type: 'text',
                    required: true
                },
                {
                    name: 'nameAr',
                    labelAr: 'اسم البرنامج (عربي)',
                    labelEn: 'Program Name (Arabic)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'nameEn',
                    labelAr: 'اسم البرنامج (إنجليزي)',
                    labelEn: 'Program Name (English)',
                    type: 'text',
                    required: true
                },
                {
                    name: 'department',
                    labelAr: 'القسم العلمي',
                    labelEn: 'Department',
                    type: 'select',
                    options: ['Computer Science', 'Information Systems', 'AI'],
                    required: true
                },
                {
                    name: 'coordinator',
                    labelAr: 'منسق البرنامج',
                    labelEn: 'Program Coordinator',
                    type: 'text'
                }
            ],
            data: row,
            submitText: currentLang === 'ar' ? 'تحديث' : 'Update',
            onSubmit: (data) => {
                this.updateProgram(row.id, data);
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
                    <strong>${currentLang === 'ar' ? 'القسم:' : 'Department:'}</strong>
                    <span>${row.department}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'المنسق:' : 'Coordinator:'}</strong>
                    <span>${row.coordinator || '-'}</span>
                </div>
            </div>
        `;

        const modal = new Modal({
            titleAr: 'تفاصيل البرنامج',
            titleEn: 'Program Details',
            fields: [],
            size: 'medium'
        });

        // Override modal body
        modal.renderFields = () => details;
        modal.show();

        // Hide submit button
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
            messageAr: `هل أنت متأكد من حذف البرنامج "${row.nameAr}"؟`,
            messageEn: `Are you sure you want to delete the program "${row.nameEn}"?`,
            confirmText: currentLang === 'ar' ? 'حذف' : 'Delete',
            type: 'danger',
            onConfirm: () => {
                this.deleteProgram(row.id);
            }
        });

        confirmModal.show();
    },

    addProgram(data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        // Generate new ID
        const newId = Math.max(...this.currentData.map(p => p.id)) + 1;
        const newProgram = { id: newId, ...data };

        this.currentData.push(newProgram);
        this.table.updateData(this.currentData);

        Toast.success(
            currentLang === 'ar' ? 'تم إضافة البرنامج بنجاح' : 'Program added successfully'
        );
    },

    updateProgram(id, data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const index = this.currentData.findIndex(p => p.id === id);
        if (index !== -1) {
            this.currentData[index] = { ...this.currentData[index], ...data };
            this.table.updateData(this.currentData);

            Toast.success(
                currentLang === 'ar' ? 'تم تحديث البرنامج بنجاح' : 'Program updated successfully'
            );
        }
    },

    deleteProgram(id) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        this.currentData = this.currentData.filter(p => p.id !== id);
        this.table.updateData(this.currentData);

        Toast.success(
            currentLang === 'ar' ? 'تم حذف البرنامج بنجاح' : 'Program deleted successfully'
        );
    }
};

// Initialize when page is loaded
if (typeof window !== 'undefined') {
    window.ProgramDefinition = ProgramDefinition;
}
