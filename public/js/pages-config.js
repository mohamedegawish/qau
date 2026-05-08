// Configuration for Quality System Pages
// This file defines the structure, fields, and behavior for each page

const PAGE_CONFIG = {
    // ============================================
    // Dashboard (لوحة التحكم)
    // ============================================

    'dashboard': {
        type: 'quality-dashboard',
        titleAr: 'لوحة التحكم - نظام الجودة',
        titleEn: 'Dashboard - Quality System',
        descriptionAr: 'نظرة عامة على إحصائيات نظام الجودة',
        descriptionEn: 'Overview of Quality System statistics',
        stats: [
            {
                titleAr: 'البرامج الأكاديمية',
                titleEn: 'Academic Programs',
                value: '9',
                subtitleAr: 'برامج معتمدة',
                subtitleEn: 'Accredited Programs'
            },
            {
                titleAr: 'المقررات الدراسية',
                titleEn: 'Courses',
                value: '124',
                subtitleAr: 'مقرر نشط',
                subtitleEn: 'Active Courses'
            },
            {
                titleAr: 'أعضاء هيئة التدريس',
                titleEn: 'Faculty Members',
                value: '45',
                subtitleAr: 'عضو',
                subtitleEn: 'Member'
            },
            {
                titleAr: 'الطلاب',
                titleEn: 'Students',
                value: '1,250',
                subtitleAr: 'طالب مسجل',
                subtitleEn: 'Registered Student'
            },
            {
                titleAr: 'الاستبيانات',
                titleEn: 'Surveys',
                value: '5',
                subtitleAr: 'استبيانات نشطة',
                subtitleEn: 'Active Surveys'
            },
            {
                titleAr: 'التقارير',
                titleEn: 'Reports',
                value: '28',
                subtitleAr: 'تقرير تم إنشاؤه',
                subtitleEn: 'Reports Generated'
            }
        ],
        quickActions: [
            {
                titleAr: 'إضافة برنامج جديد',
                titleEn: 'Add New Program',
                page: 'program-definition'
            },
            {
                titleAr: 'تقارير المقررات',
                titleEn: 'Course Reports',
                page: 'course-reports'
            },
            {
                titleAr: 'نتائج الاستبيانات',
                titleEn: 'Survey Results',
                page: 'survey-results'
            },
            {
                titleAr: 'إعدادات النظام',
                titleEn: 'System Settings',
                page: 'system-settings'
            }
        ]
    },

    // ============================================
    // Academic Programs Module (البرامج الأكاديمية)
    // ============================================

    'program-definition': {
        type: 'dynamic',
        templatePath: 'pages/programs/program-definition.html',
        titleAr: 'تعريف البرامج',
        titleEn: 'Program Definition',
        descriptionAr: 'إدارة البرامج الأكاديمية',
        descriptionEn: 'Manage academic programs'
    },

    'output-type': {
        type: 'dynamic',
        templatePath: 'pages/programs/output-type.html',
        titleAr: 'تحديد نوع النواتج',
        titleEn: 'Output Type Definition',
        descriptionAr: 'إدارة أنواع نواتج التعلم المستهدفة',
        descriptionEn: 'Manage learning outcome types'
    },

    'learning-outcomes': {
        type: 'dynamic',
        templatePath: 'pages/programs/learning-outcomes.html',
        titleAr: 'نواتج التعليم المستهدفة',
        titleEn: 'Intended Learning Outcomes',
        descriptionAr: 'إدارة نواتج التعليم المستهدفة (ILOs)',
        descriptionEn: 'Manage Intended Learning Outcomes (ILOs)'
    },

    'program-description': {
        type: 'dynamic',
        templatePath: 'pages/programs/program-description.html',
        titleAr: 'توصيف البرنامج',
        titleEn: 'Program Description',
        descriptionAr: 'توصيف شامل للبرنامج الأكاديمي',
        descriptionEn: 'Comprehensive program description'
    },

    'skills-matrix': {
        type: 'dynamic',
        templatePath: 'pages/programs/skills-matrix.html',
        titleAr: 'مصفوفة المعارف والمهارات',
        titleEn: 'Skills Matrix',
        descriptionAr: 'مصفوفة تربط المقررات بنواتج التعلم',
        descriptionEn: 'Matrix linking courses to learning outcomes'
    },

    'program-reports': {
        type: 'dynamic',
        templatePath: 'pages/programs/program-reports.html',
        titleAr: 'تقارير البرامج',
        titleEn: 'Program Reports',
        descriptionAr: 'عرض وإنشاء تقارير البرامج',
        descriptionEn: 'View and generate program reports'
    },

    'program-report': {
        type: 'dynamic',
        templatePath: 'pages/programs/program-report.html',
        titleAr: 'تقرير البرنامج',
        titleEn: 'Program Report',
        descriptionAr: 'توليد تقرير شامل للبرنامج',
        descriptionEn: 'Generate comprehensive program report'
    },

    'export-reports': {
        type: 'js-rendered',
        titleAr: 'تصدير تقارير البرامج',
        titleEn: 'Export Program Reports',
        descriptionAr: 'تصدير التقارير بصيغ متعددة',
        descriptionEn: 'Export reports in multiple formats'
    },

    'reports-archive': {
        type: 'dynamic',
        templatePath: 'pages/programs/reports-archive.html',
        titleAr: 'أرشيف التقارير',
        titleEn: 'Reports Archive',
        descriptionAr: 'عرض وإدارة التقارير السابقة',
        descriptionEn: 'View and manage historical reports'
    },

    // ============================================
    // Courses Module (المقررات الدراسية)
    // ============================================

    'define-courses': {
        type: 'js-rendered',
        titleAr: 'تعريف المقررات',
        titleEn: 'Define Courses',
        descriptionAr: 'إدارة المقررات الدراسية',
        descriptionEn: 'Manage academic courses',
        templatePath: 'pages/courses/define-courses.html',
        scriptPath: 'js/pages/courses/define-courses.js'
    },

    'course-description': {
        type: 'js-rendered',
        titleAr: 'توصيف المقرر',
        titleEn: 'Course Description',
        descriptionAr: 'توصيف شامل للمقرر الدراسي',
        descriptionEn: 'Comprehensive course description',
        templatePath: 'pages/courses/course-description.html',
        scriptPath: 'js/pages/courses/course-description.js'
    },

    'course-learning-outcomes': {
        type: 'js-rendered',
        titleAr: 'نواتج التعلم للمقرر',
        titleEn: 'Course Learning Outcomes',
        descriptionAr: 'تحديد نواتج التعلم للمقرر',
        descriptionEn: 'Define course learning outcomes',
        templatePath: 'pages/courses/course-learning-outcomes.html',
        scriptPath: 'js/pages/courses/course-learning-outcomes.js'
    },

    'course-content': {
        type: 'js-rendered',
        titleAr: 'محتوى المقرر',
        titleEn: 'Course Content',
        descriptionAr: 'تحديد محتوى المقرر الدراسي',
        descriptionEn: 'Define course content',
        templatePath: 'pages/courses/course-content.html',
        scriptPath: 'js/pages/courses/course-content.js'
    },

    'teaching-strategies': {
        type: 'js-rendered',
        titleAr: 'استراتيجيات التدريس',
        titleEn: 'Teaching Strategies',
        descriptionAr: 'تحديد استراتيجيات التدريس',
        descriptionEn: 'Define teaching strategies',
        templatePath: 'pages/courses/teaching-strategies.html',
        scriptPath: 'js/pages/courses/teaching-strategies.js'
    },

    'assessment-methods': {
        type: 'js-rendered',
        titleAr: 'أساليب التقييم',
        titleEn: 'Assessment Methods',
        descriptionAr: 'تحديد أساليب التقييم',
        descriptionEn: 'Define assessment methods',
        templatePath: 'pages/courses/assessment-methods.html',
        scriptPath: 'js/pages/courses/assessment-methods.js'
    },

    'course-report': {
        type: 'js-rendered',
        titleAr: 'إعداد واعتماد تقرير المقرر',
        titleEn: 'Prepare and approve course report',
        descriptionAr: 'إعداد واعتماد تقرير المقرر',
        descriptionEn: 'Prepare and approve course report',
        templatePath: 'pages/courses/course-report.html',
        scriptPath: 'js/pages/courses/course-report.js'
    },

    'course-reports-archive': {
        type: 'js-rendered',
        titleAr: 'أرشيف تقارير المقررات',
        titleEn: 'Course Reports Archive',
        descriptionAr: 'أرشيف تقارير المقررات',
        descriptionEn: 'Course reports archive',
        templatePath: 'pages/courses/course-reports-archive.html',
        scriptPath: 'js/pages/courses/course-reports-archive.js'
    },

    // ============================================
    // Regulations Module (اللوائح)
    // ============================================

    'regulations-definition': {
        type: 'js-rendered',
        titleAr: 'تعريف اللوائح',
        titleEn: 'Define Regulations',
        descriptionAr: 'إدارة اللوائح الدراسية',
        descriptionEn: 'Manage academic regulations'
    },

    'courses-definition': {
        type: 'js-rendered',
        titleAr: 'تعريف المقررات باللائحة',
        titleEn: 'Define Regulation Courses',
        descriptionAr: 'ربط المقررات باللوائح',
        descriptionEn: 'Link courses to regulations'
    },

    // ============================================
    // Schedules Module (الجداول)
    // ============================================

    'current-regulation': {
        type: 'template',
        templatePath: 'pages/schedules/current-regulation.html',
        titleAr: 'اللائحة الحالية',
        titleEn: 'Current Regulation',
        descriptionAr: 'عرض اللائحة الحالية',
        descriptionEn: 'View current regulation'
    },

    'add-semester-courses': {
        type: 'js-rendered',
        titleAr: 'إضافة مقررات الفصل الدراسي',
        titleEn: 'Add Semester Courses',
        descriptionAr: 'تخطيط وتوزيع مقررات الفصل',
        descriptionEn: 'Plan and distribute semester courses',
        templatePath: 'pages/schedules/add-semester-courses.html',
        scriptPath: 'js/pages/schedules/add-semester-courses.js'
    },

    'add-lecturers': {
        type: 'js-rendered',
        titleAr: 'إضافة المحاضرين',
        titleEn: 'Add Lecturers',
        descriptionAr: 'توزيع أعضاء هيئة التدريس على المقررات',
        descriptionEn: 'Assign faculty members to courses',
        templatePath: 'pages/schedules/add-lecturers.html',
        scriptPath: 'js/pages/schedules/add-lecturers.js'
    },

    'schedule-reports': {
        type: 'js-rendered',
        titleAr: 'تقارير الجداول',
        titleEn: 'Schedule Reports',
        descriptionAr: 'عرض وطباعة جداول المحاضرات',
        descriptionEn: 'View and print lecture schedules',
        templatePath: 'pages/schedules/schedule-reports.html',
        scriptPath: 'js/pages/schedules/schedule-reports.js'
    },

    // ============================================
    // Faculty Module (أعضاء هيئة التدريس)
    // ============================================

    'faculty-members': {
        type: 'dynamic',
        templatePath: 'pages/faculty/faculty-members.html',
        titleAr: 'أعضاء هيئة التدريس',
        titleEn: 'Faculty Members',
        descriptionAr: 'إدارة بيانات أعضاء هيئة التدريس',
        descriptionEn: 'Manage faculty members'
    },

    'annual-plan': {
        type: 'dynamic',
        templatePath: 'pages/faculty/annual-plan.html',
        titleAr: 'الخطة السنوية',
        titleEn: 'Annual Plan',
        descriptionAr: 'إدارة الخطة السنوية للقسم',
        descriptionEn: 'Manage department annual plan'
    },

    'annual-report': {
        type: 'dynamic',
        templatePath: 'pages/faculty/annual-report.html',
        titleAr: 'التقرير السنوي',
        titleEn: 'Annual Report',
        descriptionAr: 'إعداد التقرير السنوي',
        descriptionEn: 'Prepare annual report'
    },

    'export-annual': {
        type: 'dynamic',
        templatePath: 'pages/faculty/export-annual.html',
        titleAr: 'تصدير الخطة والتقرير',
        titleEn: 'Export Plan & Report',
        descriptionAr: 'تصدير التقارير السنوية',
        descriptionEn: 'Export annual reports'
    },

    // ============================================
    // Students Module (الطلاب)
    // ============================================

    'student-data': {
        type: 'dynamic',
        templatePath: 'pages/students/student-data.html',
        titleAr: 'بيانات الطلاب',
        titleEn: 'Student Data',
        descriptionAr: 'إدارة سجلات الطلاب',
        descriptionEn: 'Manage student records'
    },

    // ============================================
    // Surveys Module (الاستبيانات - Cont.)
    // ============================================

    'surveys-list': {
        type: 'dynamic',
        templatePath: 'pages/surveys/surveys-list.html',
        titleAr: 'قائمة الاستبيانات',
        titleEn: 'Surveys List',
        descriptionAr: 'عرض جميع الاستبيانات',
        descriptionEn: 'View all surveys'
    },

    'survey-responses': {
        type: 'dynamic',
        templatePath: 'pages/surveys/survey-responses.html',
        titleAr: 'إجابات الاستبيان',
        titleEn: 'Survey Responses',
        descriptionAr: 'تحليل إجابات الاستبيان',
        descriptionEn: 'Analyze survey responses'
    },

    'block-results': {
        type: 'dynamic',
        templatePath: 'pages/surveys/block-results.html',
        titleAr: 'حجب النتائج',
        titleEn: 'Block Results',
        descriptionAr: 'حجب النتائج للطلاب المخالفين',
        descriptionEn: 'Block results for non-compliant students'
    },

    'survey-reports': {
        type: 'dynamic',
        templatePath: 'pages/surveys/survey-reports.html',
        titleAr: 'تقارير الاستبيانات',
        titleEn: 'Survey Reports',
        descriptionAr: 'تقارير إحصائية للاستبيانات',
        descriptionEn: 'Statistical survey reports'
    },

    // ============================================
    // Supervision & Reports (More)
    // ============================================

    'quality-reports': {
        type: 'dynamic',
        templatePath: 'pages/reports/quality-reports.html',
        titleAr: 'تقارير الجودة',
        titleEn: 'Quality Reports',
        descriptionAr: 'تقارير الجودة الشاملة',
        descriptionEn: 'Comprehensive quality reports'
    },

    'add-admin': {
        type: 'dynamic',
        templatePath: 'pages/settings/add-admin.html',
        titleAr: 'إضافة مسؤول',
        titleEn: 'Add Admin',
        descriptionAr: 'إضافة مسؤولين للنظام',
        descriptionEn: 'Add system administrators'
    },

    'student-data-extraction': {
        type: 'dynamic',
        templatePath: 'pages/settings/student-data-extraction.html',
        titleAr: 'استخراج بيانات الطلاب',
        titleEn: 'Extract Student Data',
        descriptionAr: 'تصدير بيانات الطلاب',
        descriptionEn: 'Export student data'
    },

    'post-survey': {
        type: 'dynamic',
        templatePath: 'pages/surveys/post-survey.html',
        titleAr: 'نشر استبيان',
        titleEn: 'Post Survey',
        descriptionAr: 'إنشاء ونشر استبيان جديد',
        descriptionEn: 'Create and post new survey'
    },

    'survey-results': {
        type: 'dynamic',
        templatePath: 'pages/surveys/survey-results.html',
        titleAr: 'نتائج الاستبيانات',
        titleEn: 'Survey Results',
        descriptionAr: 'عرض وتحليل نتائج الاستبيانات',
        descriptionEn: 'View and analyze survey results'
    },

    // ============================================
    // Reports Module (التقارير)
    // ============================================

    'system-reports': {
        type: 'dynamic',
        templatePath: 'pages/reports/system-reports.html',
        titleAr: 'تقارير النظام',
        titleEn: 'System Reports',
        descriptionAr: 'عرض تقارير النظام الشاملة',
        descriptionEn: 'View comprehensive system reports'
    },

    // ============================================
    // Settings Module (الإعدادات)
    // ============================================

    'user-permissions': {
        type: 'dynamic',
        templatePath: 'pages/settings/user-permissions.html',
        titleAr: 'صلاحيات المستخدمين',
        titleEn: 'User Permissions',
        descriptionAr: 'إدارة صلاحيات المستخدمين',
        descriptionEn: 'Manage user permissions'
    },

    'system-settings': {
        type: 'dynamic',
        templatePath: 'pages/settings/system-settings.html',
        titleAr: 'إعدادات النظام',
        titleEn: 'System Settings',
        descriptionAr: 'تكوين إعدادات النظام',
        descriptionEn: 'Configure system settings'
    }
};
