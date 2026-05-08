/**
 * Courses Definition Page
 * صفحة تعريف المقررات باللائحة
 * Link courses to regulations
 */

const CoursesDefinition = {
    table: null,
    currentData: [],
    regulations: [],
    selectedRegulation: null,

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
        this.regulations = [
            { id: 1, nameAr: 'لائحة 2024', nameEn: 'Regulation 2024' },
            { id: 2, nameAr: 'لائحة 2023', nameEn: 'Regulation 2023' },
            { id: 3, nameAr: 'لائحة 2022', nameEn: 'Regulation 2022' }
        ];

        this.currentData = [
            { id: 1, code: 'CS101', nameAr: 'مقدمة في البرمجة', nameEn: 'Introduction to Programming', hours: 3, regulationId: 1 },
            { id: 2, code: 'CS102', nameAr: 'هياكل البيانات', nameEn: 'Data Structures', hours: 3, regulationId: 1 },
            { id: 3, code: 'CS201', nameAr: 'قواعد البيانات', nameEn: 'Database Systems', hours: 3, regulationId: 1 },
            { id: 4, code: 'CS202', nameAr: 'الخوارزميات', nameEn: 'Algorithms', hours: 3, regulationId: 1 },
            { id: 5, code: 'CS301', nameAr: 'الذكاء الاصطناعي', nameEn: 'Artificial Intelligence', hours: 3, regulationId: 1 }
        ];
    },

    renderPage() {
        const currentLang = getCurrentLang();
        const pageContent = document.getElementById('pageContent');

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${t('تعريف المقررات باللائحة', 'Define Regulation Courses')}</h2>
                    <p class="page-description">${t('ربط المقررات باللوائح الدراسية', 'Link courses to academic regulations')}</p>
                </div>
                <button class="btn btn-primary" id="add-course-btn">
                    <span>+</span> ${t('إضافة مقرر', 'Add Course')}
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">${t('اختر اللائحة', 'Select Regulation')}</label>
                            <select class="form-control" id="regulation-select">
                                <option value="">${t('-- اختر اللائحة --', '-- Select Regulation --')}</option>
                                ${this.regulations.map(reg => `
                                    <option value="${reg.id}" ${this.selectedRegulation === reg.id ? 'selected' : ''}>
                                        ${currentLang === 'ar' ? reg.nameAr : reg.nameEn}
                                    </option>
                                `).join('')}
                            </select>
                        </div>
                    </div>
                    <div id="courses-table"></div>
                </div>
            </div>
        `;

        if (this.selectedRegulation) {
            this.renderTable();
        }
    },

    renderTable() {
        const currentLang = getCurrentLang();

        const columns = [
            { key: 'code', label: t('كود المقرر', 'Course Code'), sortable: true },
            { key: 'name', label: t('اسم المقرر', 'Course Name'), sortable: true },
            { key: 'hours', label: t('الساعات', 'Hours'), sortable: true },
            { key: 'actions', label: t('الإجراءات', 'Actions'), sortable: false }
        ];

        const filteredData = this.currentData.filter(course =>
            course.regulationId === this.selectedRegulation
        );

        const data = filteredData.map(course => ({
            code: course.code,
            name: currentLang === 'ar' ? course.nameAr : course.nameEn,
            hours: course.hours,
            actions: ''
        }));

        this.table = new DataTable('courses-table', {
            columns: columns,
            data: data,
            actions: ['edit', 'delete', 'view'],
            onEdit: (row, index) => this.handleEdit(filteredData[index]),
            onDelete: (row, index) => this.handleDelete(filteredData[index]),
            onView: (row, index) => this.handleView(filteredData[index])
        });
    },

    setupEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('#add-course-btn')) {
                if (!this.selectedRegulation) {
                    showToast(t('الرجاء اختيار لائحة أولاً', 'Please select a regulation first'), 'warning');
                    return;
                }
                this.showAddModal();
            }
        });

        document.addEventListener('change', (e) => {
            if (e.target.id === 'regulation-select') {
                this.selectedRegulation = parseInt(e.target.value) || null;
                if (this.selectedRegulation) {
                    this.renderTable();
                } else {
                    document.getElementById('courses-table').innerHTML = '';
                }
            }
        });
    },

    showAddModal() {
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('إضافة مقرر جديد', 'Add New Course'),
            content: `
                <form id="add-course-form">
                    <div class="form-group">
                        <label>${t('كود المقرر', 'Course Code')}</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>${t('اسم المقرر (عربي)', 'Course Name (Arabic)')}</label>
                        <input type="text" name="nameAr" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>${t('اسم المقرر (إنجليزي)', 'Course Name (English)')}</label>
                        <input type="text" name="nameEn" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>${t('عدد الساعات', 'Credit Hours')}</label>
                        <input type="number" name="hours" class="form-control" min="1" max="10" required>
                    </div>
                </form>
            `,
            size: 'medium',
            onConfirm: () => {
                const form = document.getElementById('add-course-form');
                if (form && form.checkValidity()) {
                    const formData = new FormData(form);
                    this.addCourse({
                        code: formData.get('code'),
                        nameAr: formData.get('nameAr'),
                        nameEn: formData.get('nameEn'),
                        hours: parseInt(formData.get('hours')),
                        regulationId: this.selectedRegulation
                    });
                    return true; // Close modal
                } else {
                    // Show validation errors
                    if (form) {
                        form.reportValidity();
                    }
                    return false; // Keep modal open
                }
            }
        });

        modal.show();
    },

    addCourse(data) {
        const newId = Math.max(...this.currentData.map(c => c.id)) + 1;
        this.currentData.push({ id: newId, ...data });
        this.renderTable();
        showToast(t('تم إضافة المقرر بنجاح', 'Course added successfully'), 'success');
    },

    handleEdit(course) {
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('تعديل المقرر', 'Edit Course'),
            content: `
                <form id="edit-course-form">
                    <div class="form-group">
                        <label>${t('كود المقرر', 'Course Code')}</label>
                        <input type="text" name="code" class="form-control" value="${course.code}" required>
                    </div>
                    <div class="form-group">
                        <label>${t('اسم المقرر (عربي)', 'Course Name (Arabic)')}</label>
                        <input type="text" name="nameAr" class="form-control" value="${course.nameAr}" required>
                    </div>
                    <div class="form-group">
                        <label>${t('اسم المقرر (إنجليزي)', 'Course Name (English)')}</label>
                        <input type="text" name="nameEn" class="form-control" value="${course.nameEn}" required>
                    </div>
                    <div class="form-group">
                        <label>${t('عدد الساعات', 'Credit Hours')}</label>
                        <input type="number" name="hours" class="form-control" value="${course.hours}" min="1" max="10" required>
                    </div>
                </form>
            `,
            size: 'medium',
            onConfirm: () => {
                const form = document.getElementById('edit-course-form');
                if (form && form.checkValidity()) {
                    const formData = new FormData(form);
                    const index = this.currentData.findIndex(c => c.id === course.id);
                    this.currentData[index] = {
                        ...course,
                        code: formData.get('code'),
                        nameAr: formData.get('nameAr'),
                        nameEn: formData.get('nameEn'),
                        hours: parseInt(formData.get('hours'))
                    };
                    this.renderTable();
                    showToast(t('تم تحديث المقرر بنجاح', 'Course updated successfully'), 'success');
                    return true;
                } else {
                    if (form) form.reportValidity();
                    return false;
                }
            }
        });

        modal.show();
    },

    handleDelete(course) {
        const currentLang = getCurrentLang();

        const modal = new Modal({
            title: t('حذف المقرر', 'Delete Course'),
            content: `
                <p>${t('هل أنت متأكد من حذف المقرر:', 'Are you sure you want to delete the course:')}</p>
                <p><strong>${course.code} - ${currentLang === 'ar' ? course.nameAr : course.nameEn}</strong></p>
            `,
            size: 'small',
            type: 'danger',
            onConfirm: () => {
                const index = this.currentData.findIndex(c => c.id === course.id);
                this.currentData.splice(index, 1);
                this.renderTable();
                showToast(t('تم حذف المقرر بنجاح', 'Course deleted successfully'), 'success');
                return true;
            }
        });

        modal.show();
    },

    handleView(course) {
        const currentLang = getCurrentLang();
        const regulation = this.regulations.find(r => r.id === course.regulationId);

        const modal = new Modal({
            title: t('تفاصيل المقرر', 'Course Details'),
            content: `
                <div class="details-view">
                    <div class="detail-row">
                        <span class="detail-label">${t('كود المقرر:', 'Course Code:')}</span>
                        <span class="detail-value">${course.code}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('الاسم (عربي):', 'Name (Arabic):')}</span>
                        <span class="detail-value">${course.nameAr}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('الاسم (إنجليزي):', 'Name (English):')}</span>
                        <span class="detail-value">${course.nameEn}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('عدد الساعات:', 'Credit Hours:')}</span>
                        <span class="detail-value">${course.hours}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${t('اللائحة:', 'Regulation:')}</span>
                        <span class="detail-value">${regulation ? (currentLang === 'ar' ? regulation.nameAr : regulation.nameEn) : '-'}</span>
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
    window.pageHandlers['courses-definition'] = CoursesDefinition;
}
