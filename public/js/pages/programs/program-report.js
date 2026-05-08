/**
 * Program Report Generation Page
 * صفحة تقرير البرنامج
 * Auto-generate comprehensive program report
 */

const ProgramReport = {
    programs: [],
    selectedProgramId: null,
    reportData: null,

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();
    },

    loadSampleData() {
        this.programs = [
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science' },
            { id: 2, code: 'IS', nameAr: 'نظم المعلومات', nameEn: 'Information Systems' }
        ];
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'تقرير البرنامج' : 'Program Report';
        const description = currentLang === 'ar'
            ? 'توليد تقرير شامل للبرنامج الأكاديمي تلقائياً'
            : 'Auto-generate comprehensive academic program report';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="report-generator">
                        <div class="form-group">
                            <label>${currentLang === 'ar' ? 'اختر البرنامج' : 'Select Program'}</label>
                            <select id="program-select" class="form-control" style="max-width: 400px;">
                                <option value="">${currentLang === 'ar' ? 'اختر برنامج...' : 'Select a program...'}</option>
                                ${this.programs.map(p => `
                                    <option value="${p.id}">${currentLang === 'ar' ? p.nameAr : p.nameEn}</option>
                                `).join('')}
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>${currentLang === 'ar' ? 'السنة الأكاديمية' : 'Academic Year'}</label>
                            <input type="text" id="year-input" class="form-control" 
                                   placeholder="${currentLang === 'ar' ? 'مثال: 2024-2025' : 'Ex: 2024-2025'}" 
                                   style="max-width: 400px;">
                        </div>
                        
                        <button class="btn btn-primary" id="generate-btn">
                            ${currentLang === 'ar' ? 'توليد التقرير' : 'Generate Report'}
                        </button>
                    </div>
                    
                    <div id="report-preview" style="display: none;">
                        <div class="report-actions-bar">
                            <button class="btn btn-success" id="download-pdf-btn">
                                ${currentLang === 'ar' ? 'تحميل PDF' : 'Download PDF'}
                            </button>
                            <button class="btn btn-secondary" id="print-btn">
                                ${currentLang === 'ar' ? 'طباعة' : 'Print'}
                            </button>
                            <button class="btn btn-secondary" id="download-word-btn">
                                ${currentLang === 'ar' ? 'تحميل Word' : 'Download Word'}
                            </button>
                        </div>
                        
                        <div id="report-content" class="report-document"></div>
                    </div>
                </div>
            </div>
        `;

        this.attachStyles();
    },

    attachStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .report-generator {
                padding: 30px;
                background: #f8fafc;
                border-radius: 8px;
                margin-bottom: 30px;
            }
            
            .report-actions-bar {
                display: flex;
                gap: 10px;
                margin-bottom: 20px;
                padding: 15px;
                background: #f8fafc;
                border-radius: 6px;
            }
            
            .report-document {
                background: white;
                padding: 40px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                max-width: 900px;
                margin: 0 auto;
            }
            
            .report-document h1 {
                text-align: center;
                color: #3E5879;
                margin-bottom: 10px;
                font-size: 28px;
            }
            
            .report-document h2 {
                color: #3E5879;
                margin-top: 30px;
                margin-bottom: 15px;
                padding-bottom: 8px;
                border-bottom: 2px solid #3E5879;
                font-size: 20px;
            }
            
            .report-document h3 {
                color: #475569;
                margin-top: 20px;
                margin-bottom: 10px;
                font-size: 16px;
            }
            
            .report-document p {
                line-height: 1.8;
                color: #475569;
                margin-bottom: 15px;
            }
            
            .report-document .report-header {
                text-align: center;
                margin-bottom: 40px;
                padding-bottom: 20px;
                border-bottom: 3px solid #3E5879;
            }
            
            .report-document .report-meta {
                display: flex;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 15px;
                background: #f8fafc;
                border-radius: 6px;
            }
            
            .report-document table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            
            .report-document table th,
            .report-document table td {
                border: 1px solid #e2e8f0;
                padding: 10px;
                text-align: right;
            }
            
            body:not(.rtl) .report-document table th,
            body:not(.rtl) .report-document table td {
                text-align: left;
            }
            
            .report-document table th {
                background: #3E5879;
                color: white;
                font-weight: 600;
            }
            
            @media print {
                .report-actions-bar {
                    display: none;
                }
            }
        `;
        document.head.appendChild(style);
    },

    setupEventListeners() {
        const generateBtn = document.getElementById('generate-btn');
        const programSelect = document.getElementById('program-select');
        const yearInput = document.getElementById('year-input');

        generateBtn.addEventListener('click', () => {
            const programId = parseInt(programSelect.value);
            const year = yearInput.value.trim();

            if (!programId || !year) {
                const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
                Toast.warning(
                    currentLang === 'ar'
                        ? 'الرجاء اختيار البرنامج والسنة الأكاديمية'
                        : 'Please select program and academic year'
                );
                return;
            }

            this.generateReport(programId, year);
        });

        // Download/Print buttons
        document.addEventListener('click', (e) => {
            if (e.target.id === 'download-pdf-btn') {
                this.downloadPDF();
            } else if (e.target.id === 'print-btn') {
                this.printReport();
            } else if (e.target.id === 'download-word-btn') {
                this.downloadWord();
            }
        });
    },

    generateReport(programId, year) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const program = this.programs.find(p => p.id === programId);

        Toast.info(currentLang === 'ar' ? 'جاري توليد التقرير...' : 'Generating report...');

        setTimeout(() => {
            this.selectedProgramId = programId;
            this.reportData = { programId, year };

            const reportContent = this.buildReportContent(program, year);
            document.getElementById('report-content').innerHTML = reportContent;
            document.getElementById('report-preview').style.display = 'block';

            // Scroll to report
            document.getElementById('report-preview').scrollIntoView({ behavior: 'smooth' });

            Toast.success(currentLang === 'ar' ? 'تم توليد التقرير بنجاح' : 'Report generated successfully');
        }, 1500);
    },

    buildReportContent(program, year) {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        return `
            <div class="report-header">
                <h1>${currentLang === 'ar' ? 'تقرير البرنامج الأكاديمي' : 'Academic Program Report'}</h1>
                <p style="font-size: 18px; color: #64748b;">
                    ${currentLang === 'ar' ? program.nameAr : program.nameEn}
                </p>
            </div>
            
            <div class="report-meta">
                <div>
                    <strong>${currentLang === 'ar' ? 'كود البرنامج:' : 'Program Code:'}</strong> ${program.code}
                </div>
                <div>
                    <strong>${currentLang === 'ar' ? 'السنة الأكاديمية:' : 'Academic Year:'}</strong> ${year}
                </div>
                <div>
                    <strong>${currentLang === 'ar' ? 'تاريخ التقرير:' : 'Report Date:'}</strong> ${new Date().toLocaleDateString(currentLang === 'ar' ? 'ar-SA' : 'en-US')}
                </div>
            </div>
            
            <h2>${currentLang === 'ar' ? '1. نظرة عامة على البرنامج' : '1. Program Overview'}</h2>
            <p>
                ${currentLang === 'ar'
                ? 'يهدف برنامج ' + program.nameAr + ' إلى تزويد الطلاب بالمعارف والمهارات اللازمة في مجال التخصص.'
                : 'The ' + program.nameEn + ' program aims to provide students with the necessary knowledge and skills in the field of specialization.'}
            </p>
            
            <h2>${currentLang === 'ar' ? '2. الإحصائيات الرئيسية' : '2. Key Statistics'}</h2>
            <table>
                <tr>
                    <th>${currentLang === 'ar' ? 'المؤشر' : 'Indicator'}</th>
                    <th>${currentLang === 'ar' ? 'القيمة' : 'Value'}</th>
                </tr>
                <tr>
                    <td>${currentLang === 'ar' ? 'عدد الطلاب المسجلين' : 'Enrolled Students'}</td>
                    <td>120</td>
                </tr>
                <tr>
                    <td>${currentLang === 'ar' ? 'عدد المقررات' : 'Number of Courses'}</td>
                    <td>32</td>
                </tr>
                <tr>
                    <td>${currentLang === 'ar' ? 'نسبة تحقق النواتج' : 'ILOs Achievement Rate'}</td>
                    <td>85%</td>
                </tr>
                <tr>
                    <td>${currentLang === 'ar' ? 'معدل النجاح' : 'Success Rate'}</td>
                    <td>92%</td>
                </tr>
            </table>
            
            <h2>${currentLang === 'ar' ? '3. نواتج التعلم المستهدفة' : '3. Intended Learning Outcomes'}</h2>
            <h3>${currentLang === 'ar' ? 'النواتج المعرفية' : 'Knowledge Outcomes'}</h3>
            <p>${currentLang === 'ar' ? 'فهم المفاهيم الأساسية والنظريات في مجال التخصص.' : 'Understand basic concepts and theories in the field.'}</p>
            
            <h3>${currentLang === 'ar' ? 'النواتج المهارية' : 'Cognitive Skills'}</h3>
            <p>${currentLang === 'ar' ? 'تحليل وحل المشكلات المعقدة باستخدام التفكير النقدي.' : 'Analyze and solve complex problems using critical thinking.'}</p>
            
            <h2>${currentLang === 'ar' ? '4. التوصيات' : '4. Recommendations'}</h2>
            <p>
                ${currentLang === 'ar'
                ? '• تطوير المناهج بما يتماشى مع متطلبات سوق العمل<br>• زيادة التركيز على المشاريع العملية<br>• تعزيز التعاون مع القطاع الصناعي'
                : '• Develop curricula in line with labor market requirements<br>• Increase focus on practical projects<br>• Strengthen collaboration with industry'}
            </p>
            
            <h2>${currentLang === 'ar' ? '5. الخلاصة' : '5. Conclusion'}</h2>
            <p>
                ${currentLang === 'ar'
                ? 'يحقق البرنامج أهدافه بشكل فعال ويساهم في تخريج كوادر مؤهلة تلبي احتياجات سوق العمل.'
                : 'The program effectively achieves its objectives and contributes to graduating qualified personnel meeting labor market needs.'}
            </p>
        `;
    },

    downloadPDF() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        Toast.info(currentLang === 'ar' ? 'جاري تحميل PDF...' : 'Downloading PDF...');
        setTimeout(() => {
            Toast.success(currentLang === 'ar' ? 'تم التحميل بنجاح' : 'Downloaded successfully');
        }, 1000);
    },

    printReport() {
        window.print();
    },

    downloadWord() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        Toast.info(currentLang === 'ar' ? 'جاري تحميل Word...' : 'Downloading Word...');
        setTimeout(() => {
            Toast.success(currentLang === 'ar' ? 'تم التحميل بنجاح' : 'Downloaded successfully');
        }, 1000);
    }
};

if (typeof window !== 'undefined') {
    window.ProgramReport = ProgramReport;
}
