/**
 * Course Reports Archive Page Script
 */

const CourseReportsArchive = {
    init: function () {
        this.renderTable();
        this.attachEventListeners();
    },

    renderTable: function () {
        const reportsData = [
            { id: 1, code: 'CS101', nameAr: 'مقدمة في علوم الحاسب', nameEn: 'Introduction to CS', semesterAr: 'الخريف 2023', semesterEn: 'Fall 2023', statusAr: 'معتمد', statusEn: 'Approved' },
            { id: 2, code: 'CS102', nameAr: 'برمجة 1', nameEn: 'Programming 1', semesterAr: 'الربيع 2023', semesterEn: 'Spring 2023', statusAr: 'معتمد', statusEn: 'Approved' },
            { id: 3, code: 'CS201', nameAr: 'هياكل بيانات', nameEn: 'Data Structures', semesterAr: 'الخريف 2023', semesterEn: 'Fall 2023', statusAr: 'قيد المراجعة', statusEn: 'Under Review' },
            { id: 4, code: 'IS201', nameAr: 'قواعد بيانات 1', nameEn: 'Database 1', semesterAr: 'الربيع 2023', semesterEn: 'Spring 2023', statusAr: 'معتمد', statusEn: 'Approved' }
        ];

        const displayData = reportsData.map(item => ({
            ...item,
            name: t(item.nameAr, item.nameEn),
            semester: t(item.semesterAr, item.semesterEn),
            status: t(item.statusAr, item.statusEn)
        }));

        this.table = new DataTable('reports-archive-table', {
            columns: [
                { key: 'code', label: t('الكود', 'Code'), sortable: true },
                { key: 'name', label: t('اسم المقرر', 'Course Name'), sortable: true },
                { key: 'semester', label: t('الفصل الدراسي', 'Semester'), sortable: true },
                { key: 'status', label: t('الحالة', 'Status'), sortable: true }
            ],
            data: displayData,
            actions: [
                {
                    name: 'view',
                    labelAr: 'عرض',
                    labelEn: 'View',
                    icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>',
                    handler: (row) => this.viewReport(row)
                },
                {
                    name: 'download',
                    labelAr: 'تحميل',
                    labelEn: 'Download',
                    icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"></path></svg>',
                    handler: (row) => this.downloadReport(row)
                }
            ]
        });
    },

    attachEventListeners: function () {
        const filters = ['department-filter', 'year-filter', 'semester-filter'];
        filters.forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('change', () => this.filterTable());
            }
        });
    },

    filterTable: function () {
        // Implement filtering logic here
        // For now just re-render mock data randomly filtered or same data
        console.log('Filtering table...');
        showToast(t('تم تحديث النتائج', 'Results updated'), 'info');
    },

    viewReport: function (row) {
        console.log('Viewing report:', row);
        // Navigate or show detailed view
    },

    downloadReport: function (row) {
        console.log('Downloading report:', row);
        showToast(t('جاري تحميل التقرير...', 'Downloading report...'), 'info');
    }
};

window.CourseReportsArchive = CourseReportsArchive;
