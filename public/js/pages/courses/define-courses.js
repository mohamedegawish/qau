/**
 * Define Courses Page Script
 */

const DefineCourses = {
    init: function () {
        this.renderTable();
        this.attachEventListeners();
    },

    renderTable: function () {
        const tableData = [
            { id: 1, code: 'CS101', nameAr: 'مقدمة في علوم الحاسب', nameEn: 'Introduction to CS', hours: 3, level: 1 },
            { id: 2, code: 'CS102', nameAr: 'برمجة 1', nameEn: 'Programming 1', hours: 4, level: 1 },
            { id: 3, code: 'CS201', nameAr: 'هياكل بيانات', nameEn: 'Data Structures', hours: 3, level: 2 },
            { id: 4, code: 'IS201', nameAr: 'قواعد بيانات 1', nameEn: 'Database 1', hours: 3, level: 2 },
            { id: 5, code: 'IT201', nameAr: 'شبكات حاسب', nameEn: 'Computer Networks', hours: 3, level: 3 }
        ];

        // Format data for display
        const displayData = tableData.map(item => ({
            ...item,
            name: t(item.nameAr, item.nameEn),
            levelText: t(`المستوى ${item.level}`, `Level ${item.level}`)
        }));

        this.table = new DataTable('courses-table', {
            columns: [
                { key: 'code', label: t('الكود', 'Code'), sortable: true },
                { key: 'name', label: t('اسم المقرر', 'Course Name'), sortable: true },
                { key: 'hours', label: t('الساعات', 'Hours'), sortable: true },
                { key: 'levelText', label: t('المستوى', 'Level'), sortable: true }
            ],
            data: displayData,
            actions: ['edit', 'delete'],
            onEdit: (row) => this.showEditModal(row),
            onDelete: (row) => this.showDeleteConfirmation(row)
        });
    },

    attachEventListeners: function () {
        const addBtn = document.getElementById('add-course-btn');
        if (addBtn) {
            addBtn.addEventListener('click', () => this.showAddModal());
        }
    },

    showAddModal: function () {
        const modal = new Modal({
            titleAr: 'إضافة مقرر جديد',
            titleEn: 'Add New Course',
            fields: [
                { name: 'code', labelAr: 'كود المقرر', labelEn: 'Course Code', type: 'text', required: true },
                { name: 'nameAr', labelAr: 'اسم المقرر (بالعربي)', labelEn: 'Course Name (Arabic)', type: 'text', required: true },
                { name: 'nameEn', labelAr: 'اسم المقرر (بالإنجليزي)', labelEn: 'Course Name (English)', type: 'text', required: true },
                { name: 'hours', labelAr: 'الساعات المعتمدة', labelEn: 'Credit Hours', type: 'number', required: true },
                { name: 'level', labelAr: 'المستوى', labelEn: 'Level', type: 'number', required: true }
            ],
            onSubmit: (data) => {
                console.log('Adding course:', data);
                showToast(t('تم إضافة المقرر بنجاح', 'Course added successfully'), 'success');
                // In a real app, refresh table here
            }
        });
        modal.show();
    },

    showEditModal: function (row) {
        // Find original data including bilingual names
        // Ideally we would fetch this or keep a map, but for demo we can mock it
        // or assume the row data has enough info if we passed it correctly

        const modal = new Modal({
            titleAr: 'تعديل المقرر',
            titleEn: 'Edit Course',
            data: {
                code: row.code,
                // These would normally come from the data object, simplified here
                nameAr: row.nameAr || row.name,
                nameEn: row.nameEn || row.name,
                hours: row.hours,
                level: 1 // Mock
            },
            fields: [
                { name: 'code', labelAr: 'كود المقرر', labelEn: 'Course Code', type: 'text', required: true },
                { name: 'nameAr', labelAr: 'اسم المقرر (بالعربي)', labelEn: 'Course Name (Arabic)', type: 'text', required: true },
                { name: 'nameEn', labelAr: 'اسم المقرر (بالإنجليزي)', labelEn: 'Course Name (English)', type: 'text', required: true },
                { name: 'hours', labelAr: 'الساعات المعتمدة', labelEn: 'Credit Hours', type: 'number', required: true },
                { name: 'level', labelAr: 'المستوى', labelEn: 'Level', type: 'number', required: true }
            ],
            onSubmit: (data) => {
                console.log('Updating course:', data);
                showToast(t('تم تحديث بيانات المقرر بنجاح', 'Course updated successfully'), 'success');
            }
        });
        modal.show();
    },

    showDeleteConfirmation: function (row) {
        const modal = new ConfirmModal({
            title: t('حذف المقرر', 'Delete Course'),
            message: t(`هل أنت متأكد من حذف المقرر "${row.name}"؟`, `Are you sure you want to delete course "${row.name}"?`),
            type: 'danger',
            confirmText: t('حذف', 'Delete'),
            onConfirm: () => {
                console.log('Deleting course:', row);
                showToast(t('تم حذف المقرر بنجاح', 'Course deleted successfully'), 'success');
            }
        });
        modal.show();
    }
};

// Make globally available
window.DefineCourses = DefineCourses;
