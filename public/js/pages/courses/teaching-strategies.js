/**
 * Teaching Strategies Page Script
 */

const TeachingStrategies = {
    init: function () {
        this.populateCourses();
        this.attachEventListeners();
    },

    populateCourses: function () {
        const select = document.getElementById('course-select-strategies');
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
        const select = document.getElementById('course-select-strategies');
        const saveBtn = document.getElementById('save-strategies-btn');

        if (select) {
            select.addEventListener('change', (e) => {
                if (e.target.value) {
                    this.renderStrategies(e.target.value);
                } else {
                    document.getElementById('strategies-container').style.display = 'none';
                }
            });
        }

        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                this.showConfirmModal();
            });
        }
    },

    renderStrategies: function (courseId) {
        const container = document.getElementById('strategies-container');
        const grid = document.getElementById('strategies-checkboxes');
        container.style.display = 'block';
        grid.innerHTML = '';

        // Mock strategies list
        const strategies = [
            { id: 1, nameAr: 'المحاضرات', nameEn: 'Lectures', checked: true },
            { id: 2, nameAr: 'التدريب العملي / المختبر', nameEn: 'Practical Training / Lab', checked: true },
            { id: 3, nameAr: 'العصف الذهني', nameEn: 'Brainstorming', checked: false },
            { id: 4, nameAr: 'التعلم التعاوني', nameEn: 'Cooperative Learning', checked: false },
            { id: 5, nameAr: 'حل المشكلات', nameEn: 'Problem Solving', checked: true },
            { id: 6, nameAr: 'دراسة حالة', nameEn: 'Case Study', checked: false },
            { id: 7, nameAr: 'المشاريع', nameEn: 'Projects', checked: true },
            { id: 8, nameAr: 'التعلم الذاتي', nameEn: 'Self Learning', checked: false }
        ];

        strategies.forEach(strategy => {
            const wrapper = document.createElement('div');
            wrapper.className = 'form-check';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'form-check-input';
            checkbox.id = `strategy-${strategy.id}`;
            checkbox.checked = strategy.checked;

            const label = document.createElement('label');
            label.className = 'form-check-label';
            label.htmlFor = `strategy-${strategy.id}`;
            label.setAttribute('data-ar', strategy.nameAr);
            label.setAttribute('data-en', strategy.nameEn);
            label.textContent = t(strategy.nameAr, strategy.nameEn);

            wrapper.appendChild(checkbox);
            wrapper.appendChild(label);
            grid.appendChild(wrapper);
        });
    },

    showConfirmModal: function () {
        const modal = new ConfirmModal({
            title: t('حفظ الاستراتيجيات', 'Save Strategies'),
            message: t('هل تريد حفظ استراتيجيات التدريس المختارة؟', 'Do you want to save selected teaching strategies?'),
            onConfirm: () => {
                this.saveStrategies();
            }
        });
        modal.show();
    },

    saveStrategies: function () {
        showToast(t('تم حفظ استراتيجيات التدريس بنجاح', 'Teaching strategies saved successfully'), 'success');
    }
};

window.TeachingStrategies = TeachingStrategies;
