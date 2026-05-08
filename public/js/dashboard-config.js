// Add this to pages-config.js after the existing configurations

// Override the dashboard page
PAGE_CONFIG['dashboard'] = {
    type: 'quality-dashboard',
    titleAr: 'لوحة التحكم - نظام الجودة',
    titleEn: 'Dashboard - Quality System',
    descriptionAr: 'نظرة عامة على إحصائيات نظام الجودة',
    descriptionEn: 'Overview of Quality System statistics',
    stats: [
        {
            titleAr: 'البرامج الأكاديمية',
            titleEn: 'Academic Programs',
            value: '12',
            subtitleAr: 'برنامج نشط',
            subtitleEn: 'Active Programs',
            color: '#2563eb'
        },
        {
            titleAr: 'المقررات',
            titleEn: 'Courses',
            value: '156',
            subtitleAr: 'مقرر دراسي',
            subtitleEn: 'Total Courses',
            color: '#2563eb'
        },
        {
            titleAr: 'أعضاء هيئة التدريس',
            titleEn: 'Faculty Members',
            value: '89',
            subtitleAr: 'عضو هيئة تدريس',
            subtitleEn: 'Faculty Members',
            color: '#2563eb'
        },
        {
            titleAr: 'الطلاب',
            titleEn: 'Students',
            value: '2,450',
            subtitleAr: 'طالب مسجل',
            subtitleEn: 'Enrolled Students',
            color: '#2563eb'
        },
        {
            titleAr: 'الاستبيانات',
            titleEn: 'Surveys',
            value: '24',
            subtitleAr: 'استبيان نشط',
            subtitleEn: 'Active Surveys',
            color: '#2563eb'
        },
        {
            titleAr: 'التقارير',
            titleEn: 'Reports',
            value: '48',
            subtitleAr: 'تقرير منشور',
            subtitleEn: 'Published Reports',
            color: '#2563eb'
        }
    ],
    quickActions: [
        {
            titleAr: 'إضافة برنامج جديد',
            titleEn: 'Add New Program',
            page: 'program-definition'
        },
        {
            titleAr: 'إنشاء استبيان',
            titleEn: 'Create Survey',
            page: 'post-survey'
        },
        {
            titleAr: 'عرض التقارير',
            titleEn: 'View Reports',
            page: 'system-reports'
        },
        {
            titleAr: 'إدارة المستخدمين',
            titleEn: 'Manage Users',
            page: 'user-permissions'
        }
    ]
};
