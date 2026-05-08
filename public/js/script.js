// Router Class
class Router {
    constructor() {
        this.currentPage = 'dashboard'; // Changed from 'login' to 'dashboard'
        this.isAuthenticated = true; // Changed from false to true
        this.currentLang = localStorage.getItem('lang') || 'en'; // Default to English after localization
    }

    navigate(page) {
        this.currentPage = page;
        this.render();
    }

    render() {
        // Hide all pages
        const allPages = document.querySelectorAll('.page');
        allPages.forEach(page => page.classList.add('hidden'));

        // Show the current page
        switch (this.currentPage) {
            case 'login':
                document.getElementById('loginPage')?.classList.remove('hidden');
                this.setupLoginHandlers();
                break;
            case 'register':
                document.getElementById('registerPage')?.classList.remove('hidden');
                this.setupRegisterHandlers();
                break;
            case 'dashboard':
                document.getElementById('dashboardPage')?.classList.remove('hidden');
                this.setupDashboardHandlers();
                this.updatePageContent('dashboard');
                break;
            default:
                document.getElementById('loginPage')?.classList.remove('hidden');
                this.setupLoginHandlers();
        }
    }

    setupLoginHandlers() {
        const loginForm = document.getElementById('loginForm');
        const goToRegister = document.getElementById('goToRegister');

        loginForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            fetch('api/auth_login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({ email, password })
            }).then(r => r.json()).then(res => {
                if (res.ok) {
                    this.isAuthenticated = true;
                    // Update top bar user info if available
                    const name = res.user?.full_name || '';
                    const dept = res.user?.department || '';
                    const initials = name ? name.split(' ').map(p => p[0]).join('').slice(0, 2).toUpperCase() : '';
                    document.querySelector('.user-avatar')?.replaceChildren(document.createTextNode(initials));
                    document.querySelector('.user-details h3')?.replaceChildren(document.createTextNode(name));
                    document.querySelector('.user-details p')?.replaceChildren(document.createTextNode(dept));
                    this.navigate('dashboard');
                } else {
                    alert(res.error || 'Login failed');
                }
            }).catch(() => alert('Network error'));
        });

        goToRegister?.addEventListener('click', (e) => {
            e.preventDefault();
            this.navigate('register');
        });
    }

    setupRegisterHandlers() {
        const registerForm = document.getElementById('registerForm');
        const goToLogin = document.getElementById('goToLogin');

        registerForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            const password = document.getElementById('passwordReg').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }

            const payload = {
                full_name: document.getElementById('fullName').value,
                department: document.getElementById('department').value,
                email: document.getElementById('emailReg').value,
                employee_id: document.getElementById('employeeId').value,
                password
            };

            fetch('api/auth_register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify(payload)
            }).then(r => r.json()).then(res => {
                if (res.ok) {
                    alert('Account created successfully!');
                    this.navigate('login');
                } else {
                    alert(res.error || 'Registration failed');
                }
            }).catch(() => alert('Network error'));
        });

        goToLogin?.addEventListener('click', (e) => {
            e.preventDefault();
            this.navigate('login');
        });
    }

    setupDashboardHandlers() {
        // Handle hierarchical navigation
        this.setupHierarchicalNavigation();

        // Handle language toggle
        const langToggle = document.getElementById('langToggle');
        langToggle?.addEventListener('click', () => {
            this.switchLanguage(this.currentLang === 'ar' ? 'en' : 'ar');
        });

        // Initialize language on page load
        this.applyLanguage();

        // Handle logout
        const logoutBtn = document.getElementById('logoutBtn');
        logoutBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            fetch('api/auth_logout.php', { method: 'POST', credentials: 'include' })
                .finally(() => {
                    this.isAuthenticated = false;
                    this.navigate('login');
                });
        });
    }

    setupHierarchicalNavigation() {
        // Handle parent menu item clicks (expand/collapse)
        const parentItems = document.querySelectorAll('.nav-item-parent');
        parentItems.forEach(parent => {
            const header = parent.querySelector('.nav-item-header');
            const submenu = parent.querySelector('.submenu');

            header?.addEventListener('click', (e) => {
                // If the click is on a link inside the header, don't toggle
                if (e.target.closest('a')) return;
                
                e.preventDefault();
                e.stopPropagation();

                // Toggle expanded state
                const isExpanded = parent.classList.contains('expanded');

                if (isExpanded) {
                    parent.classList.remove('expanded');
                    if (submenu) {
                        submenu.classList.remove('expanded');
                        submenu.classList.add('collapsed');
                    }
                } else {
                    parent.classList.add('expanded');
                    if (submenu) {
                        submenu.classList.remove('collapsed');
                        submenu.classList.add('expanded');
                    }
                }
            });
        });

        // Handle child menu item clicks (navigation)
        const childItems = document.querySelectorAll('.nav-item-child');
        childItems.forEach(item => {
            item.addEventListener('click', (e) => {
                const page = item.getAttribute('data-page');
                
                if (page) {
                    e.preventDefault();
                    
                    // Remove active class from all child items
                    childItems.forEach(child => child.classList.remove('active'));

                    // Add active class to clicked item
                    item.classList.add('active');

                    // Update page content and title
                    this.updatePageContent(page);
                    this.updateTopbarTitle(page);
                }
            });
        });

        // Handle legacy nav-item clicks (for backwards compatibility)
        const legacyItems = document.querySelectorAll('.nav-item[data-page]');
        legacyItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const page = item.getAttribute('data-page');

                legacyItems.forEach(nav => nav.classList.remove('active'));
                item.classList.add('active');

                this.updatePageContent(page);
                this.updateTopbarTitle(page);
            });
        });
    }

    updatePageContent(page) {
        const pageContent = document.getElementById('pageContent');
        if (!pageContent) return;

        // CHECK FOR DYNAMIC PAGE CONFIGURATION
        if (typeof PAGE_CONFIG !== 'undefined' && PAGE_CONFIG[page]) {
            this.renderDynamicPage(page, PAGE_CONFIG[page]);
            return;
        }

        // Convert kebab-case to camelCase for template ID
        const camelCasePage = page.replace(/-([a-z])/g, (g) => g[1].toUpperCase());
        const templateId = `template${camelCasePage.charAt(0).toUpperCase() + camelCasePage.slice(1)}`;
        let template = document.getElementById(templateId);

        // If no specific template exists, show default welcome page
        if (!template) {
            template = document.getElementById('templateDefault');
        }

        if (template) {
            pageContent.innerHTML = template.innerHTML;

            // Setup handlers for specific pages
            if (page === 'upload') {
                this.setupUploadHandlers();
            } else if (page === 'settings') {
                this.setupSettingsHandlers();
            } else if (page === 'correction') {
                this.setupCorrectionHandlers();
            } else if (page === 'results') {
                this.setupResultsHandlers();
            } else if (page === 'reports') {
                this.setupReportsHandlers();
            } else if (page === 'students' || page === 'student-data') {
                this.setupStudentsHandlers();
            } else if (page === 'dashboard') {
                this.loadDashboardData();
            } else if (page === 'program-definition') {
                // Load Program Definition page
                if (typeof ProgramDefinition !== 'undefined') {
                    ProgramDefinition.init();
                }
            } else if (page === 'output-type') {
                // Load Output Type page
                if (typeof OutputType !== 'undefined') {
                    OutputType.init();
                }
            } else if (page === 'learning-outcomes') {
                // Load Learning Outcomes page
                if (typeof LearningOutcomes !== 'undefined') {
                    LearningOutcomes.init();
                }
            } else if (page === 'program-description') {
                // Load Program Description page
                if (typeof ProgramDescription !== 'undefined') {
                    ProgramDescription.init();
                }
            } else if (page === 'skills-matrix') {
                // Load Skills Matrix page
                if (typeof SkillsMatrix !== 'undefined') {
                    SkillsMatrix.init();
                }
            } else if (page === 'program-reports') {
                // Load Program Reports page
                if (typeof ProgramReports !== 'undefined') {
                    ProgramReports.init();
                }
            } else if (page === 'program-report') {
                // Load Program Report page
                if (typeof ProgramReport !== 'undefined') {
                    ProgramReport.init();
                }
            } else if (page === 'reports-archive') {
                // Load Reports Archive page
                if (typeof ReportsArchive !== 'undefined') {
                    ReportsArchive.init();
                }
            }
        }
    }

    async renderDynamicPage(pageName, config) {
        const pageContent = document.getElementById('pageContent');
        const lang = this.currentLang;

        console.log('🔍 renderDynamicPage called:', pageName, 'config:', config);

        // Handle JS-rendered pages (no HTML template, pure JavaScript)
        if (config.type === 'js-rendered') {
            console.log('✅ JS-rendered page detected:', pageName);

            // DON'T initialize here - wait for HTML to load first!
            // Initialization happens in templatePath block below
        }

        // Handle regulations pages (special case - already working)
        if (config.type === 'js-rendered' && !config.templatePath) {
            if (pageName === 'regulations-definition' && typeof RegulationsDefinition !== 'undefined') {
                console.log('🚀 Initializing RegulationsDefinition...');
                RegulationsDefinition.init();
                return;
            } else if (pageName === 'courses-definition' && typeof CoursesDefinition !== 'undefined') {
                console.log('🚀 Initializing CoursesDefinition...');
                CoursesDefinition.init();
                return;
            } else {
                console.error('❌ Page object not found for:', pageName);
            }
        }

        // NEW: Support for external HTML templates
        if (config.templatePath) {
            try {
                const response = await fetch(config.templatePath);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                const html = await response.text();
                pageContent.innerHTML = html;

                // Update language after loading template (using global function)
                const currentLang = getCurrentLang();
                document.querySelectorAll('[data-ar][data-en]').forEach(el => {
                    const text = currentLang === 'ar' ? el.getAttribute('data-ar') : el.getAttribute('data-en');
                    if (text) el.textContent = text;
                });

                // Initialize page script AFTER HTML is loaded (for js-rendered pages)
                if (config.type === 'js-rendered' && config.scriptPath) {
                    // Wait for DOM to be fully ready
                    setTimeout(() => {
                        if (pageName === 'add-semester-courses' && typeof AddSemesterCourses !== 'undefined') {
                            console.log('🚀 Initializing AddSemesterCourses...');
                            AddSemesterCourses.init();
                        } else if (pageName === 'add-lecturers' && typeof AddLecturers !== 'undefined') {
                            console.log('🚀 Initializing AddLecturers...');
                            AddLecturers.init();
                        } else if (pageName === 'schedule-reports' && typeof ScheduleReports !== 'undefined') {
                            console.log('🚀 Initializing ScheduleReports...');
                            ScheduleReports.init();
                            // Courses Section
                        } else if (pageName === 'define-courses' && typeof DefineCourses !== 'undefined') {
                            console.log('🚀 Initializing DefineCourses...');
                            DefineCourses.init();
                        } else if (pageName === 'course-description' && typeof CourseDescription !== 'undefined') {
                            console.log('🚀 Initializing CourseDescription...');
                            CourseDescription.init();
                        } else if (pageName === 'course-learning-outcomes' && typeof CourseLearningOutcomes !== 'undefined') {
                            console.log('🚀 Initializing CourseLearningOutcomes...');
                            CourseLearningOutcomes.init();
                        } else if (pageName === 'course-content' && typeof CourseContent !== 'undefined') {
                            console.log('🚀 Initializing CourseContent...');
                            CourseContent.init();
                        } else if (pageName === 'teaching-strategies' && typeof TeachingStrategies !== 'undefined') {
                            console.log('🚀 Initializing TeachingStrategies...');
                            TeachingStrategies.init();
                        } else if (pageName === 'assessment-methods' && typeof AssessmentMethods !== 'undefined') {
                            console.log('🚀 Initializing AssessmentMethods...');
                            AssessmentMethods.init();
                        } else if (pageName === 'course-report' && typeof CourseReport !== 'undefined') {
                            console.log('🚀 Initializing CourseReport...');
                            CourseReport.init();
                        } else if (pageName === 'course-reports-archive' && typeof CourseReportsArchive !== 'undefined') {
                            console.log('🚀 Initializing CourseReportsArchive...');
                            CourseReportsArchive.init();
                        }
                    }, 150);
                }

                return;
            } catch (error) {
                console.error('Error loading template:', error);
                pageContent.innerHTML = `<div class="alert alert-danger">Error loading page template: ${error.message}</div>`;
                return;
            }
        }

        // SPECIAL HANDLING FOR QUALITY DASHBOARD
        if (config.type === 'quality-dashboard') {
            this.renderQualityDashboard(config, lang);
            return;
        }

        let html = `
            <div class="card">
                <div class="card-body">
                    <h2 style="margin: 0 0 16px 0; color: var(--text-primary); font-size: 1.5rem;">${lang === 'ar' ? config.titleAr : config.titleEn}</h2>
                    ${config.descriptionAr ? `<p style="margin-bottom: 20px; color: var(--text-secondary);">${lang === 'ar' ? config.descriptionAr : config.descriptionEn}</p>` : ''}
        `;

        if (config.type === 'crud' || config.type === 'form-table') {
            html += this.generateForm(config.fields, lang);
            html += '<div class="actions-group"><button class="btn btn-primary">' + (lang === 'ar' ? 'حفظ' : 'Save') + '</button></div>';
            html += '<hr class="my-4">';
            html += this.generateTable(config.columns, lang);
        } else if (config.type === 'form') {
            html += this.generateForm(config.fields, lang);
            html += '<div class="actions-group"><button class="btn btn-primary">' + (lang === 'ar' ? 'حفظ' : 'Save') + '</button></div>';
        } else if (config.type === 'list') {
            html += this.generateTable(config.columns, lang);
        } else if (config.type === 'dashboard') {
            html += `<div class="grid-3">`;
            config.buttons.forEach(btn => {
                html += `
                    <button class="btn ${btn.class} btn-lg">
                        ${lang === 'ar' ? btn.textAr : btn.textEn}
                    </button>
                `;
            });
            html += `</div>`;
        } else if (config.type === 'complex-form') {
            config.sections.forEach(section => {
                html += `
                   <div class="form-group mb-4">
                       <label class="form-label fw-bold" style="font-size: 1.1em; border-bottom: 2px solid #eee; padding-bottom: 5px; display:block;">
                           ${lang === 'ar' ? section.titleAr : section.titleEn}
                       </label>
                       ${section.type === 'textarea' ? '<textarea class="form-control" rows="4"></textarea>' : ''}
                   </div>
               `;
            });
            html += '<div class="actions-group"><button class="btn btn-primary">' + (lang === 'ar' ? 'حفظ' : 'Save') + '</button></div>';
        }

        html += `
                </div>
            </div>
        `;

        pageContent.innerHTML = html;
    }

    renderQualityDashboard(config, lang) {
        const pageContent = document.getElementById('pageContent');

        let html = `
            <div style="margin-bottom: 24px;">
                <h2 style="margin: 0 0 8px 0; color: var(--text-primary);">${lang === 'ar' ? config.titleAr : config.titleEn}</h2>
                <p style="color: var(--text-secondary); margin: 0;">${lang === 'ar' ? config.descriptionAr : config.descriptionEn}</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid-3" style="margin-bottom: 32px;">
        `;

        config.stats.forEach(stat => {
            html += `
                <div class="card" style="border-left: 4px solid #3E5879;">
                    <div class="card-body" style="padding: 20px;">
                        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 8px;">
                            ${lang === 'ar' ? stat.titleAr : stat.titleEn}
                        </div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 4px;">
                            ${stat.value}
                        </div>
                        <div style="font-size: 0.85rem; color: var(--text-secondary);">
                            ${lang === 'ar' ? stat.subtitleAr : stat.subtitleEn}
                        </div>
                    </div>
                </div>
            `;
        });

        html += `
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">${lang === 'ar' ? 'إجراءات سريعة' : 'Quick Actions'}</h3>
                </div>
                <div class="card-body">
                    <div class="grid-4">
        `;

        config.quickActions.forEach(action => {
            html += `
                <button class="btn btn-primary" onclick="router.navigateToPage('${action.page}')" style="padding: 16px;">
                    ${lang === 'ar' ? action.titleAr : action.titleEn}
                </button>
            `;
        });

        html += `
                    </div>
                </div>
            </div>
        `;

        pageContent.innerHTML = html;
    }

    navigateToPage(page) {
        // Find the navigation item and click it
        const navItem = document.querySelector(`[data-page="${page}"]`);
        if (navItem) {
            navItem.click();
        }
    }

    generateForm(fields, lang) {
        let html = '<div class="grid-2">';

        fields.forEach(field => {
            const label = lang === 'ar' ? field.labelAr : field.labelEn;
            const placeholder = field.placeholderAr ? (lang === 'ar' ? field.placeholderAr : field.placeholderEn) : '';

            html += `
                <div class="form-group" style="${field.type === 'textarea' ? 'grid-column: span 2' : ''}">
                    <label class="form-label">${label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
            `;

            if (field.type === 'select') {
                html += `<select class="form-control"><option value="">${lang === 'ar' ? 'اختر...' : 'Select...'}</option>`;
                field.options.forEach(opt => {
                    // Handle object options or string options
                    const val = typeof opt === 'object' ? opt.value : opt;
                    const txt = typeof opt === 'object' ? (lang === 'ar' ? opt.labelAr : opt.labelEn) : opt;
                    html += `<option value="${val}">${txt}</option>`;
                });
                html += `</select>`;
            } else if (field.type === 'textarea') {
                html += `<textarea class="form-control" rows="${field.rows || 3}" placeholder="${placeholder}"></textarea>`;
            } else if (field.type === 'radio') {
                html += `<div class="d-flex gap-3 mt-2">`;
                field.options.forEach(opt => {
                    html += `
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="${field.name}" id="${field.name}_${opt.value}" value="${opt.value}">
                            <label class="form-check-label" for="${field.name}_${opt.value}">
                                ${lang === 'ar' ? opt.labelAr : opt.labelEn}
                            </label>
                        </div>
                    `;
                });
                html += `</div>`;
            } else {
                html += `<input type="${field.type}" class="form-control" placeholder="${placeholder}">`;
            }

            html += `</div>`;
        });

        html += '</div>';
        return html;
    }

    generateTable(columns, lang) {
        if (!columns) return '';

        let html = `
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
        `;

        columns.forEach(col => {
            html += `<th>${lang === 'ar' ? col.headerAr : col.headerEn}</th>`;
        });

        html += `
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="${columns.length}" class="text-center text-muted p-4">
                                ${lang === 'ar' ? 'لا توجد بيانات متاحة' : 'No data available'}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;

        return html;
    }

    getIcon(name) {
        const icons = {
            'file-pdf': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>',
            'file-excel': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="16" y2="17"></line></svg>',
            'file-word': '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>'
        };
        return icons[name] || '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle></svg>';
    }

    updateTopbarTitle(page) {
        const mainHeader = document.querySelector('.main-header h2');
        if (!mainHeader) return;

        const titleMap = {
            // Academic Programs
            'program-definition': 'تعريف البرامج',
            'output-type': 'تحديد نوع النواتج',
            'learning-outcomes': 'نواتج التعليم المستهدفة',
            'program-description': 'توصيف البرنامج',
            'skills-matrix': 'مصفوفة المعارف والمهارات',
            'program-report': 'تقرير البرنامج',
            'export-program-reports': 'تصدير تقارير البرمامج',
            'program-reports': 'تقارير البرامج',

            // Regulations & Courses
            'regulations-definition': 'تعريف اللوائح',
            'courses-definition': 'تعريف المقررات',

            // Schedules
            'current-regulation': 'اللائحة الحالية',
            'add-semester-courses': 'إضافة مقررات الفصل الدراسي',
            'add-lecturers': 'إضافة المحاضرين',
            'schedule-reports': 'تقارير الجداول',

            // Courses
            'course-responsible': 'المسؤول عن توصيف المقرر',
            'course-description': 'توصيف المقرر',
            'course-report': 'تقرير المقرر',

            // Faculty
            'faculty-members': 'هيئة التدريس',
            'annual-plan': 'الخطة السنوية',
            'annual-report': 'التقرير السنوي',
            'export-annual': 'تصدير التقرير والخطة السنويه',

            // Students
            'student-data': 'بيانات الطلاب',

            // Surveys
            'surveys-list': 'استبيانات',
            'post-survey': 'طرح استبيان',
            'survey-responses': 'عرض إجابات الاستبيان',
            'block-results': 'حجب النتيجة لعد اكمال الاستبيان',
            'survey-reports': 'تقارير الاستبيانات',

            // Reports & Statistics
            'system-reports': 'تقارير واحصائيات النظام',
            'quality-reports': 'تقارير واحصائيات الجودة',

            // Supervision
            'user-permissions': 'حقوق مستخدمين',
            'add-admin': 'إضافة مسؤول',
            'student-data-extraction': 'بيانات الطلاب',

            // Legacy pages
            dashboard: 'Dashboard',
            upload: 'Upload Exams',
            correction: 'Exam Correction',
            results: 'Results',
            students: 'Students',
            reports: 'Reports',
            settings: 'Settings'
        };

        mainHeader.textContent = titleMap[page] || 'نظام الجودة';
    }

    // Language Switching Methods
    switchLanguage(lang) {
        this.currentLang = lang;
        localStorage.setItem('lang', lang);
        this.applyLanguage();

        // Dispatch event for dynamic pages to re-render
        document.dispatchEvent(new CustomEvent('languageChanged', { detail: { lang } }));
    }

    applyLanguage() {
        const lang = this.currentLang;

        // Update document direction and class
        document.documentElement.lang = lang;
        document.body.className = lang === 'ar' ? 'rtl' : 'ltr';

        // Update language toggle button text
        const currentLangSpan = document.getElementById('currentLang');
        if (currentLangSpan) {
            currentLangSpan.textContent = lang === 'ar' ? 'العربية' : 'English';
        }

        console.log(`Language applied: ${lang}, Body class: ${document.body.className}`);

        // Update ALL elements with data-ar/data-en attributes
        document.querySelectorAll('[data-ar][data-en]').forEach(el => {
            el.textContent = lang === 'ar' ? el.dataset.ar : el.dataset.en;
        });

        // Update placeholders
        document.querySelectorAll('[data-placeholder-ar][data-placeholder-en]').forEach(el => {
            el.placeholder = lang === 'ar' ? el.dataset.placeholderAr : el.dataset.placeholderEn;
        });

        // Update titles (tooltips)
        document.querySelectorAll('[data-title-ar][data-title-en]').forEach(el => {
            el.title = lang === 'ar' ? el.dataset.titleAr : el.dataset.titleEn;
        });

        // Update navigation labels (legacy support)
        this.updateNavigationLabels();

        // Update page title if on a specific page
        if (this.currentPage) {
            this.updateTopbarTitle(this.currentPage);
        }
    }

    updateNavigationLabels() {
        const lang = this.currentLang;

        // Update main navigation headers
        document.querySelectorAll('.nav-item-header[data-label-ar][data-label-en]').forEach(header => {
            const label = header.querySelector('.nav-label');
            if (label) {
                label.textContent = lang === 'ar' ? header.dataset.labelAr : header.dataset.labelEn;
            }
        });

        // Update child navigation items (if they have bilingual labels)
        document.querySelectorAll('.nav-item-child[data-label-ar][data-label-en]').forEach(item => {
            item.textContent = lang === 'ar' ? item.dataset.labelAr : item.dataset.labelEn;
        });
    }

    setupUploadHandlers() {
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const fileList = document.getElementById('fileList');
        const uploadForm = document.getElementById('uploadForm');
        const clearFilesBtn = document.getElementById('clearFiles');

        let selectedFiles = [];
        let answerKeyFile = null; // NEW: Store answer key file

        // Answer Key Upload Handlers (NEW)
        const answerKeyUploadArea = document.getElementById('answerKeyUploadArea');
        const answerKeyInput = document.getElementById('answerKeyInput');
        const answerKeyFileName = document.getElementById('answerKeyFileName');

        answerKeyUploadArea?.addEventListener('click', () => answerKeyInput?.click());

        answerKeyUploadArea?.addEventListener('dragover', (e) => {
            e.preventDefault();
            answerKeyUploadArea.classList.add('dragover');
        });

        answerKeyUploadArea?.addEventListener('dragleave', () => {
            answerKeyUploadArea.classList.remove('dragover');
        });

        answerKeyUploadArea?.addEventListener('drop', (e) => {
            e.preventDefault();
            answerKeyUploadArea.classList.remove('dragover');
            if (e.dataTransfer.files.length > 0) {
                handleAnswerKeyFile(e.dataTransfer.files[0]);
            }
        });

        answerKeyInput?.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleAnswerKeyFile(e.target.files[0]);
            }
        });

        const handleAnswerKeyFile = (file) => {
            // Check file size (10MB max)
            if (file.size > 10 * 1024 * 1024) {
                alert('Answer key file is too large. Maximum size is 10MB.');
                return;
            }
            answerKeyFile = file;
            if (answerKeyFileName) {
                answerKeyFileName.innerHTML = `<strong>Selected:</strong> ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            }
        };


        uploadArea?.addEventListener('click', () => fileInput?.click());

        uploadArea?.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea?.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea?.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = Array.from(e.dataTransfer.files);
            handleFiles(files);
        });

        fileInput?.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            handleFiles(files);
        });

        const handleFiles = (files) => {
            selectedFiles = [...selectedFiles, ...files];
            renderFileList();
        };

        const renderFileList = () => {
            if (!fileList) return;

            if (selectedFiles.length === 0) {
                fileList.innerHTML = '';
                return;
            }


            fileList.innerHTML = selectedFiles.map((file, index) => `
                <div class="file-item">
                    <div class="file-info">
                        <div class="file-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg></div>
                        <div class="file-details">
                            <h4>${file.name}</h4>
                            <p>${(file.size / 1024 / 1024).toFixed(2)} MB</p>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-danger" onclick="window.removeFile(${index})">Remove</button>
                </div>
            `).join('');
        };

        window.removeFile = (index) => {
            selectedFiles.splice(index, 1);
            renderFileList();
        };

        clearFilesBtn?.addEventListener('click', () => {
            selectedFiles = [];
            renderFileList();
            if (fileInput) fileInput.value = '';

            // Clear answer key (NEW)
            answerKeyFile = null;
            if (answerKeyInput) answerKeyInput.value = '';
            if (answerKeyFileName) answerKeyFileName.innerHTML = '';
        });

        uploadForm?.addEventListener('submit', (e) => {
            e.preventDefault();

            if (selectedFiles.length === 0) {
                alert('Please select at least one file to upload');
                return;
            }

            const fd = new FormData();
            fd.append('exam_name', document.getElementById('examName').value);
            fd.append('exam_date', document.getElementById('examDate').value);
            fd.append('exam_type', document.getElementById('examType').value);
            selectedFiles.forEach((f) => fd.append('files[]', f));

            // Add answer key if selected (NEW)
            if (answerKeyFile) {
                fd.append('answer_key', answerKeyFile);
            }

            fetch('api/upload_exam.php', {
                method: 'POST',
                body: fd,
                credentials: 'include'
            }).then(r => r.json()).then(res => {
                if (res.ok) {
                    alert(`Uploaded ${res.files.length} file(s) to exam #${res.exam_id}`);
                    selectedFiles = [];
                    renderFileList();
                    uploadForm.reset();
                    if (fileInput) fileInput.value = '';
                } else {
                    alert(res.error || 'Upload failed');
                }
            }).catch(() => alert('Network error'));
        });
    }

    setupSettingsHandlers() {
        const settingsForm = document.getElementById('settingsForm');

        settingsForm?.addEventListener('submit', (e) => {
            e.preventDefault();

            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmNewPassword = document.getElementById('confirmNewPassword').value;

            if (newPassword && newPassword !== confirmNewPassword) {
                alert('New passwords do not match!');
                return;
            }

            const payload = {
                full_name: document.getElementById('settingsName').value,
                department: document.getElementById('settingsDepartment').value,
                email: document.getElementById('settingsEmail').value,
                current_password: currentPassword,
                new_password: newPassword
            };

            fetch('api/settings_update.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify(payload)
            }).then(r => r.json()).then(res => {
                if (res.ok) {
                    alert('Settings saved successfully!');
                } else {
                    alert(res.error || 'Failed to save settings');
                }
            }).catch(() => alert('Network error'));
        });
    }

    setupCorrectionHandlers() {
        const studentSelect = document.getElementById('studentSelect');
        const selectedStudentInfo = document.getElementById('selectedStudentInfo');
        const startCorrectionBtn = document.getElementById('startCorrectionBtn');
        const studentSelectionCard = document.getElementById('studentSelectionCard');
        const correctionContentCard = document.getElementById('correctionContentCard');

        let studentsList = [];
        let selectedStudent = null;
        let allStudentIds = []; // Store all student IDs from ZIP files

        // Load student IDs from ZIP/RAR files
        const loadStudentIdsFromZips = () => {
            console.log('Loading student IDs from ZIP files...');
            fetch('api/get_zip_files.php', {
                method: 'GET',
                credentials: 'include'
            })
                .then(r => {
                    console.log('Response status:', r.status);
                    return r.json();
                })
                .then(res => {
                    console.log('ZIP files response:', res);
                    if (res.ok && res.files) {
                        // Collect all student IDs from all ZIP files
                        allStudentIds = [];
                        res.files.forEach(file => {
                            console.log(`Processing file: ${file.file_name}, found ${file.total_students} student IDs`);
                            if (file.student_ids && file.student_ids.length > 0) {
                                file.student_ids.forEach(sid => {
                                    if (!allStudentIds.find(s => s.student_id === sid)) {
                                        allStudentIds.push({
                                            student_id: sid,
                                            file_id: file.file_id,
                                            exam_id: file.exam_id,
                                            exam_name: file.exam_name,
                                            file_name: file.file_name
                                        });
                                    }
                                });
                            }
                        });

                        console.log(`Total unique student IDs found: ${allStudentIds.length}`);

                        // Also load students from database
                        loadStudentsFromDatabase();
                    } else {
                        console.log('No ZIP files found or error:', res.error);
                        // If no ZIP files, just load from database
                        loadStudentsFromDatabase();
                    }
                })
                .catch(err => {
                    console.error('Error loading ZIP files:', err);
                    // On error, just load from database
                    loadStudentsFromDatabase();
                });
        };

        // Load students list from database
        const loadStudentsFromDatabase = () => {
            fetch('api/students_list.php', {
                method: 'GET',
                credentials: 'include'
            })
                .then(r => r.json())
                .then(res => {
                    if (res.ok && res.students) {
                        studentsList = res.students;
                        populateStudentSelect();
                    } else {
                        // Even if database fails, show IDs from ZIP files
                        populateStudentSelect();
                    }
                })
                .catch(() => {
                    // Even on error, show IDs from ZIP files
                    populateStudentSelect();
                });
        };

        // Populate student select dropdown
        const populateStudentSelect = () => {
            if (!studentSelect) return;

            // Clear existing options
            studentSelect.innerHTML = '<option value="">-- Select a student ID --</option>';

            // First, add student IDs from ZIP files
            if (allStudentIds.length > 0) {
                // Group by exam if multiple exams
                const groupedByExam = {};
                allStudentIds.forEach(item => {
                    const key = `${item.exam_id}_${item.exam_name}`;
                    if (!groupedByExam[key]) {
                        groupedByExam[key] = {
                            exam_id: item.exam_id,
                            exam_name: item.exam_name,
                            student_ids: []
                        };
                    }
                    if (!groupedByExam[key].student_ids.find(s => s.student_id === item.student_id)) {
                        groupedByExam[key].student_ids.push({
                            student_id: item.student_id,
                            file_id: item.file_id,
                            file_name: item.file_name
                        });
                    }
                });

                // Add optgroup for each exam
                Object.values(groupedByExam).forEach(group => {
                    const optgroup = document.createElement('optgroup');
                    optgroup.label = `${group.exam_name} (${group.student_ids.length} students)`;

                    group.student_ids.forEach(item => {
                        // Try to find student info from database
                        const dbStudent = studentsList.find(s => s.student_number === item.student_id);
                        const option = document.createElement('option');
                        option.value = dbStudent ? dbStudent.id : `zip_${item.student_id}_${item.exam_id}_${item.file_id}`;
                        option.textContent = dbStudent
                            ? `${dbStudent.full_name} (${item.student_id})`
                            : `Student ID: ${item.student_id} (from ${item.file_name})`;
                        option.setAttribute('data-student-id', item.student_id);
                        option.setAttribute('data-student-name', dbStudent ? dbStudent.full_name : `Student ${item.student_id}`);
                        option.setAttribute('data-student-dept', dbStudent ? (dbStudent.department || '-') : '-');
                        option.setAttribute('data-exam-id', group.exam_id);
                        option.setAttribute('data-file-id', item.file_id);
                        option.setAttribute('data-is-zip', 'true');
                        optgroup.appendChild(option);
                    });

                    studentSelect.appendChild(optgroup);
                });
            }

            // Then add students from database (if not already added)
            if (studentsList.length > 0) {
                const existingIds = new Set(allStudentIds.map(s => s.student_id));
                const dbOnlyStudents = studentsList.filter(s => !existingIds.has(s.student_number));

                if (dbOnlyStudents.length > 0) {
                    const optgroup = document.createElement('optgroup');
                    optgroup.label = `Other Students (${dbOnlyStudents.length})`;

                    dbOnlyStudents.forEach(student => {
                        const option = document.createElement('option');
                        option.value = student.id;
                        option.textContent = `${student.full_name} (${student.student_number})`;
                        option.setAttribute('data-student-id', student.student_number);
                        option.setAttribute('data-student-name', student.full_name);
                        option.setAttribute('data-student-dept', student.department || '-');
                        option.setAttribute('data-is-zip', 'false');
                        optgroup.appendChild(option);
                    });

                    studentSelect.appendChild(optgroup);
                }
            }

            // If no students at all
            if (allStudentIds.length === 0 && studentsList.length === 0) {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = '-- No students found. Please upload a ZIP file first --';
                option.disabled = true;
                studentSelect.appendChild(option);
            }
        };

        // Handle student selection change
        studentSelect?.addEventListener('change', (e) => {
            const selectedOption = e.target.options[e.target.selectedIndex];
            if (e.target.value === '' || !selectedOption) {
                selectedStudentInfo.style.display = 'none';
                startCorrectionBtn.disabled = true;
                selectedStudent = null;
                return;
            }

            const isFromZip = selectedOption.getAttribute('data-is-zip') === 'true';
            const studentIdStr = selectedOption.getAttribute('data-student-id');
            const examId = selectedOption.getAttribute('data-exam-id') || '';
            const fileId = selectedOption.getAttribute('data-file-id') || '';

            selectedStudent = {
                id: isFromZip ? null : e.target.value, // null if from ZIP (we'll use student_id string)
                student_id: studentIdStr,
                full_name: selectedOption.getAttribute('data-student-name'),
                department: selectedOption.getAttribute('data-student-dept'),
                exam_id: examId,
                file_id: fileId,
                is_from_zip: isFromZip
            };

            // Show selected student info
            document.getElementById('selectedStudentName').textContent = selectedStudent.full_name;
            document.getElementById('selectedStudentId').textContent = selectedStudent.student_id;
            document.getElementById('selectedStudentDept').textContent = selectedStudent.department;
            selectedStudentInfo.style.display = 'block';
            startCorrectionBtn.disabled = false;
        });

        // Handle start correction button
        startCorrectionBtn?.addEventListener('click', () => {
            if (!selectedStudent) {
                alert('Please select a student first');
                return;
            }

            // Hide selection card and show correction content
            if (studentSelectionCard) studentSelectionCard.style.display = 'none';
            if (correctionContentCard) correctionContentCard.style.display = 'block';

            // Update correction content with selected student info
            document.getElementById('correctionStudentName').textContent = selectedStudent.full_name;
            document.getElementById('correctionStudentId').textContent = selectedStudent.student_id;

            // Load correction data for the selected student
            // If from ZIP, use student_id string and exam_id/file_id
            if (selectedStudent.is_from_zip) {
                loadCorrectionDataFromZip(selectedStudent.student_id, selectedStudent.exam_id, selectedStudent.file_id);
            } else {
                loadCorrectionData(selectedStudent.id);
            }
        });

        // Handle back to student selection button
        const backToStudentSelectionBtn = document.getElementById('backToStudentSelection');
        backToStudentSelectionBtn?.addEventListener('click', () => {
            // Show selection card and hide correction content
            if (studentSelectionCard) studentSelectionCard.style.display = 'block';
            if (correctionContentCard) correctionContentCard.style.display = 'none';

            // Reset selection
            if (studentSelect) studentSelect.value = '';
            selectedStudentInfo.style.display = 'none';
            startCorrectionBtn.disabled = true;
            selectedStudent = null;
        });

        // Load correction data for a student from ZIP file
        const loadCorrectionDataFromZip = (studentIdStr, examId, fileId) => {
            // Show loading state
            const correctionContent = document.getElementById('correctionContentCard');
            if (correctionContent) {
                correctionContent.innerHTML = '<div style="padding: 24px; text-align: center;"><p>Loading correction data...</p></div>';
            }

            // First, try to find student in database by student_id string
            fetch(`api/get_student.php?student_id=${encodeURIComponent(studentIdStr)}`, {
                method: 'GET',
                credentials: 'include'
            })
                .then(r => r.json())
                .then(studentRes => {
                    let studentDbId = null;
                    if (studentRes.ok && studentRes.student) {
                        studentDbId = studentRes.student.id;
                    }

                    // Now load correction data
                    let url = `api/get_student_correction.php?`;
                    if (studentDbId) {
                        url += `student_id=${studentDbId}`;
                    } else {
                        // Use student_id string directly
                        url += `student_id=${studentIdStr}`;
                    }
                    if (examId) url += `&exam_id=${examId}`;
                    if (fileId) url += `&file_id=${fileId}`;

                    return fetch(url, {
                        method: 'GET',
                        credentials: 'include'
                    });
                })
                .then(r => r.json())
                .then(res => {
                    if (res.ok && res.papers && res.papers.length > 0) {
                        // Use the first paper (most recent)
                        const paper = res.papers[0];
                        displayCorrectionPaper(paper, res.student);
                    } else {
                        // Try to load using student_id string directly
                        fetch(`api/get_student_correction.php?student_id=${encodeURIComponent(studentIdStr)}&exam_id=${examId}`, {
                            method: 'GET',
                            credentials: 'include'
                        })
                            .then(r2 => r2.json())
                            .then(res2 => {
                                if (res2.ok && res2.papers && res2.papers.length > 0) {
                                    const paper = res2.papers[0];
                                    displayCorrectionPaper(paper, res2.student);
                                } else {
                                    // Show message about processing OCR
                                    const message = `No exam papers found for Student ID: ${studentIdStr}.\n\n` +
                                        'This could mean:\n' +
                                        '1. The file needs to be processed with OCR first\n' +
                                        '2. The student ID was not found in the ZIP file structure\n' +
                                        '3. Please process the ZIP file with OCR before correction\n\n' +
                                        'Would you like to process the file now?';

                                    if (confirm(message)) {
                                        // Trigger OCR processing
                                        if (fileId && examId) {
                                            processOCRForFile(fileId, examId, studentIdStr);
                                        } else {
                                            // If no fileId/examId, show error and go back
                                            alert('Missing file or exam information. Cannot process OCR.');
                                            if (studentSelectionCard) studentSelectionCard.style.display = 'block';
                                            if (correctionContentCard) correctionContentCard.style.display = 'none';
                                        }
                                    } else {
                                        // User cancelled, go back to selection
                                        if (studentSelectionCard) studentSelectionCard.style.display = 'block';
                                        if (correctionContentCard) correctionContentCard.style.display = 'none';
                                    }
                                }
                            })
                            .catch((err) => {
                                console.error('Error loading correction data:', err);
                                if (correctionContent) {
                                    correctionContent.innerHTML = `
                                        <div style="padding: 60px 24px; text-align: center;">
                                            <div style="font-size: 64px; margin-bottom: 24px;"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
                                            <h3 style="margin: 0 0 16px 0; color: #f59e0b;">Error Loading Results</h3>
                                            <p style="margin: 0 0 24px 0; color: #6b7280;">Could not load correction data. The data might still be processing.</p>
                                            <div style="display: flex; gap: 12px; justify-content: center;">
                                                <button class="btn btn-primary" onclick="location.reload()">Reload Page</button>
                                                <button class="btn btn-secondary" onclick="document.getElementById('studentSelectionCard').style.display='block'; document.getElementById('correctionContentCard').style.display='none';">Back to Selection</button>
                                            </div>
                                        </div>
                                    `;
                                }
                            });
                    }
                })
                .catch((err) => {
                    console.error('Error fetching student data:', err);
                    if (correctionContent) {
                        correctionContent.innerHTML = `
                            <div style="padding: 60px 24px; text-align: center;">
                                <div style="font-size: 64px; margin-bottom: 24px;"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
                                <h3 style="margin: 0 0 16px 0; color: #f59e0b;">Network Error</h3>
                                <p style="margin: 0 0 24px 0; color: #6b7280;">Could not connect to the server. Please check your connection.</p>
                                <div style="display: flex; gap: 12px; justify-content: center;">
                                    <button class="btn btn-primary" onclick="location.reload()">Reload Page</button>
                                    <button class="btn btn-secondary" onclick="document.getElementById('studentSelectionCard').style.display='block'; document.getElementById('correctionContentCard').style.display='none';">Back to Selection</button>
                                </div>
                            </div>
                        `;
                    }
                });
        };

        // Process OCR for a file
        const processOCRForFile = (fileId, examId, studentIdStr) => {
            // Show processing message
            const correctionContent = document.getElementById('correctionContentCard');
            if (correctionContent) {
                correctionContent.innerHTML = `
                    <div style="padding: 60px 24px; text-align: center;">
                        <div style="font-size: 64px; margin-bottom: 24px; animation: pulse 2s infinite;"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></div>
                        <h3 style="margin: 0 0 16px 0; color: #111827;">Processing OCR...</h3>
                        <p style="margin: 0 0 8px 0; color: #6b7280;">Loading AI models and extracting text from exam papers</p>
                        <p style="margin: 0; color: #9ca3af; font-size: 14px;">This may take 2-3 minutes. Please wait...</p>
                        <div style="margin-top: 24px; width: 200px; height: 4px; background: #e5e7eb; border-radius: 2px; margin-left: auto; margin-right: auto; overflow: hidden;">
                            <div style="width: 100%; height: 100%; background: linear-gradient(90deg, #3b82f6, #8b5cf6); animation: loading 1.5s infinite;"></div>
                        </div>
                    </div>
                    <style>
                        @keyframes pulse {
                            0%, 100% { transform: scale(1); opacity: 1; }
                            50% { transform: scale(1.1); opacity: 0.8; }
                        }
                        @keyframes loading {
                            0% { transform: translateX(-100%); }
                            100% { transform: translateX(100%); }
                        }
                    </style>
                `;
            }

            fetch('api/process_ocr_fastapi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({
                    exam_id: examId,
                    file_id: fileId
                })
            })
                .then(r => r.json())
                .then(res => {
                    if (res.ok) {
                        // Show success message briefly, then load results
                        if (correctionContent) {
                            correctionContent.innerHTML = `
                                <div style="padding: 60px 24px; text-align: center;">
                                    <div style="font-size: 64px; margin-bottom: 24px;"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div>
                                    <h3 style="margin: 0 0 16px 0; color: #10b981;">OCR Processing Complete!</h3>
                                    <p style="margin: 0 0 24px 0; color: #6b7280;">Loading results...</p>
                                    <div style="margin-top: 24px; width: 200px; height: 4px; background: #e5e7eb; border-radius: 2px; margin-left: auto; margin-right: auto; overflow: hidden;">
                                        <div style="width: 100%; height: 100%; background: linear-gradient(90deg, #3b82f6, #8b5cf6); animation: loading 1.5s infinite;"></div>
                                    </div>
                                </div>
                            `;
                        }

                        // Wait a moment, then load the correction data directly
                        // Give database time to save the OCR results (3 seconds)
                        // Use arrow function to capture variables from outer scope
                        const capturedStudentId = studentIdStr;
                        const capturedExamId = examId;
                        const capturedFileId = fileId;
                        setTimeout(() => {
                            // Reload correction data for this student using captured variables
                            console.log('Loading results for:', capturedStudentId, capturedExamId, capturedFileId);
                            loadCorrectionDataFromZip(capturedStudentId, capturedExamId, capturedFileId);
                        }, 3000);
                    } else {
                        // Show error with retry option
                        if (correctionContent) {
                            correctionContent.innerHTML = `
                                <div style="padding: 60px 24px; text-align: center;">
                                    <div style="font-size: 64px; margin-bottom: 24px;"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg></div>
                                    <h3 style="margin: 0 0 16px 0; color: #ef4444;">Processing Failed</h3>
                                    <p style="margin: 0 0 24px 0; color: #6b7280;">${res.error || 'Unknown error'}</p>
                                    <div style="display: flex; gap: 12px; justify-content: center;">
                                        <button class="btn btn-primary" onclick="processOCRForFile('${fileId}', '${examId}', '${studentIdStr}')">Try Again</button>
                                        <button class="btn btn-secondary" onclick="document.getElementById('studentSelectionCard').style.display='block'; document.getElementById('correctionContentCard').style.display='none';">Back to Selection</button>
                                    </div>
                                </div>
                            `;
                        }
                    }
                })
                .catch(() => {
                    if (correctionContent) {
                        correctionContent.innerHTML = `
                            <div style="padding: 60px 24px; text-align: center;">
                                <div style="font-size: 64px; margin-bottom: 24px;"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
                                <h3 style="margin: 0 0 16px 0; color: #f59e0b;">Network Error</h3>
                                <p style="margin: 0 0 24px 0; color: #6b7280;">Could not connect to OCR service. Make sure the API server is running.</p>
                                <div style="display: flex; gap: 12px; justify-content: center;">
                                    <button class="btn btn-primary" onclick="processOCRForFile('${fileId}', '${examId}', '${studentIdStr}')">Retry</button>
                                    <button class="btn btn-secondary" onclick="document.getElementById('studentSelectionCard').style.display='block'; document.getElementById('correctionContentCard').style.display='none';">Back to Selection</button>
                                </div>
                            </div>
                        `;
                    }
                });
        };

        // Load correction data for a student (from database)
        const loadCorrectionData = (studentId) => {
            // Show loading state
            const correctionContent = document.getElementById('correctionContentCard');
            if (correctionContent) {
                correctionContent.innerHTML = '<div style="padding: 24px; text-align: center;"><p>Loading correction data...</p></div>';
            }

            fetch(`api/get_student_correction.php?student_id=${studentId}`, {
                method: 'GET',
                credentials: 'include'
            })
                .then(r => r.json())
                .then(res => {
                    if (res.ok && res.papers && res.papers.length > 0) {
                        // Use the first paper (most recent)
                        const paper = res.papers[0];
                        displayCorrectionPaper(paper, res.student);
                    } else {
                        // Show a more helpful message
                        const message = 'No exam papers found for this student. ' +
                            'This could mean:\n' +
                            '1. Files were uploaded but not linked to this student\n' +
                            '2. Files need to be processed with OCR first\n' +
                            '3. No files have been uploaded yet\n\n' +
                            'Please check the uploads or process the files.';
                        alert(message);
                        // Show selection card again
                        if (studentSelectionCard) studentSelectionCard.style.display = 'block';
                        if (correctionContentCard) correctionContentCard.style.display = 'none';
                    }
                })
                .catch(() => {
                    alert('Network error while loading correction data');
                    if (studentSelectionCard) studentSelectionCard.style.display = 'block';
                    if (correctionContentCard) correctionContentCard.style.display = 'none';
                });
        };

        // Display correction paper
        let currentPaper = null;
        let currentQuestionIndex = 0;
        let currentQuestions = [];

        const displayCorrectionPaper = (paper, student) => {
            console.log('[displayCorrectionPaper] called with:', { paper, student, questions: paper.questions });
            currentPaper = paper;
            currentQuestions = paper.questions || [];
            currentQuestionIndex = 0;

            const correctionContentCard = document.getElementById('correctionContentCard');
            if (!correctionContentCard) {
                console.error('[ERROR] correctionContentCard not found!');
                return;
            }

            // Build complete HTML structure dynamically
            correctionContentCard.innerHTML = `
                <div style="padding: 24px;">
                    <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
                        <h3 style="margin: 0 0 12px 0;">${paper.exam_name || 'Exam'}</h3>
                        <div><strong>Student:</strong> ${student.full_name || 'N/A'} | <strong>ID:</strong> ${student.student_id || 'N/A'}</div>
                    </div>
                    <div id="questionDisplayArea"></div>
                    <div id="correctionButtons" style="margin-top: 24px;"></div>
                </div>
            `;

            // Display first question
            if (currentQuestions.length > 0) {
                displayQuestion(currentQuestions[0], 0);
                setupCorrectionButtons();
            } else {
                // If no questions, show OCR text directly
                const detectedTextEl = document.getElementById('detectedText');
                const aiAssessmentEl = document.getElementById('aiAssessment');

                if (detectedTextEl && paper.ocr_text) {
                    detectedTextEl.textContent = paper.ocr_text;
                } else if (detectedTextEl) {
                    detectedTextEl.textContent = 'No OCR text available yet. Please process the file first.';
                }

                if (aiAssessmentEl) {
                    if (paper.ai_assessment) {
                        aiAssessmentEl.innerHTML = paper.ai_assessment.split('\n').map(line => `<p>${line}</p>`).join('');
                    } else {
                        aiAssessmentEl.innerHTML = '<p>AI assessment will be available after OCR processing.</p>';
                    }
                }

                // Hide question navigation
                document.getElementById('currentQuestionNum').textContent = '0';
                document.getElementById('totalQuestions').textContent = '0';

                // Disable score input
                const scoreInput = document.getElementById('questionScore');
                if (scoreInput) {
                    scoreInput.disabled = true;
                    scoreInput.value = 0;
                }

                setupCorrectionButtons();
            }

            // Update total questions count
            document.getElementById('totalQuestions').textContent = currentQuestions.length;
        };

        // Display a question
        const displayQuestion = (question, index) => {
            console.log('[displayQuestion] Displaying question:', { question, index });
            currentQuestionIndex = index;

            const questionDisplayArea = document.getElementById('questionDisplayArea');
            if (!questionDisplayArea) {
                console.error('[ERROR] questionDisplayArea not found!');
                return;
            }

            // Build image path - OCR creates a1_answer_1, a1_answer_2, a1_answer_3
            let imagePath = '';
            let fullExamPath = '';
            if (currentPaper && currentPaper.ocr_output_dir && selectedStudent) {
                const studentId = selectedStudent.student_id || selectedStudent.id;
                // Use a1_answer_{index+1} pattern
                imagePath = `${currentPaper.ocr_output_dir}/preprocessed/${studentId}/${studentId}/a1_answer_${index + 1}.png`;
                fullExamPath = `${currentPaper.ocr_output_dir}/preprocessed/${studentId}/${studentId}/a1_full_processed.png`;
            }

            // Get question data
            const studentAnswer = question.student_answer || question.answer_text || 'No text detected';
            const aiAssessment = question.ai_assessment || (question.ai_feedback ? JSON.parse(question.ai_feedback) : null);
            const score = question.score || question.marks_awarded || 0;
            const maxScore = question.max_score || question.max_marks || 10;

            // Build HTML with NEW GRID LAYOUT
            questionDisplayArea.innerHTML = `
                <!-- Main Content Grid -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <!-- Left: Student Answer -->
                    <div style="background: white; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #e5e7eb;">
                            <h3 style="margin: 0; font-size: 18px; color: #1f2937;">Student Answer</h3>
                            ${fullExamPath ? `
                                <button onclick="showFullPageModal('${fullExamPath}')" 
                                        class="btn btn-primary btn-sm">
                                    Show Question Only
                                </button>
                            ` : ''}
                        </div>
                        ${imagePath ? `
                            <img src="${imagePath}" alt="Student Answer" 
                                 style="width: 100%; height: auto; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 16px; cursor: pointer;"
                                 onclick="showFullPageModal('${fullExamPath}')"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div style="display: none; padding: 24px; background: #fef3c7; border-radius: 8px; text-align: center;">
                                Image not found
                            </div>
                        ` : ''}
                        <div style="padding: 12px; background-color: #f8fafc; border-radius: 8px;">
                            <p style="margin: 4px 0;"><strong>Student:</strong> <span>${selectedStudent?.student_name || selectedStudent?.full_name || 'Student ' + (selectedStudent?.student_id || selectedStudent?.id)}</span></p>
                            <p style="margin: 4px 0;"><strong>ID:</strong> <span>${selectedStudent?.student_id || selectedStudent?.id}</span></p>
                        </div>
                    </div>

                    <!-- Right: OCR Analysis -->
                    <div style="background: white; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                        <div style="padding-bottom: 12px; margin-bottom: 16px; border-bottom: 2px solid #e5e7eb;">
                            <h3 style="margin: 0; font-size: 18px; color: #1f2937;">OCR Analysis</h3>
                        </div>
                        
                        <!-- Detected Text -->
                        <div style="margin-bottom: 20px;">
                            <p style="margin-bottom: 8px; font-weight: 600; color: #374151;">Detected Text:</p>
                            <div style="background-color: #f8fafc; padding: 12px; border-radius: 8px; font-size: 14px; line-height: 1.6; max-height: 150px; overflow-y: auto; border-left: 4px solid #3b82f6;">
                                ${studentAnswer}
                            </div>
                        </div>

                        <!-- AI Assessment -->
                        ${aiAssessment ? `
                            <div style="margin-bottom: 20px;">
                                <p style="margin-bottom: 8px; font-weight: 600; color: #374151;">AI Assessment:</p>
                                <div style="background-color: #f0fdf4; padding: 12px; border-radius: 8px; border-left: 4px solid #10b981; font-size: 14px;">
                                    <p style="margin: 4px 0;"><strong>Question:</strong> <span>${index + 1}</span></p>
                                    <p style="margin: 8px 0 4px 0;"><strong>Student Answer:</strong></p>
                                    <p style="margin: 4px 0; color: #374151;">${typeof aiAssessment === 'string' ? aiAssessment : JSON.stringify(aiAssessment, null, 2)}</p>
                                </div>
                            </div>
                        ` : ''}

                        <!-- Correct Answer (NEW - from Answer Key) -->
                        <div id="correctAnswerSection" style="margin-bottom: 20px; display: none;">
                            <p style="margin-bottom: 8px; font-weight: 600; color: #374151;">Correct Answer (from Answer Key):</p>
                            <div id="correctAnswerText"
                                style="background-color: #eff6ff; padding: 12px; border-radius: 8px; border-left: 4px solid #3b82f6; font-size: 14px; line-height: 1.6;">
                                Loading...
                            </div>
                            <div style="margin-top: 8px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <span style="font-size: 14px; color: #6b7280;">
                                    <strong>Similarity:</strong> <span id="similarityScore" style="color: #10b981; font-weight: 600;">0%</span>
                                </span>
                                <span style="font-size: 14px; color: #6b7280;">
                                    <strong>AI Suggested:</strong> <span id="aiSuggestedScore" style="color: #3b82f6; font-weight: 600;">0</span> / <span id="aiMaxScore">10</span>
                                </span>
                                <button id="useAiScoreBtn" class="btn btn-sm btn-primary" style="padding: 4px 12px; font-size: 13px;">Use AI Score</button>
                            </div>
                        </div>

                        <!-- Score Input -->
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Score:</label>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <input type="number" id="questionScore" min="0" max="${maxScore}" value="${score}" 
                                    style="width: 100px; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px;">
                                <span style="font-size: 16px; color: #6b7280;">/ ${maxScore}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <button id="acceptNextBtn" class="btn btn-success" style="flex: 1;">Accept & Next</button>
                            <button id="skipBtn" class="btn btn-secondary" style="flex: 1;">→ Skip</button>
                            <button id="markReviewBtn" class="btn btn-danger" style="flex: 1;">Mark for Review</button>
                        </div>
                    </div>
                </div>
            `;

            // Add button event listeners
            setTimeout(() => {
                const acceptNextBtn = document.getElementById('acceptNextBtn');
                const skipBtn = document.getElementById('skipBtn');
                const markReviewBtn = document.getElementById('markReviewBtn');


                if (acceptNextBtn) {
                    acceptNextBtn.onclick = () => {
                        saveCurrentQuestionScore().then(() => {
                            if (currentQuestionIndex < currentQuestions.length - 1) {
                                displayQuestion(currentQuestions[currentQuestionIndex + 1], currentQuestionIndex + 1);
                            } else {
                                alert('All questions completed!');
                            }
                        });
                    };
                }

                if (skipBtn) {
                    skipBtn.onclick = () => {
                        if (currentQuestionIndex < currentQuestions.length - 1) {
                            displayQuestion(currentQuestions[currentQuestionIndex + 1], currentQuestionIndex + 1);
                        } else {
                            alert('This is the last question!');
                        }
                    };
                }

                if (markReviewBtn) {
                    markReviewBtn.onclick = () => {
                        alert('Mark for Review feature coming soon!');
                    };
                }

                // Fetch correct answer and AI grading (NEW)
                fetchCorrectAnswerAndGrade(question, index);
            }, 100);

            console.log('[SUCCESS] Question displayed');
        };

        // Fetch correct answer and AI grading (NEW)
        const fetchCorrectAnswerAndGrade = (question, index) => {
            if (!currentPaper || !currentPaper.exam_id) {
                console.warn('[WARNING] No exam_id available for auto-grading');
                return;
            }

            const studentAnswer = question.answer?.detected_text || question.detected_text || '';
            const questionNumber = (index + 1).toString();

            fetch('api/auto_grade_answer.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({
                    exam_id: currentPaper.exam_id,
                    question_number: questionNumber,
                    student_answer: studentAnswer
                })
            })
                .then(r => r.json())
                .then(res => {
                    if (res.ok && res.has_answer_key) {
                        // Show correct answer section
                        const section = document.getElementById('correctAnswerSection');
                        const correctAnswerText = document.getElementById('correctAnswerText');
                        const similarityScore = document.getElementById('similarityScore');
                        const aiSuggestedScore = document.getElementById('aiSuggestedScore');
                        const aiMaxScore = document.getElementById('aiMaxScore');
                        const useAiScoreBtn = document.getElementById('useAiScoreBtn');

                        if (section) section.style.display = 'block';
                        if (correctAnswerText) correctAnswerText.textContent = res.correct_answer;
                        if (similarityScore) similarityScore.textContent = res.similarity_score + '%';
                        if (aiSuggestedScore) aiSuggestedScore.textContent = res.suggested_marks;
                        if (aiMaxScore) aiMaxScore.textContent = res.max_marks;

                        // Handle "Use AI Score" button
                        if (useAiScoreBtn) {
                            useAiScoreBtn.onclick = () => {
                                const scoreInput = document.getElementById('questionScore');
                                if (scoreInput) {
                                    scoreInput.value = res.suggested_marks;
                                    alert('AI suggested score applied!');
                                }
                            };
                        }
                    } else {
                        // No answer key available - hide section
                        const section = document.getElementById('correctAnswerSection');
                        if (section) section.style.display = 'none';
                    }
                })
                .catch(err => {
                    console.error('Error fetching correct answer:', err);
                    const section = document.getElementById('correctAnswerSection');
                    if (section) section.style.display = 'none';
                });
        };

        // Setup correction buttons - DISABLED (using inline buttons instead)
        const setupCorrectionButtons = () => {
            // Function disabled - buttons are now inline in displayQuestion
            return;
            const buttonsContainer = document.getElementById('correctionButtons');
            if (!buttonsContainer) {
                console.error('[ERROR] correctionButtons container not found!');
                return;
            }

            // Build navigation buttons
            buttonsContainer.innerHTML = `
                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                    <button id="prevQuestionBtn" 
                            style="padding: 12px 24px; background: #6b7280; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;"
                            ${currentQuestionIndex === 0 ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
                        ← Previous
                    </button>
                    <button id="saveScoreBtn"
                            style="padding: 12px 24px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                        Save Score
                    </button>
                    <button id="nextQuestionBtn"
                            style="padding: 12px 24px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;"
                            ${currentQuestionIndex >= currentQuestions.length - 1 ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
                        Next →
                    </button>
                </div>
            `;

            // Add event listeners
            const prevBtn = document.getElementById('prevQuestionBtn');
            const saveBtn = document.getElementById('saveScoreBtn');
            const nextBtn = document.getElementById('nextQuestionBtn');

            if (prevBtn) {
                prevBtn.onclick = () => {
                    if (currentQuestionIndex > 0) {
                        displayQuestion(currentQuestions[currentQuestionIndex - 1], currentQuestionIndex - 1);
                        setupCorrectionButtons();
                    }
                };
            }

            if (saveBtn) {
                saveBtn.onclick = () => {
                    saveCurrentQuestionScore();
                };
            }

            if (nextBtn) {
                nextBtn.onclick = () => {
                    if (currentQuestionIndex < currentQuestions.length - 1) {
                        displayQuestion(currentQuestions[currentQuestionIndex + 1], currentQuestionIndex + 1);
                        setupCorrectionButtons();
                    }
                };
            }
        };

        // Save current question score
        const saveCurrentQuestionScore = (status = 'graded') => {
            console.log('[saveScore] Saving score...', { currentPaper, currentQuestions, currentQuestionIndex });

            if (!currentPaper || currentQuestions.length === 0) {
                console.warn('[WARNING] No paper or questions available');
                return Promise.resolve();
            }

            const question = currentQuestions[currentQuestionIndex];
            const scoreInput = document.getElementById('questionScore');
            const marksAwarded = parseFloat(scoreInput?.value || 0);

            console.log('[Question data]:', question);
            console.log('[Score]:', marksAwarded);

            // Get question_id - try multiple fields
            const questionId = question.question_id || question.id || question.answer_id;

            if (!questionId) {
                console.error('[ERROR] No question_id found:', question);
                alert('Error: Cannot save score - question ID is missing');
                return Promise.reject('Missing question_id');
            }

            // Prepare request body
            const requestBody = {
                question_id: questionId,
                marks_awarded: marksAwarded,
                status: status
            };

            // If paper_id exists, use it; otherwise use file_id
            if (currentPaper.paper_id) {
                requestBody.paper_id = currentPaper.paper_id;
            } else if (currentPaper.paper_file_id) {
                requestBody.file_id = currentPaper.paper_file_id;
            } else {
                console.error('No paper_id or file_id available');
                return Promise.reject('No paper_id or file_id available');
            }

            return fetch('api/save_question_score.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify(requestBody)
            })
                .then(r => r.json())
                .then(res => {
                    if (res.ok) {
                        // Update question answer locally
                        if (!question.answer) {
                            question.answer = {};
                        }
                        question.answer.marks_awarded = marksAwarded;
                        question.answer.status = status;

                        alert('Score saved successfully!');
                        return res;
                    } else {
                        alert(res.error || 'Failed to save score');
                        throw new Error(res.error);
                    }
                })
                .catch(err => {
                    console.error('Error saving score:', err);
                    alert('Failed to save score. Please try again.');
                });
        };

        // Move to next question
        const moveToNextQuestion = () => {
            if (currentQuestionIndex < currentQuestions.length - 1) {
                displayQuestion(currentQuestions[currentQuestionIndex + 1], currentQuestionIndex + 1);
                setupCorrectionButtons();
            } else {
                if (confirm('You have completed all questions. Would you like to select another student?')) {
                    // Go back to student selection
                    if (studentSelectionCard) studentSelectionCard.style.display = 'block';
                    if (correctionContentCard) correctionContentCard.style.display = 'none';
                    if (studentSelect) studentSelect.value = '';
                    selectedStudentInfo.style.display = 'none';
                    startCorrectionBtn.disabled = true;
                    selectedStudent = null;
                }
            }
        };

        // Setup back button handler
        const setupBackButton = () => {
            const backBtn = document.getElementById('backToStudentSelection');
            backBtn?.addEventListener('click', () => {
                if (studentSelectionCard) studentSelectionCard.style.display = 'block';
                if (correctionContentCard) correctionContentCard.style.display = 'none';
                if (studentSelect) studentSelect.value = '';
                selectedStudentInfo.style.display = 'none';
                startCorrectionBtn.disabled = true;
                selectedStudent = null;
            });
        };

        // Initialize: load student IDs from ZIP files when page is shown
        loadStudentIdsFromZips();
    }

    setupResultsHandlers() {
        // Get current exam_id from URL or default
        const urlParams = new URLSearchParams(window.location.search);
        const examId = urlParams.get('exam_id') || '';

        // Wait a bit for DOM to update
        setTimeout(() => {
            // Export Excel button - search in pageContent
            const pageContent = document.getElementById('pageContent');
            const exportExcelBtn = pageContent?.querySelector('.btn-success');

            if (exportExcelBtn && exportExcelBtn.textContent.trim().includes('Export Excel')) {
                exportExcelBtn.addEventListener('click', () => {
                    let url = 'api/export_results_excel.php';
                    if (examId) {
                        url += `?exam_id=${examId}`;
                    }
                    window.open(url, '_blank');
                });
            }

            // Export PDF button
            const exportPdfBtn = pageContent?.querySelector('.btn-secondary');
            if (exportPdfBtn && exportPdfBtn.textContent.trim().includes('Export PDF')) {
                exportPdfBtn.addEventListener('click', () => {
                    let url = 'api/export_results_pdf.php';
                    if (examId) {
                        url += `?exam_id=${examId}`;
                    }
                    window.open(url, '_blank');
                });
            }
        }, 100);
    }

    setupReportsHandlers() {
        // Load reports data from API (NEW)
        this.loadReportsData();

        // Get current exam_id from URL or default
        const urlParams = new URLSearchParams(window.location.search);
        const examId = urlParams.get('exam_id') || '';

        // Wait a bit for DOM to update
        setTimeout(() => {
            // Export Report button - search in pageContent
            const pageContent = document.getElementById('pageContent');
            const exportReportBtn = pageContent?.querySelector('#exportReportBtn') ||
                pageContent?.querySelector('.btn-primary');

            if (exportReportBtn && exportReportBtn.textContent.trim().includes('Export Report')) {
                exportReportBtn.addEventListener('click', () => {
                    let url = 'api/export_report.php';
                    if (examId) {
                        url += `?exam_id=${examId}`;
                    }
                    window.open(url, '_blank');
                });
            }
        }, 100);
    }

    // NEW: Load reports data from API
    loadReportsData() {
        fetch('api/get_reports_data.php', {
            method: 'GET',
            credentials: 'include'
        })
            .then(r => r.json())
            .then(data => {
                if (data.ok) {
                    this.updateReportsStats(data.statistics);
                    this.updateGradeDistribution(data.grade_distribution);
                } else {
                    console.error('Failed to load reports data:', data.error);
                }
            })
            .catch(err => {
                console.error('Error loading reports data:', err);
            });
    }

    // NEW: Update statistics cards
    updateReportsStats(stats) {
        const avgCard = document.querySelector('[data-stat="average-score"] .stat-value');
        if (avgCard) avgCard.textContent = stats.average_score ? `${stats.average_score}%` : 'N/A';

        const passCard = document.querySelector('[data-stat="pass-rate"] .stat-value');
        if (passCard) passCard.textContent = stats.pass_rate ? `${stats.pass_rate}%` : 'N/A';

        const highCard = document.querySelector('[data-stat="highest-score"] .stat-value');
        if (highCard) highCard.textContent = stats.highest_score ? `${stats.highest_score}%` : 'N/A';

        const lowCard = document.querySelector('[data-stat="lowest-score"] .stat-value');
        if (lowCard) lowCard.textContent = stats.lowest_score ? `${stats.lowest_score}%` : 'N/A';
    }

    // NEW: Update grade distribution table
    updateGradeDistribution(distribution) {
        const tbody = document.getElementById('gradeDistributionTableBody');
        if (!tbody) return;

        if (!distribution || distribution.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 20px; color: #64748b;">No grade data available</td></tr>';
            return;
        }

        const getBadgeClass = (grade) => {
            if (grade === 'A+' || grade === 'A') return 'badge-success';
            if (grade === 'B+' || grade === 'B') return 'badge-info';
            if (grade === 'C+' || grade === 'C') return 'badge-warning';
            if (grade === 'D') return 'badge-warning';
            return 'badge-danger';
        };

        tbody.innerHTML = distribution.map(item => `
            <tr>
                <td><span class="badge ${getBadgeClass(item.grade)}">${item.grade}</span></td>
                <td>${item.range}</td>
                <td>${item.count}</td>
                <td>${item.percentage}%</td>
            </tr>
        `).join('');
    }

    setupStudentsHandlers() {
        // Wait a bit for DOM to update
        setTimeout(() => {
            const pageContent = document.getElementById('pageContent');
            const addStudentBtn = pageContent?.querySelector('.btn-primary');

            if (addStudentBtn && addStudentBtn.textContent.trim().includes('Add Student')) {
                addStudentBtn.addEventListener('click', () => {
                    this.showAddStudentPopup();
                });
            }

            // Load students list
            this.loadStudentsList();

            // Setup search functionality
            const searchInput = pageContent?.querySelector('input[placeholder*="Search"]');
            if (searchInput) {
                let searchTimeout;
                searchInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    const query = e.target.value.trim();
                    searchTimeout = setTimeout(() => {
                        this.loadStudentsList(query);
                    }, 300);
                });
            }
        }, 100);
    }

    loadStudentsList(searchQuery = '') {
        const pageContent = document.getElementById('pageContent');
        if (!pageContent) return;

        const tbody = pageContent.querySelector('#templateStudents tbody') ||
            pageContent.querySelector('.table-container tbody');
        if (!tbody) return;

        // Show loading state
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px;">Loading students...</td></tr>';

        let url = 'api/students_list.php';
        if (searchQuery) {
            url += '?q=' + encodeURIComponent(searchQuery);
        }

        fetch(url, {
            method: 'GET',
            credentials: 'include'
        })
            .then(r => r.json())
            .then(res => {
                if (res.ok && res.students) {
                    this.renderStudentsTable(res.students, tbody);
                } else {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #f44336;">Failed to load students: ' + (res.error || 'Unknown error') + '</td></tr>';
                }
            })
            .catch(() => {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #f44336;">Network error. Please try again.</td></tr>';
            });
    }

    renderStudentsTable(students, tbody) {
        if (!students || students.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px;">No students found.</td></tr>';
            return;
        }

        tbody.innerHTML = '';

        students.forEach(student => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${this.escapeHtml(student.student_number || '-')}</td>
                <td>${this.escapeHtml(student.full_name || '-')}</td>
                <td>${this.escapeHtml(student.email || '-')}</td>
                <td>${this.escapeHtml(student.department || '-')}</td>
                <td>${student.total_exams || 0}</td>
                <td>${student.average_percentage ? student.average_percentage + '%' : '-'}</td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-primary view-student-btn" data-student-id="${student.id}">View</button>
                        <button class="btn btn-sm btn-secondary edit-student-btn" data-student-id="${student.id}">Edit</button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });

        // Add event listeners for View and Edit buttons
        tbody.querySelectorAll('.view-student-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const studentId = btn.getAttribute('data-student-id');
                this.showViewStudentPopup(studentId);
            });
        });

        tbody.querySelectorAll('.edit-student-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const studentId = btn.getAttribute('data-student-id');
                this.showEditStudentPopup(studentId);
            });
        });
    }

    async showViewStudentPopup(studentId) {
        try {
            const response = await fetch(`api/get_student.php?id=${studentId}`, {
                method: 'GET',
                credentials: 'include'
            });
            const res = await response.json();

            if (res.ok && res.student) {
                const student = res.student;
                const content = `
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Student ID:</span>
                        <span class="popup-info-value" style="color: #64748b;">${this.escapeHtml(student.student_number || '-')}</span>
                    </div>
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Full Name:</span>
                        <span class="popup-info-value" style="color: #64748b;">${this.escapeHtml(student.full_name || '-')}</span>
                    </div>
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Email:</span>
                        <span class="popup-info-value" style="color: #64748b;">${this.escapeHtml(student.email || '-')}</span>
                    </div>
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Department:</span>
                        <span class="popup-info-value" style="color: #64748b;">${this.escapeHtml(student.department || '-')}</span>
                    </div>
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Level:</span>
                        <span class="popup-info-value" style="color: #64748b;">${this.escapeHtml(student.level || '-')}</span>
                    </div>
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Total Exams:</span>
                        <span class="popup-info-value" style="color: #64748b;">${student.total_exams || 0}</span>
                    </div>
                    <div class="popup-info-item" style="margin-bottom: 16px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <span class="popup-info-label" style="display: block; font-weight: 600; color: #1e293b; margin-bottom: 4px;">Average Score:</span>
                        <span class="popup-info-value" style="color: #64748b;">${student.average_percentage ? student.average_percentage + '%' : '-'}</span>
                    </div>
                `;
                showPopup('Student Profile', content);
            } else {
                alert(res.error || 'Failed to load student data');
            }
        } catch (error) {
            alert('Network error. Please try again.');
        }
    }

    async showEditStudentPopup(studentId) {
        try {
            const response = await fetch(`api/get_student.php?id=${studentId}`, {
                method: 'GET',
                credentials: 'include'
            });
            const res = await response.json();

            if (res.ok && res.student) {
                const student = res.student;
                const formHTML = `
                    <form id="editStudentForm" style="padding: 20px 0;">
                        <input type="hidden" id="editStudentId" value="${student.id}">
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label for="editStudentIdField" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Student ID *</label>
                            <input type="text" id="editStudentIdField" class="form-control" value="${this.escapeHtml(student.student_number || '')}" required style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label for="editStudentFullName" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Full Name *</label>
                            <input type="text" id="editStudentFullName" class="form-control" value="${this.escapeHtml(student.full_name || '')}" required style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label for="editStudentEmail" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Email *</label>
                            <input type="email" id="editStudentEmail" class="form-control" value="${this.escapeHtml(student.email || '')}" required style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 16px;">
                            <label for="editStudentDepartment" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Department</label>
                            <input type="text" id="editStudentDepartment" class="form-control" value="${this.escapeHtml(student.department || '')}" style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="editStudentLevel" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Level</label>
                            <select id="editStudentLevel" class="form-control" style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                                <option value="">-- Select Level --</option>
                                <option value="level1" ${student.level === 'level1' ? 'selected' : ''}>Level 1</option>
                                <option value="level2" ${student.level === 'level2' ? 'selected' : ''}>Level 2</option>
                                <option value="level3" ${student.level === 'level3' ? 'selected' : ''}>Level 3</option>
                                <option value="level4" ${student.level === 'level4' ? 'selected' : ''}>Level 4</option>
                            </select>
                        </div>
                        
                        <div class="btn-group" style="display: flex; gap: 10px; margin-top: 24px;">
                            <button type="submit" class="btn btn-primary" style="flex: 1; background-color: #213555;">Update Student</button>
                            <button type="button" class="btn btn-secondary" onclick="closePopup()" style="flex: 1; background-color: #3E5879;">Cancel</button>
                        </div>
                    </form>
                `;
                showPopup('Edit Student', formHTML);

                // Setup form submission
                const form = document.getElementById('editStudentForm');
                if (form) {
                    form.addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.submitUpdateStudent();
                    });
                }
            } else {
                alert(res.error || 'Failed to load student data');
            }
        } catch (error) {
            alert('Network error. Please try again.');
        }
    }

    submitUpdateStudent() {
        const id = document.getElementById('editStudentId')?.value;
        const studentId = document.getElementById('editStudentIdField')?.value.trim();
        const fullName = document.getElementById('editStudentFullName')?.value.trim();
        const email = document.getElementById('editStudentEmail')?.value.trim();
        const department = document.getElementById('editStudentDepartment')?.value.trim();
        const level = document.getElementById('editStudentLevel')?.value.trim();

        if (!id || !studentId || !fullName || !email) {
            alert('Please fill in all required fields (Student ID, Full Name, and Email)');
            return;
        }

        // Disable submit button
        const submitBtn = document.querySelector('#editStudentForm button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Updating...';
        }

        fetch('api/update_student.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({
                id: parseInt(id),
                student_id: studentId,
                full_name: fullName,
                email: email,
                department: department || null,
                level: level || null
            })
        })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    alert('Student updated successfully!');
                    closePopup();
                    // Reload students list without full page reload
                    this.loadStudentsList();
                } else {
                    alert(res.error || 'Failed to update student');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Update Student';
                    }
                }
            })
            .catch(() => {
                alert('Network error. Please try again.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Update Student';
                }
            });
    }

    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    showAddStudentPopup() {
        const formHTML = `
            <form id="addStudentForm" style="padding: 20px 0;">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="studentId" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Student ID *</label>
                    <input type="text" id="studentId" class="form-control" placeholder="e.g., 20210123" required style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="studentFullName" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Full Name *</label>
                    <input type="text" id="studentFullName" class="form-control" placeholder="e.g., John Smith" required style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="studentEmail" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Email *</label>
                    <input type="email" id="studentEmail" class="form-control" placeholder="e.g., john.smith@university.edu" required style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="studentDepartment" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Department</label>
                    <input type="text" id="studentDepartment" class="form-control" placeholder="e.g., Computer Science" style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="studentLevel" style="display: block; margin-bottom: 8px; font-weight: 500; color: #1e293b;">Level</label>
                    <select id="studentLevel" class="form-control" style="color: #000; background: white; border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                        <option value="">-- Select Level --</option>
                        <option value="level1">Level 1</option>
                        <option value="level2">Level 2</option>
                        <option value="level3">Level 3</option>
                        <option value="level4">Level 4</option>
                    </select>
                </div>
                
                <div class="btn-group" style="display: flex; gap: 10px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; background-color: #213555;">Add Student</button>
                    <button type="button" class="btn btn-secondary" onclick="closePopup()" style="flex: 1; background-color: #3E5879;">Cancel</button>
                </div>
            </form>
        `;

        showPopup('Add New Student', formHTML);

        // Setup form submission
        const form = document.getElementById('addStudentForm');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.submitAddStudent();
            });
        }
    }

    submitAddStudent() {
        const studentId = document.getElementById('studentId')?.value.trim();
        const fullName = document.getElementById('studentFullName')?.value.trim();
        const email = document.getElementById('studentEmail')?.value.trim();
        const department = document.getElementById('studentDepartment')?.value.trim();
        const level = document.getElementById('studentLevel')?.value.trim();

        if (!studentId || !fullName || !email) {
            alert('Please fill in all required fields (Student ID, Full Name, and Email)');
            return;
        }

        // Disable submit button
        const submitBtn = document.querySelector('#addStudentForm button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Adding...';
        }

        fetch('api/add_student.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({
                student_id: studentId,
                full_name: fullName,
                email: email,
                department: department || null,
                level: level || null
            })
        })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    alert('Student added successfully!');
                    closePopup();
                    // Reload students list without full page reload
                    this.loadStudentsList();
                } else {
                    alert(res.error || 'Failed to add student');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Add Student';
                    }
                }
            })
            .catch(() => {
                alert('Network error. Please try again.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Add Student';
                }
            });
    }
}

// Popup Modal Functions
function showPopup(title, content) {
    const popupModal = document.getElementById('popupModal');
    const popupTitle = document.getElementById('popupTitle');
    const popupBody = document.getElementById('popupBody');

    if (popupModal && popupTitle && popupBody) {
        popupTitle.textContent = title || 'View Details';
        popupBody.innerHTML = content || '<p>No details available.</p>';
        popupModal.classList.add('active');

        // Prevent body scroll when popup is open
        document.body.style.overflow = 'hidden';
    }
}

function closePopup() {
    const popupModal = document.getElementById('popupModal');
    if (popupModal) {
        popupModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Initialize popup close handlers
document.addEventListener('DOMContentLoaded', () => {
    const popupClose = document.getElementById('popupClose');
    const popupModal = document.getElementById('popupModal');

    if (popupClose) {
        popupClose.addEventListener('click', closePopup);
    }

    if (popupModal) {
        popupModal.addEventListener('click', (e) => {
            if (e.target === popupModal) {
                closePopup();
            }
        });

        // Close popup on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && popupModal.classList.contains('active')) {
                closePopup();
            }
        });
    }
});

// Show full page modal
function showFullPageModal(imagePath) {
    // Create modal overlay
    const modal = document.createElement('div');
    modal.id = 'fullPageModal';
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    `;

    modal.innerHTML = `
        <div style="position: relative; max-width: 95%; max-height: 95%; background: white; border-radius: 8px; padding: 20px;">
            <button onclick="document.getElementById('fullPageModal').remove()" 
                    style="position: absolute; top: 10px; right: 10px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 40px; height: 40px; font-size: 24px; cursor: pointer; z-index: 10001;">
                ×
            </button>
            <img src="${imagePath}" 
                 style="max-width: 100%; max-height: 85vh; display: block; margin: 0 auto;"
                 onerror="this.parentElement.innerHTML='<p style=\\'padding: 40px; text-align: center;\\'>Full page image not found</p>';">
        </div>
    `;

    // Close on background click
    modal.onclick = (e) => {
        if (e.target === modal) {
            modal.remove();
        }
    };

    // Close on Escape key
    document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
            modal.remove();
            document.removeEventListener('keydown', escHandler);
        }
    });

    document.body.appendChild(modal);
}

// Make functions globally available
window.showPopup = showPopup;
window.closePopup = closePopup;
window.showFullPageModal = showFullPageModal;

// View Result Details function
window.viewResultDetails = function (studentId, examName) {
    alert(`View Details\n\nStudent ID: ${studentId}\nExam: ${examName}\n\nThis feature will show detailed breakdown of:\n- Question-by-question scores\n- Answer images\n- AI assessment feedback\n\n(Coming soon!)`);
};

// Add missing Router methods
Router.prototype.setupResultsHandlers = function () {
    // Load results data when page loads
    this.loadResultsData();

    // Setup export buttons
    const exportExcelBtn = document.getElementById('exportExcel');
    const exportPdfBtn = document.getElementById('exportPdf');

    exportExcelBtn?.addEventListener('click', () => {
        window.location.href = 'api/export_results_excel.php';
    });

    exportPdfBtn?.addEventListener('click', () => {
        window.location.href = 'api/export_results_pdf.php';
    });
};

Router.prototype.loadResultsData = function () {
    const resultsTableBody = document.getElementById('resultsTableBody');
    if (!resultsTableBody) return;

    // Show loading state
    resultsTableBody.innerHTML = `
        <tr>
            <td colspan="7" style="text-align: center; padding: 40px;">
                Loading results...<br>
                <small>Please wait while we fetch the latest grades</small>
            </td>
        </tr>
    `;

    fetch('api/get_results.php', {
        credentials: 'include'
    })
        .then(r => r.json())
        .then(res => {
            if (res.ok && res.results) {
                if (res.results.length === 0) {
                    resultsTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #6b7280;">
                            No results found<br>
                            <small>Grades will appear here after correction</small>
                        </td>
                    </tr>
                `;
                    return;
                }

                resultsTableBody.innerHTML = res.results.map(result => `
                <tr>
                    <td>${result.student_id}</td>
                    <td>${result.student_name}</td>
                    <td>${result.exam_name}</td>
                    <td>${result.score}</td>
                    <td><span class="grade-badge grade-${result.grade}">${result.grade}</span></td>
                    <td><span class="status-badge status-${result.status}">${result.status}</span></td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="viewResultDetails('${result.student_id}', '${result.exam_name}')" title="View Details"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg> View</button>
                    </td>
                </tr>
            `).join('');
            } else {
                resultsTableBody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #ef4444;">
                        ${res.error || 'Failed to load results'}<br>
                        <small>Please try refreshing the page</small>
                    </td>
                </tr>
            `;
            }
        })
        .catch(err => {
            console.error('Error loading results:', err);
            resultsTableBody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #ef4444;">
                    Network error<br>
                    <small>Please check your connection and try again</small>
                </td>
            </tr>
        `;
        });
};

Router.prototype.loadDashboardData = function () {
    // Load dashboard statistics
    fetch('api/get_dashboard_stats.php', {
        credentials: 'include'
    })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                // Update statistics cards
                const totalExamsEl = document.querySelector('[data-stat="total-exams"] .stat-value');
                const gradedEl = document.querySelector('[data-stat="graded"] .stat-value');
                const pendingEl = document.querySelector('[data-stat="pending"] .stat-value');
                const totalStudentsEl = document.querySelector('[data-stat="total-students"] .stat-value');

                if (totalExamsEl) totalExamsEl.textContent = res.stats.total_exams || '0';
                if (gradedEl) gradedEl.textContent = res.stats.graded || '0';
                if (pendingEl) pendingEl.textContent = res.stats.pending || '0';
                if (totalStudentsEl) totalStudentsEl.textContent = res.stats.total_students || '0';
            }
        })
        .catch(err => console.error('Error loading dashboard stats:', err));

    // Load recent exams
    this.loadRecentExams();
};

Router.prototype.loadRecentExams = function () {
    const recentExamsTable = document.getElementById('recentExamsTableBody');
    if (!recentExamsTable) return;

    fetch('api/get_recent_exams.php', {
        credentials: 'include'
    })
        .then(r => r.json())
        .then(res => {
            if (res.ok && res.exams) {
                if (res.exams.length === 0) {
                    recentExamsTable.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #6b7280;">
                            No recent exams<br>
                            <small>Upload exams to get started</small>
                        </td>
                    </tr>
                `;
                    return;
                }

                recentExamsTable.innerHTML = res.exams.map(exam => `
                <tr>
                    <td>${exam.exam_name}</td>
                    <td>${exam.date}</td>
                    <td>${exam.students_count || 0}</td>
                    <td><span class="status-badge status-${exam.status}">${exam.status}</span></td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="router.updatePageContent('correction')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg> View</button>
                    </td>
                </tr>
            `).join('');
            } else {
                recentExamsTable.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #6b7280;">
                        Loading recent exams...
                    </td>
                </tr>
            `;
            }
        })
        .catch(err => {
            console.error('Error loading recent exams:', err);
            recentExamsTable.innerHTML = `
            <tr>
                <td colspan="5" style="text-align: center; padding: 20px; color: #ef4444;">
                    Failed to load recent exams
                </td>
            </tr>
        `;
        });
};

// Initialize the application
// const router = new Router();
// router.render();

// ========================================
// Global Translation Helper Functions
// ========================================

/**
 * Translation helper function
 * Returns the appropriate text based on current language
 * @param {string} ar - Arabic text
 * @param {string} en - English text
 * @returns {string} - Text in current language
 */
window.t = function (ar, en) {
    const lang = localStorage.getItem('lang') || 'ar';
    return lang === 'ar' ? ar : en;
};

/**
 * Get current language
 * @returns {string} - Current language code ('ar' or 'en')
 */
window.getCurrentLang = function () {
    return localStorage.getItem('lang') || 'ar';
};

/**
 * Check if current language is Arabic
 * @returns {boolean} - True if Arabic, false otherwise
 */
window.isArabic = function () {
    return document.body.classList.contains('rtl');
};

/**
 * Check if current language is English
 * @returns {boolean} - True if English, false otherwise
 */
window.isEnglish = function () {
    return !document.body.classList.contains('rtl');
};

// ========================================
// End of Helper Functions
// ========================================

function viewGradeDetails(studentId, studentName, examName, score, grade) {
    const content = `
        <div style="padding: 20px;">
            <h3 style="margin-bottom: 20px; color: #1e293b;">Student Grade Details</h3>
            <div style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
                <p style="margin: 8px 0;"><strong>Student ID:</strong> ${studentId}</p>
                <p style="margin: 8px 0;"><strong>Student Name:</strong> ${studentName}</p>
                <p style="margin: 8px 0;"><strong>Exam:</strong> ${examName}</p>
                <p style="margin: 8px 0;"><strong>Score:</strong> ${score}</p>
                <p style="margin: 8px 0;"><strong>Grade:</strong> <span class="grade-badge grade-${grade}">${grade}</span></p>
            </div>
            <button class="btn btn-primary" onclick="closePopup()">Close</button>
        </div>
    `;
    showPopup('Grade Details', content);
}

// Make function globally available
window.viewGradeDetails = viewGradeDetails;

