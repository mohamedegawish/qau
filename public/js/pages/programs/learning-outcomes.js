/**
 * Learning Outcomes (ILOs) Page
 * صفحة نواتج التعليم المستهدفة
 * Manage Intended Learning Outcomes linked to programs
 */

const LearningOutcomes = {
    table: null,
    currentData: [],
    programs: [],
    outputTypes: [],

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();
    },

    loadSampleData() {
        // Load programs
        this.programs = [
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science' },
            { id: 2, code: 'IS', nameAr: 'نظم المعلومات', nameEn: 'Information Systems' },
            { id: 3, code: 'AI', nameAr: 'الذكاء الاصطناعي', nameEn: 'Artificial Intelligence' }
        ];

        // Load output types
        this.outputTypes = [
            { id: 1, code: 'K', nameAr: 'معرفية', nameEn: 'Knowledge', color: '#3b82f6' },
            { id: 2, code: 'C', nameAr: 'مهارية', nameEn: 'Cognitive Skills', color: '#10b981' },
            { id: 3, code: 'P', nameAr: 'مهنية', nameEn: 'Professional Skills', color: '#f59e0b' },
            { id: 4, code: 'G', nameAr: 'عامة', nameEn: 'General Skills', color: '#8b5cf6' }
        ];

        // Sample ILOs
        this.currentData = [
            {
                id: 1,
                code: 'ILO-CS-K1',
                programId: 1,
                programCode: 'CS',
                typeId: 1,
                typeCode: 'K',
                descriptionAr: 'فهم المفاهيم الأساسية لعلوم الحاسب',
                descriptionEn: 'Understand basic concepts of computer science'
            },
            {
                id: 2,
                code: 'ILO-CS-C1',
                programId: 1,
                programCode: 'CS',
                typeId: 2,
                typeCode: 'C',
                descriptionAr: 'تحليل وتصميم الخوارزميات',
                descriptionEn: 'Analyze and design algorithms'
            },
            {
                id: 3,
                code: 'ILO-IS-K1',
                programId: 2,
                programCode: 'IS',
                typeId: 1,
                typeCode: 'K',
                descriptionAr: 'معرفة أساسيات نظم المعلومات',
                descriptionEn: 'Know fundamentals of information systems'
            }
        ];
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'نواتج التعليم المستهدفة' : 'Intended Learning Outcomes';
        const description = currentLang === 'ar'
            ? 'إدارة نواتج التعليم المستهدفة (ILOs) المرتبطة بالبرامج الأكاديمية'
            : 'Manage Intended Learning Outcomes (ILOs) linked to academic programs';
        const addBtnText = currentLang === 'ar' ? 'إضافة ناتج تعليمي' : 'Add Learning Outcome';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
                <button class="btn btn-primary" id="add-ilo-btn">
                    <span></span> ${addBtnText}
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div id="ilos-table"></div>
                </div>
            </div>
        `;

        this.renderTable();
    },

    renderTable() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        // Enrich data with program and type names
        const tableData = this.currentData.map(ilo => {
            const program = this.programs.find(p => p.id === ilo.programId);
            const type = this.outputTypes.find(t => t.id === ilo.typeId);

            return {
                ...ilo,
                programName: program ? (currentLang === 'ar' ? program.nameAr : program.nameEn) : '-',
                typeName: type ? (currentLang === 'ar' ? type.nameAr : type.nameEn) : '-',
                typeColor: type ? `<span class="color-badge" style="background-color: ${type.color}"></span>` : ''
            };
        });

        this.table = new DataTable({
            containerId: 'ilos-table',
            columns: [
                { key: 'code', headerAr: 'الكود', headerEn: 'Code', sortable: true },
                { key: 'programName', headerAr: 'البرنامج', headerEn: 'Program', sortable: true },
                { key: 'typeName', headerAr: 'النوع', headerEn: 'Type', sortable: true },
                { key: 'typeColor', headerAr: 'اللون', headerEn: 'Color', sortable: false },
                { key: currentLang === 'ar' ? 'descriptionAr' : 'descriptionEn', headerAr: 'الوصف', headerEn: 'Description', sortable: false }
            ],
            data: tableData,
            actions: ['edit', 'delete', 'view'],
            pagination: true,
            pageSize: 10,
            searchable: true
        });
    },

    setupEventListeners() {
        const addBtn = document.getElementById('add-ilo-btn');
        if (addBtn) {
            addBtn.addEventListener('click', () => this.showAddModal());
        }

        document.addEventListener('datatable-action', (e) => {
            const { action, row } = e.detail;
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
            titleAr: 'إضافة ناتج تعليمي جديد',
            titleEn: 'Add New Learning Outcome',
            size: 'large',
            fields: [
                {
                    name: 'code',
                    labelAr: 'كود الناتج',
                    labelEn: 'Outcome Code',
                    type: 'text',
                    placeholderAr: 'مثال: ILO-CS-K1',
                    placeholderEn: 'Ex: ILO-CS-K1',
                    required: true
                },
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
                    name: 'typeId',
                    labelAr: 'نوع الناتج',
                    labelEn: 'Output Type',
                    type: 'select',
                    options: this.outputTypes.map(t => ({
                        value: t.id,
                        labelAr: t.nameAr,
                        labelEn: t.nameEn
                    })),
                    required: true
                },
                {
                    name: 'descriptionAr',
                    labelAr: 'الوصف (عربي)',
                    labelEn: 'Description (Arabic)',
                    type: 'textarea',
                    rows: 4,
                    required: true
                },
                {
                    name: 'descriptionEn',
                    labelAr: 'الوصف (إنجليزي)',
                    labelEn: 'Description (English)',
                    type: 'textarea',
                    rows: 4,
                    required: true
                }
            ],
            onSubmit: (data) => {
                this.addILO(data);
            }
        });

        modal.show();
    },

    showEditModal(row) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const modal = new Modal({
            titleAr: 'تعديل الناتج التعليمي',
            titleEn: 'Edit Learning Outcome',
            size: 'large',
            fields: [
                {
                    name: 'code',
                    labelAr: 'كود الناتج',
                    labelEn: 'Outcome Code',
                    type: 'text',
                    required: true
                },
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
                    name: 'typeId',
                    labelAr: 'نوع الناتج',
                    labelEn: 'Output Type',
                    type: 'select',
                    options: this.outputTypes.map(t => ({
                        value: t.id,
                        labelAr: t.nameAr,
                        labelEn: t.nameEn
                    })),
                    required: true
                },
                {
                    name: 'descriptionAr',
                    labelAr: 'الوصف (عربي)',
                    labelEn: 'Description (Arabic)',
                    type: 'textarea',
                    rows: 4,
                    required: true
                },
                {
                    name: 'descriptionEn',
                    labelAr: 'الوصف (إنجليزي)',
                    labelEn: 'Description (English)',
                    type: 'textarea',
                    rows: 4,
                    required: true
                }
            ],
            data: row,
            submitText: currentLang === 'ar' ? 'تحديث' : 'Update',
            onSubmit: (data) => {
                this.updateILO(row.id, data);
            }
        });

        modal.show();
    },

    showViewModal(row) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const program = this.programs.find(p => p.id === row.programId);
        const type = this.outputTypes.find(t => t.id === row.typeId);

        const details = `
            <div class="view-details">
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الكود:' : 'Code:'}</strong>
                    <span>${row.code}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'البرنامج:' : 'Program:'}</strong>
                    <span>${program ? (currentLang === 'ar' ? program.nameAr : program.nameEn) : '-'}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'نوع الناتج:' : 'Output Type:'}</strong>
                    <span>${type ? (currentLang === 'ar' ? type.nameAr : type.nameEn) : '-'}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الوصف (عربي):' : 'Description (Arabic):'}</strong>
                    <span>${row.descriptionAr}</span>
                </div>
                <div class="detail-row">
                    <strong>${currentLang === 'ar' ? 'الوصف (إنجليزي):' : 'Description (English):'}</strong>
                    <span>${row.descriptionEn}</span>
                </div>
            </div>
        `;

        const modal = new Modal({
            titleAr: 'تفاصيل الناتج التعليمي',
            titleEn: 'Learning Outcome Details',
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
            messageAr: `هل أنت متأكد من حذف الناتج التعليمي "${row.code}"؟`,
            messageEn: `Are you sure you want to delete the learning outcome "${row.code}"?`,
            confirmText: currentLang === 'ar' ? 'حذف' : 'Delete',
            type: 'danger',
            onConfirm: () => {
                this.deleteILO(row.id);
            }
        });

        confirmModal.show();
    },

    addILO(data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const newId = Math.max(...this.currentData.map(p => p.id)) + 1;
        const program = this.programs.find(p => p.id == data.programId);
        const type = this.outputTypes.find(t => t.id == data.typeId);

        const newILO = {
            id: newId,
            ...data,
            programId: parseInt(data.programId),
            typeId: parseInt(data.typeId),
            programCode: program?.code,
            typeCode: type?.code
        };

        this.currentData.push(newILO);
        this.renderTable();

        Toast.success(
            currentLang === 'ar' ? 'تم إضافة الناتج التعليمي بنجاح' : 'Learning outcome added successfully'
        );
    },

    updateILO(id, data) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        const index = this.currentData.findIndex(p => p.id === id);
        if (index !== -1) {
            const program = this.programs.find(p => p.id == data.programId);
            const type = this.outputTypes.find(t => t.id == data.typeId);

            this.currentData[index] = {
                ...this.currentData[index],
                ...data,
                programId: parseInt(data.programId),
                typeId: parseInt(data.typeId),
                programCode: program?.code,
                typeCode: type?.code
            };
            this.renderTable();

            Toast.success(
                currentLang === 'ar' ? 'تم تحديث الناتج التعليمي بنجاح' : 'Learning outcome updated successfully'
            );
        }
    },

    deleteILO(id) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        this.currentData = this.currentData.filter(p => p.id !== id);
        this.renderTable();

        Toast.success(
            currentLang === 'ar' ? 'تم حذف الناتج التعليمي بنجاح' : 'Learning outcome deleted successfully'
        );
    }
};

// Initialize when page is loaded
if (typeof window !== 'undefined') {
    window.LearningOutcomes = LearningOutcomes;
}
