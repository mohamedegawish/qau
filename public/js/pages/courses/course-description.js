/**
 * Course Description Page Script
 */

const CourseDescription = {
    init: function () {
        this.populateCourses();
        this.attachEventListeners();
    },

    populateCourses: function () {
        const select = document.getElementById('course-select');
        if (!select) return;

        // Sample data
        const courses = [
            { id: 1, nameAr: 'مقدمة في علوم الحاسب', nameEn: 'Introduction to CS', code: 'CS101' },
            { id: 2, nameAr: 'برمجة 1', nameEn: 'Programming 1', code: 'CS102' },
            { id: 3, nameAr: 'هياكل بيانات', nameEn: 'Data Structures', code: 'CS201' }
        ];

        // Clear existing options except first
        while (select.options.length > 1) {
            select.remove(1);
        }

        courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course.id;
            // Store bilingual data in attributes
            option.setAttribute('data-name-ar', course.nameAr);
            option.setAttribute('data-name-en', course.nameEn);
            option.setAttribute('data-code', course.code);

            // Set initial text based on current lang
            option.textContent = t(course.nameAr, course.nameEn);

            select.appendChild(option);
        });

        // Add event listener to update option text when language changes
        // This is a bit of a hack since native select options can't easily hold HTML
        // A better way is to update options on language change if we had a global event
        // But for now, relying on re-render or basic text content update is okay
    },

    attachEventListeners: function () {
        const select = document.getElementById('course-select');
        const form = document.getElementById('course-desc-form');
        const saveBtn = document.getElementById('save-desc-btn');

        if (select) {
            select.addEventListener('change', (e) => {
                const selectedOption = select.options[select.selectedIndex];
                if (e.target.value) {
                    form.style.display = 'block';
                    // Populate form (mock data)
                    const code = selectedOption.getAttribute('data-code');
                    const nameAr = selectedOption.getAttribute('data-name-ar');
                    const nameEn = selectedOption.getAttribute('data-name-en');

                    form.querySelector('[name="code"]').value = code;
                    form.querySelector('[name="title"]').value = t(nameAr, nameEn);
                    form.querySelector('[name="goal"]').value = ''; // Reset goal
                } else {
                    form.style.display = 'none';
                }
            });
        }

        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                this.showConfirmModal();
            });
        }
    },

    showConfirmModal: function () {
        const modal = new ConfirmModal({
            title: t('تأكيد الحفظ', 'Confirm Save'),
            message: t('هل تريد حفظ توصيف المقرر؟', 'Do you want to save the course description?'),
            onConfirm: () => {
                this.saveDescription();
            }
        });
        modal.show();
    },

    saveDescription: function () {
        // Mock save
        showToast(t('تم حفظ التوصيف بنجاح', 'Course description saved successfully'), 'success');
    }
};

window.CourseDescription = CourseDescription;
