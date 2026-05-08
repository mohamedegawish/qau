/**
 * Add Semester Courses Page
 * صفحة إضافة مقررات الفصل الدراسي
 */

const AddSemesterCourses = {
    currentYear: '2024-2025',
    currentSemester: 'fall',
    courses: [],

    init() {
        console.log('🚀 Initializing AddSemesterCourses...');
        this.loadSampleData();
        this.setupEventListeners();
        this.renderScheduleGrid();
    },

    loadSampleData() {
        // Sample course data
        this.courses = [
            { id: 1, code: 'CS101', nameAr: 'مقدمة في البرمجة', nameEn: 'Introduction to Programming', hours: 3, level: 1 },
            { id: 2, code: 'CS102', nameAr: 'هياكل البيانات', nameEn: 'Data Structures', hours: 3, level: 2 },
            { id: 3, code: 'CS201', nameAr: 'قواعد البيانات', nameEn: 'Database Systems', hours: 3, level: 3 },
            { id: 4, code: 'CS202', nameAr: 'الخوارزميات', nameEn: 'Algorithms', hours: 3, level: 3 }
        ];
    },

    setupEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('#save-schedule-btn')) {
                this.showConfirmModal();
            }
        });

        // Year and semester change
        const yearSelect = document.getElementById('academic-year-select');
        const semesterSelect = document.getElementById('semester-select');

        if (yearSelect) {
            yearSelect.addEventListener('change', (e) => {
                this.currentYear = e.target.value;
                this.renderScheduleGrid();
            });
        }

        if (semesterSelect) {
            semesterSelect.addEventListener('change', (e) => {
                this.currentSemester = e.target.value;
                this.renderScheduleGrid();
            });
        }
    },

    showConfirmModal() {
        const modal = new ConfirmModal({
            title: t('تأكيد حفظ الجدول', 'Confirm Schedule Save'),
            message: t('هل أنت متأكد من حفظ جدول المقررات للفصل الدراسي المحدد؟',
                'Are you sure you want to save the course schedule for the selected semester?'),
            confirmText: t('تأكيد الحفظ', 'Confirm Save'),
            cancelText: t('إلغاء', 'Cancel'),
            onConfirm: () => {
                this.saveSchedule();
            }
        });
        modal.show();
    },

    saveSchedule() {
        // Simulate save
        showToast(t('تم حفظ الجدول بنجاح', 'Schedule saved successfully'), 'success');
    },

    renderScheduleGrid() {
        const container = document.getElementById('schedule-grid');
        if (!container) return;

        const currentLang = getCurrentLang();

        let html = '<div class="schedule-grid-container">';
        html += `<h4 class="mb-3">${t('المقررات المتاحة', 'Available Courses')}</h4>`;
        html += '<div class="row">';

        this.courses.forEach(course => {
            const courseName = currentLang === 'ar' ? course.nameAr : course.nameEn;
            html += `
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5>${course.code} - ${courseName}</h5>
                            <p class="text-muted mb-2">
                                ${t('الساعات', 'Hours')}: ${course.hours} | 
                                ${t('المستوى', 'Level')}: ${course.level}
                            </p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="course-${course.id}">
                                <label class="form-check-label" for="course-${course.id}">
                                    ${t('إضافة للجدول', 'Add to Schedule')}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div></div>';
        container.innerHTML = html;
    }
};
