/**
 * Add Lecturers Page
 * صفحة إضافة المحاضرين
 */

const AddLecturers = {
    lecturers: [],
    courses: [],
    assignments: [],

    init() {
        console.log('🚀 Initializing AddLecturers...');
        this.loadSampleData();
        this.setupEventListeners();
        this.renderTable();
    },

    loadSampleData() {
        // Sample lecturers
        this.lecturers = [
            { id: 1, nameAr: 'د. أحمد محمد', nameEn: 'Dr. Ahmed Mohamed' },
            { id: 2, nameAr: 'د. فاطمة علي', nameEn: 'Dr. Fatima Ali' },
            { id: 3, nameAr: 'د. محمود حسن', nameEn: 'Dr. Mahmoud Hassan' }
        ];

        // Sample courses
        this.courses = [
            { id: 1, code: 'CS101', nameAr: 'مقدمة في البرمجة', nameEn: 'Introduction to Programming', hours: 3 },
            { id: 2, code: 'CS102', nameAr: 'هياكل البيانات', nameEn: 'Data Structures', hours: 3 },
            { id: 3, code: 'CS201', nameAr: 'قواعد البيانات', nameEn: 'Database Systems', hours: 3 },
            { id: 4, code: 'CS202', nameAr: 'الخوارزميات', nameEn: 'Algorithms', hours: 3 }
        ];

        // Sample assignments
        this.assignments = [
            { courseId: 1, lecturerId: 1 },
            { courseId: 2, lecturerId: 2 },
            { courseId: 3, lecturerId: 3 },
            { courseId: 4, lecturerId: 1 }
        ];
    },

    setupEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('#save-assignments-btn')) {
                this.showConfirmModal();
            }
        });
    },

    showConfirmModal() {
        const modal = new ConfirmModal({
            title: t('تأكيد توزيع المحاضرين', 'Confirm Lecturer Assignments'),
            message: t('هل أنت متأكد من حفظ توزيع المحاضرين على المقررات؟',
                'Are you sure you want to save the lecturer assignments for the courses?'),
            confirmText: t('تأكيد الحفظ', 'Confirm Save'),
            cancelText: t('إلغاء', 'Cancel'),
            onConfirm: () => {
                this.saveAssignments();
            }
        });
        modal.show();
    },

    saveAssignments() {
        showToast(t('تم حفظ التوزيع بنجاح', 'Assignments saved successfully'), 'success');
    },

    renderTable() {
        const currentLang = getCurrentLang();

        const tableData = this.courses.map(course => {
            const assignment = this.assignments.find(a => a.courseId === course.id);
            const lecturer = assignment ? this.lecturers.find(l => l.id === assignment.lecturerId) : null;

            return {
                code: course.code,
                course: currentLang === 'ar' ? course.nameAr : course.nameEn,
                lecturer: lecturer ? (currentLang === 'ar' ? lecturer.nameAr : lecturer.nameEn) : '-',
                hours: course.hours
            };
        });

        this.table = new DataTable('lecturers-table', {
            columns: [
                { key: 'code', label: t('كود المقرر', 'Course Code'), sortable: true },
                { key: 'course', label: t('اسم المقرر', 'Course Name'), sortable: true },
                { key: 'lecturer', label: t('المحاضر', 'Lecturer'), sortable: true },
                { key: 'hours', label: t('الساعات', 'Hours'), sortable: true }
            ],
            data: tableData,
            actions: ['edit'],
            onEdit: (row, index) => this.handleEdit(index)
        });
    },

    handleEdit(index) {
        const course = this.courses[index];
        const currentLang = getCurrentLang();

        // Create lecturer options
        const lecturerOptions = this.lecturers.map(lec => {
            const name = currentLang === 'ar' ? lec.nameAr : lec.nameEn;
            return { value: lec.id, label: name };
        });

        const assignment = this.assignments.find(a => a.courseId === course.id);
        const currentLecturerId = assignment ? assignment.lecturerId : null;

        const modal = new Modal({
            title: t('تعيين محاضر', 'Assign Lecturer'),
            fields: [
                {
                    type: 'select',
                    name: 'lecturerId',
                    labelAr: 'المحاضر',
                    labelEn: 'Lecturer',
                    required: true,
                    options: lecturerOptions,
                    value: currentLecturerId
                }
            ],
            onSubmit: (data) => {
                // Update assignment
                const existingIndex = this.assignments.findIndex(a => a.courseId === course.id);
                if (existingIndex >= 0) {
                    this.assignments[existingIndex].lecturerId = parseInt(data.lecturerId);
                } else {
                    this.assignments.push({
                        courseId: course.id,
                        lecturerId: parseInt(data.lecturerId)
                    });
                }
                this.renderTable();
                showToast(t('تم تحديث التعيين', 'Assignment updated'), 'success');
            }
        });

        modal.show();
    }
};
