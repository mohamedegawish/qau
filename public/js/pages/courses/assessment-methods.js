/**
 * Assessment Methods Page Script
 */

const AssessmentMethods = {
    init: function () {
        this.populateCourses();
        this.attachEventListeners();
    },

    populateCourses: function () {
        const select = document.getElementById('course-select-assessment');
        if (!select) return;

        // Sample data
        const courses = [
            { id: 1, nameAr: 'مقدمة في علوم الحاسب', nameEn: 'Introduction to CS' },
            { id: 2, nameAr: 'برمجة 1', nameEn: 'Programming 1' },
            { id: 3, nameAr: 'هياكل بيانات', nameEn: 'Data Structures' }
        ];

        while (select.options.length > 1) select.remove(1);

        courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course.id;
            option.setAttribute('data-name-ar', course.nameAr);
            option.setAttribute('data-name-en', course.nameEn);
            option.textContent = t(course.nameAr, course.nameEn);
            select.appendChild(option);
        });
    },

    attachEventListeners: function () {
        const select = document.getElementById('course-select-assessment');
        const addBtn = document.getElementById('add-assessment-btn');

        if (select) {
            select.addEventListener('change', (e) => {
                if (e.target.value) {
                    this.renderAssessmentTable(e.target.value);
                } else {
                    document.getElementById('assessment-table').innerHTML = '';
                }
            });
        }

        if (addBtn) {
            addBtn.addEventListener('click', () => {
                const courseId = document.getElementById('course-select-assessment').value;
                if (!courseId) {
                    showToast(t('الرجاء اختيار المقرر أولاً', 'Please select a course first'), 'warning');
                    return;
                }
                this.showAddModal();
            });
        }
    },

    renderAssessmentTable: function (courseId) {
        // Mock data
        const assessmentData = [
            { id: 1, nameAr: 'اختبار نصفي', nameEn: 'Midterm Exam', percentage: 20, week: 7 },
            { id: 2, nameAr: 'اختبار نهائي', nameEn: 'Final Exam', percentage: 40, week: 15 },
            { id: 3, nameAr: 'مشروع', nameEn: 'Project', percentage: 20, week: 12 },
            { id: 4, nameAr: 'واجبات', nameEn: 'Assignments', percentage: 20, week: 'All' }
        ];

        const displayData = assessmentData.map(item => ({
            ...item,
            name: t(item.nameAr, item.nameEn)
        }));

        this.table = new DataTable('assessment-table', {
            columns: [
                { key: 'name', label: t('أسلوب التقييم', 'Assessment Method'), sortable: true },
                { key: 'percentage', label: t('النسبة %', 'Percentage %'), sortable: true },
                { key: 'week', label: t('الأسبوع', 'Week'), sortable: true }
            ],
            data: displayData,
            actions: ['edit', 'delete'],
            onEdit: (row) => this.showEditModal(row),
            onDelete: (row) => this.deleteAssessment(row)
        });
    },

    showAddModal: function () {
        const modal = new Modal({
            titleAr: 'إضافة أسلوب تقييم',
            titleEn: 'Add Assessment Method',
            fields: [
                { name: 'nameAr', labelAr: 'الاسم (عربي)', labelEn: 'Name (Arabic)', type: 'text', required: true },
                { name: 'nameEn', labelAr: 'الاسم (إنجليزي)', labelEn: 'Name (English)', type: 'text', required: true },
                { name: 'percentage', labelAr: 'النسبة المئوية', labelEn: 'Percentage', type: 'number', required: true },
                { name: 'week', labelAr: 'موعد التقييم (الأسبوع)', labelEn: 'Assessment Timing (Week)', type: 'text', required: true }
            ],
            onSubmit: (data) => {
                console.log('Adding assessment:', data);
                showToast(t('تم إضافة أسلوب التقييم بنجاح', 'Assessment method added successfully'), 'success');
                this.renderAssessmentTable(document.getElementById('course-select-assessment').value);
            }
        });
        modal.show();
    },

    showEditModal: function (row) {
        const modal = new Modal({
            titleAr: 'تعديل أسلوب تقييم',
            titleEn: 'Edit Assessment Method',
            data: {
                nameAr: row.nameAr || row.name,
                nameEn: row.nameEn || row.name,
                percentage: row.percentage,
                week: row.week
            },
            fields: [
                { name: 'nameAr', labelAr: 'الاسم (عربي)', labelEn: 'Name (Arabic)', type: 'text', required: true },
                { name: 'nameEn', labelAr: 'الاسم (إنجليزي)', labelEn: 'Name (English)', type: 'text', required: true },
                { name: 'percentage', labelAr: 'النسبة المئوية', labelEn: 'Percentage', type: 'number', required: true },
                { name: 'week', labelAr: 'موعد التقييم (الأسبوع)', labelEn: 'Assessment Timing (Week)', type: 'text', required: true }
            ],
            onSubmit: (data) => {
                console.log('Updating assessment:', data);
                showToast(t('تم تحديث أسلوب التقييم بنجاح', 'Assessment method updated successfully'), 'success');
            }
        });
        modal.show();
    },

    deleteAssessment: function (row) {
        const modal = new ConfirmModal({
            title: t('حذف أسلوب التقييم', 'Delete Assessment Method'),
            message: t('هل أنت متأكد من حذف هذا الأسلوب؟', 'Are you sure you want to delete this assessment method?'),
            type: 'danger',
            onConfirm: () => {
                console.log('Deleting assessment:', row);
                showToast(t('تم حذف أسلوب التقييم بنجاح', 'Assessment method deleted successfully'), 'success');
            }
        });
        modal.show();
    }
};

window.AssessmentMethods = AssessmentMethods;
