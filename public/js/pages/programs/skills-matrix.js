/**
 * Skills Matrix Page
 * صفحة مصفوفة المعارف والمهارات
 * Interactive matrix showing courses vs learning outcomes
 */

const SkillsMatrix = {
    programs: [],
    courses: [],
    outcomes: [],
    matrix: {},
    selectedProgramId: null,

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();
    },

    loadSampleData() {
        // Programs
        this.programs = [
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science' }
        ];

        // Courses
        this.courses = [
            { id: 1, code: 'CS101', nameAr: 'مقدمة في البرمجة', nameEn: 'Intro to Programming' },
            { id: 2, code: 'CS102', nameAr: 'هياكل البيانات', nameEn: 'Data Structures' },
            { id: 3, code: 'CS201', nameAr: 'قواعد البيانات', nameEn: 'Databases' },
            { id: 4, code: 'CS301', nameAr: 'هندسة البرمجيات', nameEn: 'Software Engineering' }
        ];

        // Learning Outcomes
        this.outcomes = [
            { id: 1, code: 'ILO-K1', nameAr: 'فهم المفاهيم الأساسية', nameEn: 'Understand basic concepts' },
            { id: 2, code: 'ILO-C1', nameAr: 'تحليل المشكلات', nameEn: 'Analyze problems' },
            { id: 3, code: 'ILO-P1', nameAr: 'تطبيق المهارات العملية', nameEn: 'Apply practical skills' },
            { id: 4, code: 'ILO-G1', nameAr: 'العمل الجماعي', nameEn: 'Teamwork' }
        ];

        // Sample matrix data
        this.matrix = {
            '1-1': true,  // CS101 - ILO-K1
            '1-2': true,  // CS101 - ILO-C1
            '2-2': true,  // CS102 - ILO-C1
            '2-3': true,  // CS102 - ILO-P1
            '3-1': true,  // CS201 - ILO-K1
            '3-3': true,  // CS201 - ILO-P1
            '4-2': true,  // CS301 - ILO-C1
            '4-3': true,  // CS301 - ILO-P1
            '4-4': true   // CS301 - ILO-G1
        };
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'مصفوفة المعارف والمهارات' : 'Skills Matrix';
        const description = currentLang === 'ar'
            ? 'مصفوفة تربط المقررات الدراسية بنواتج التعلم المستهدفة'
            : 'Matrix linking courses to intended learning outcomes';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-secondary" id="export-excel-btn">
                        ${currentLang === 'ar' ? 'تصدير Excel' : 'Export Excel'}
                    </button>
                    <button class="btn btn-primary" id="save-matrix-btn">
                        ${currentLang === 'ar' ? 'حفظ' : 'Save'}
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>${currentLang === 'ar' ? 'اختر البرنامج' : 'Select Program'}</label>
                        <select id="program-select" class="form-control" style="max-width: 400px;">
                            <option value="">${currentLang === 'ar' ? 'اختر برنامج...' : 'Select a program...'}</option>
                            ${this.programs.map(p => `
                                <option value="${p.id}">${currentLang === 'ar' ? p.nameAr : p.nameEn}</option>
                            `).join('')}
                        </select>
                    </div>
                    
                    <div id="matrix-container" style="display: none;">
                        <div class="matrix-wrapper">
                            ${this.renderMatrix()}
                        </div>
                        
                        <div class="matrix-legend">
                            <span class="legend-item">
                                <input type="checkbox" checked disabled> = ${currentLang === 'ar' ? 'المقرر يحقق الناتج' : 'Course achieves outcome'}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        `;

        this.attachMatrixStyles();
    },

    renderMatrix() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        let html = '<table class="skills-matrix-table">';

        // Header row
        html += '<thead><tr>';
        html += `<th class="course-header">${currentLang === 'ar' ? 'المقرر / الناتج' : 'Course / Outcome'}</th>`;
        this.outcomes.forEach(outcome => {
            html += `<th class="outcome-header" title="${currentLang === 'ar' ? outcome.nameAr : outcome.nameEn}">
                ${outcome.code}
            </th>`;
        });
        html += '</tr></thead>';

        // Body rows
        html += '<tbody>';
        this.courses.forEach(course => {
            html += '<tr>';
            html += `<td class="course-name">${course.code}<br><small>${currentLang === 'ar' ? course.nameAr : course.nameEn}</small></td>`;

            this.outcomes.forEach(outcome => {
                const key = `${course.id}-${outcome.id}`;
                const checked = this.matrix[key] ? 'checked' : '';
                html += `<td class="matrix-cell">
                    <input type="checkbox" 
                           class="matrix-checkbox" 
                           data-course="${course.id}" 
                           data-outcome="${outcome.id}"
                           ${checked}>
                </td>`;
            });

            html += '</tr>';
        });
        html += '</tbody>';

        html += '</table>';

        return html;
    },

    attachMatrixStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .header-actions {
                display: flex;
                gap: 10px;
            }
            
            .matrix-wrapper {
                overflow-x: auto;
                margin-top: 20px;
            }
            
            .skills-matrix-table {
                width: 100%;
                border-collapse: collapse;
                background: white;
            }
            
            .skills-matrix-table th,
            .skills-matrix-table td {
                border: 1px solid #e2e8f0;
                padding: 12px;
                text-align: center;
            }
            
            .skills-matrix-table thead th {
                background-color: #3E5879;
                color: white;
                font-weight: 600;
                position: sticky;
                top: 0;
                z-index: 10;
            }
            
            .course-header {
                min-width: 200px;
                text-align: right !important;
            }
            
            body:not(.rtl) .course-header {
                text-align: left !important;
            }
            
            .outcome-header {
                min-width: 80px;
                writing-mode: horizontal-tb;
            }
            
            .course-name {
                text-align: right;
                font-weight: 500;
                background-color: #f8fafc;
            }
            
            body:not(.rtl) .course-name {
                text-align: left;
            }
            
            .course-name small {
                color: #64748b;
                font-weight: normal;
            }
            
            .matrix-cell {
                background-color: #ffffff;
                transition: background-color 0.2s;
            }
            
            .matrix-cell:hover {
                background-color: #f0f4f8;
            }
            
            .matrix-checkbox {
                width: 20px;
                height: 20px;
                cursor: pointer;
            }
            
            .matrix-legend {
                margin-top: 20px;
                padding: 15px;
                background: #f8fafc;
                border-radius: 6px;
            }
            
            .legend-item {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #475569;
            }
            
            @media (max-width: 768px) {
                .header-actions {
                    flex-direction: column;
                }
                
                .outcome-header {
                    writing-mode: vertical-rl;
                    min-width: 50px;
                }
            }
        `;
        document.head.appendChild(style);
    },

    setupEventListeners() {
        const programSelect = document.getElementById('program-select');
        const matrixContainer = document.getElementById('matrix-container');
        const saveBtn = document.getElementById('save-matrix-btn');
        const exportBtn = document.getElementById('export-excel-btn');

        // Program selection
        programSelect.addEventListener('change', (e) => {
            const programId = parseInt(e.target.value);
            if (programId) {
                this.selectedProgramId = programId;
                matrixContainer.style.display = 'block';
            } else {
                matrixContainer.style.display = 'none';
            }
        });

        // Matrix checkbox changes
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('matrix-checkbox')) {
                const courseId = e.target.dataset.course;
                const outcomeId = e.target.dataset.outcome;
                const key = `${courseId}-${outcomeId}`;

                if (e.target.checked) {
                    this.matrix[key] = true;
                } else {
                    delete this.matrix[key];
                }
            }
        });

        // Save button
        saveBtn.addEventListener('click', () => {
            this.saveMatrix();
        });

        // Export button
        exportBtn.addEventListener('click', () => {
            this.exportToExcel();
        });
    },

    saveMatrix() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        // In real app, send to backend
        Toast.success(
            currentLang === 'ar' ? 'تم حفظ المصفوفة بنجاح' : 'Matrix saved successfully'
        );
    },

    exportToExcel() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        // In real app, generate Excel file
        Toast.info(
            currentLang === 'ar' ? 'جاري تصدير الملف...' : 'Exporting file...'
        );

        setTimeout(() => {
            Toast.success(
                currentLang === 'ar' ? 'تم التصدير بنجاح' : 'Exported successfully'
            );
        }, 1000);
    }
};

// Initialize when page is loaded
if (typeof window !== 'undefined') {
    window.SkillsMatrix = SkillsMatrix;
}
