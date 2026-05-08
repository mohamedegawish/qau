/**
 * Course Learning Outcomes Page Script
 */

const CourseLearningOutcomes = {
    init: function () {
        this.populateCourses();
        this.attachEventListeners();
    },

    populateCourses: function () {
        const select = document.getElementById('course-select-clo');
        if (!select) return;

        // Sample data
        const courses = [
            { id: 1, nameAr: 'مقدمة في علوم الحاسب', nameEn: 'Introduction to CS' },
            { id: 2, nameAr: 'برمجة 1', nameEn: 'Programming 1' },
            { id: 3, nameAr: 'هياكل بيانات', nameEn: 'Data Structures' }
        ];

        // Clear and populate
        while (select.options.length > 1) select.remove(1);

        courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course.id;
            // Store bilingual data
            option.setAttribute('data-name-ar', course.nameAr);
            option.setAttribute('data-name-en', course.nameEn);
            option.textContent = t(course.nameAr, course.nameEn);
            select.appendChild(option);
        });
    },

    attachEventListeners: function () {
        const select = document.getElementById('course-select-clo');
        const addBtn = document.getElementById('add-clo-btn');

        if (select) {
            select.addEventListener('change', (e) => {
                if (e.target.value) {
                    this.renderCLOTable(e.target.value);
                } else {
                    document.getElementById('clo-table').innerHTML = '';
                }
            });
        }

        if (addBtn) {
            addBtn.addEventListener('click', () => {
                const courseId = document.getElementById('course-select-clo').value;
                if (!courseId) {
                    showToast(t('الرجاء اختيار المقرر أولاً', 'Please select a course first'), 'warning');
                    return;
                }
                this.showAddModal();
            });
        }
    },

    renderCLOTable: function (courseId) {
        // Mock data for CLOs
        const cloData = [
            { id: 1, type: 'Knowledge', code: 'K1', descAr: 'أن يعرف الطالب أساسيات البرمجة', descEn: 'Student knows programming basics' },
            { id: 2, type: 'Skills', code: 'S1', descAr: 'أن يكتب الطالب كود خالي من الأخطاء', descEn: 'Student writes bug-free code' },
            { id: 3, type: 'Values', code: 'V1', descAr: 'أن يحترم الطالب أخلاقيات المهنة', descEn: 'Student respects professional ethics' }
        ];

        // Transform for display
        const displayData = cloData.map(item => ({
            ...item,
            typeText: this.getCLOTypeLabel(item.type),
            desc: t(item.descAr, item.descEn)
        }));

        this.table = new DataTable('clo-table', {
            columns: [
                { key: 'code', label: t('الرمز', 'Code'), sortable: true },
                { key: 'typeText', label: t('المجال', 'Domain'), sortable: true },
                { key: 'desc', label: t('نص ناتج التعلم', 'Learning Outcome Description'), sortable: true }
            ],
            data: displayData,
            actions: ['edit', 'delete'],
            onEdit: (row) => this.showEditModal(row),
            onDelete: (row) => this.deleteCLO(row)
        });
    },

    getCLOTypeLabel: function (type) {
        const types = {
            'Knowledge': t('المعرفة والفهم', 'Knowledge and Understanding'),
            'Skills': t('المهارات', 'Skills'),
            'Values': t('القيم', 'Values')
        };
        return types[type] || type;
    },

    showAddModal: function () {
        const modal = new Modal({
            titleAr: 'إضافة ناتج تعلم',
            titleEn: 'Add Learning Outcome',
            fields: [
                {
                    name: 'type',
                    labelAr: 'المجال',
                    labelEn: 'Domain',
                    type: 'select',
                    options: [
                        { value: 'Knowledge', textAr: 'المعرفة والفهم', textEn: 'Knowledge and Understanding' },
                        { value: 'Skills', textAr: 'المهارات', textEn: 'Skills' },
                        { value: 'Values', textAr: 'القيم', textEn: 'Values' }
                    ],
                    required: true
                },
                { name: 'code', labelAr: 'الرمز (مثال: K1)', labelEn: 'Code (e.g. K1)', type: 'text', required: true },
                { name: 'descAr', labelAr: 'نص الناتج (عربي)', labelEn: 'Description (Arabic)', type: 'textarea', required: true },
                { name: 'descEn', labelAr: 'نص الناتج (إنجليزي)', labelEn: 'Description (English)', type: 'textarea', required: true }
            ],
            onSubmit: (data) => {
                console.log('Adding CLO:', data);
                showToast(t('تم إضافة ناتج التعلم بنجاح', 'Learning outcome added successfully'), 'success');
                // Refresh table
                this.renderCLOTable(document.getElementById('course-select-clo').value);
            }
        });
        modal.show();
    },

    showEditModal: function (row) {
        const modal = new Modal({
            titleAr: 'تعديل ناتج تعلم',
            titleEn: 'Edit Learning Outcome',
            data: {
                type: row.type,
                code: row.code,
                descAr: row.descAr,
                descEn: row.descEn
            },
            fields: [
                {
                    name: 'type',
                    labelAr: 'المجال',
                    labelEn: 'Domain',
                    type: 'select',
                    options: [
                        { value: 'Knowledge', textAr: 'المعرفة والفهم', textEn: 'Knowledge and Understanding' },
                        { value: 'Skills', textAr: 'المهارات', textEn: 'Skills' },
                        { value: 'Values', textAr: 'القيم', textEn: 'Values' }
                    ],
                    required: true
                },
                { name: 'code', labelAr: 'الرمز', labelEn: 'Code', type: 'text', required: true },
                { name: 'descAr', labelAr: 'نص الناتج (عربي)', labelEn: 'Description (Arabic)', type: 'textarea', required: true },
                { name: 'descEn', labelAr: 'نص الناتج (إنجليزي)', labelEn: 'Description (English)', type: 'textarea', required: true }
            ],
            onSubmit: (data) => {
                console.log('Updating CLO:', data);
                showToast(t('تم تحديث ناتج التعلم بنجاح', 'Learning outcome updated successfully'), 'success');
            }
        });
        modal.show();
    },

    deleteCLO: function (row) {
        const modal = new ConfirmModal({
            title: t('حذف ناتج تعلم', 'Delete Learning Outcome'),
            message: t('هل أنت متأكد من حذف هذا الناتج؟', 'Are you sure you want to delete this learning outcome?'),
            type: 'danger',
            onConfirm: () => {
                console.log('Deleting CLO:', row);
                showToast(t('تم حذف ناتج التعلم بنجاح', 'Learning outcome deleted successfully'), 'success');
            }
        });
        modal.show();
    }
};

window.CourseLearningOutcomes = CourseLearningOutcomes;
