/**
 * Course Content Page Script
 */

const CourseContent = {
    init: function () {
        this.populateCourses();
        this.attachEventListeners();
    },

    populateCourses: function () {
        const select = document.getElementById('course-select-content');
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
            // Store bilingual data
            option.setAttribute('data-name-ar', course.nameAr);
            option.setAttribute('data-name-en', course.nameEn);
            option.textContent = t(course.nameAr, course.nameEn);
            select.appendChild(option);
        });
    },

    attachEventListeners: function () {
        const select = document.getElementById('course-select-content');
        const addBtn = document.getElementById('add-topic-btn');

        if (select) {
            select.addEventListener('change', (e) => {
                if (e.target.value) {
                    this.renderContentTable(e.target.value);
                } else {
                    document.getElementById('content-table').innerHTML = '';
                }
            });
        }

        if (addBtn) {
            addBtn.addEventListener('click', () => {
                const courseId = document.getElementById('course-select-content').value;
                if (!courseId) {
                    showToast(t('الرجاء اختيار المقرر أولاً', 'Please select a course first'), 'warning');
                    return;
                }
                this.showAddModal();
            });
        }
    },

    renderContentTable: function (courseId) {
        // Mock data
        const contentData = [
            { id: 1, topicAr: 'مقدمة وتعاريف', topicEn: 'Introduction and Definitions', weeks: 1, hours: 3 },
            { id: 2, topicAr: 'أنظمة العد', topicEn: 'Number Systems', weeks: 2, hours: 6 },
            { id: 3, topicAr: 'البوابات المنطقية', topicEn: 'Logic Gates', weeks: 1, hours: 3 }
        ];

        const displayData = contentData.map(item => ({
            ...item,
            topic: t(item.topicAr, item.topicEn)
        }));

        this.table = new DataTable('content-table', {
            columns: [
                { key: 'topic', label: t('الموضوع', 'Topic'), sortable: true },
                { key: 'weeks', label: t('عدد الأسابيع', 'No. of Weeks'), sortable: true },
                { key: 'hours', label: t('ساعات الاتصال', 'Contact Hours'), sortable: true }
            ],
            data: displayData,
            actions: ['edit', 'delete'],
            onEdit: (row) => this.showEditModal(row),
            onDelete: (row) => this.deleteTopic(row)
        });
    },

    showAddModal: function () {
        const modal = new Modal({
            titleAr: 'إضافة موضوع',
            titleEn: 'Add Topic',
            fields: [
                { name: 'topicAr', labelAr: 'الموضوع (عربي)', labelEn: 'Topic (Arabic)', type: 'text', required: true },
                { name: 'topicEn', labelAr: 'الموضوع (إنجليزي)', labelEn: 'Topic (English)', type: 'text', required: true },
                { name: 'weeks', labelAr: 'عدد الأسابيع', labelEn: 'No. of Weeks', type: 'number', required: true },
                { name: 'hours', labelAr: 'ساعات الاتصال', labelEn: 'Contact Hours', type: 'number', required: true }
            ],
            onSubmit: (data) => {
                console.log('Adding topic:', data);
                showToast(t('تم إضافة الموضوع بنجاح', 'Topic added successfully'), 'success');
                this.renderContentTable(document.getElementById('course-select-content').value);
            }
        });
        modal.show();
    },

    showEditModal: function (row) {
        const modal = new Modal({
            titleAr: 'تعديل الموضوع',
            titleEn: 'Edit Topic',
            data: {
                topicAr: row.topicAr || row.topic,
                topicEn: row.topicEn || row.topic,
                weeks: row.weeks,
                hours: row.hours
            },
            fields: [
                { name: 'topicAr', labelAr: 'الموضوع (عربي)', labelEn: 'Topic (Arabic)', type: 'text', required: true },
                { name: 'topicEn', labelAr: 'الموضوع (إنجليزي)', labelEn: 'Topic (English)', type: 'text', required: true },
                { name: 'weeks', labelAr: 'عدد الأسابيع', labelEn: 'No. of Weeks', type: 'number', required: true },
                { name: 'hours', labelAr: 'ساعات الاتصال', labelEn: 'Contact Hours', type: 'number', required: true }
            ],
            onSubmit: (data) => {
                console.log('Updating topic:', data);
                showToast(t('تم تحديث الموضوع بنجاح', 'Topic updated successfully'), 'success');
            }
        });
        modal.show();
    },

    deleteTopic: function (row) {
        const modal = new ConfirmModal({
            title: t('حذف الموضوع', 'Delete Topic'),
            message: t('هل أنت متأكد من حذف هذا الموضوع؟', 'Are you sure you want to delete this topic?'),
            type: 'danger',
            onConfirm: () => {
                console.log('Deleting topic:', row);
                showToast(t('تم حذف الموضوع بنجاح', 'Topic deleted successfully'), 'success');
            }
        });
        modal.show();
    }
};

window.CourseContent = CourseContent;
