/**
 * Program Description Page
 * صفحة توصيف البرنامج
 * Comprehensive program description with objectives, employment, teaching methods
 */

const ProgramDescription = {
    currentData: {},
    programs: [],
    selectedProgramId: null,

    init() {
        this.loadSampleData();
        this.renderPage();
        this.setupEventListeners();
    },

    loadSampleData() {
        // Load programs
        this.programs = [
            { id: 1, code: 'CS', nameAr: 'علوم الحاسب', nameEn: 'Computer Science' },
            { id: 2, code: 'IS', nameAr: 'نظم المعلومات', nameEn: 'Information Systems' },
            { id: 3, code: 'AI', nameAr: 'الذكاء الاصطناعي', nameEn: 'Artificial Intelligence' }
        ];

        // Sample program descriptions
        this.currentData = {
            1: {
                programId: 1,
                visionAr: 'أن يكون البرنامج رائداً في تعليم علوم الحاسب',
                visionEn: 'To be a leading program in computer science education',
                missionAr: 'تقديم تعليم متميز في علوم الحاسب',
                missionEn: 'Provide excellent education in computer science',
                objectivesAr: '1. تخريج كوادر مؤهلة\n2. تطوير البحث العلمي\n3. خدمة المجتمع',
                objectivesEn: '1. Graduate qualified personnel\n2. Develop research\n3. Serve community',
                employmentAr: 'مبرمج، محلل نظم، مهندس برمجيات',
                employmentEn: 'Programmer, Systems Analyst, Software Engineer',
                teachingMethodsAr: 'محاضرات، ورش عمل، مشاريع عملية',
                teachingMethodsEn: 'Lectures, Workshops, Practical Projects',
                assessmentMethodsAr: 'امتحانات، مشاريع، عروض تقديمية',
                assessmentMethodsEn: 'Exams, Projects, Presentations'
            }
        };
    },

    renderPage() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const pageContent = document.getElementById('pageContent');

        const title = currentLang === 'ar' ? 'توصيف البرنامج' : 'Program Description';
        const description = currentLang === 'ar'
            ? 'توصيف شامل للبرنامج الأكاديمي يشمل الرؤية والرسالة والأهداف'
            : 'Comprehensive program description including vision, mission, and objectives';

        pageContent.innerHTML = `
            <div class="page-header">
                <div>
                    <h2 class="page-title">${title}</h2>
                    <p class="page-description">${description}</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>${currentLang === 'ar' ? 'اختر البرنامج' : 'Select Program'}</label>
                        <select id="program-select" class="form-control">
                            <option value="">${currentLang === 'ar' ? 'اختر برنامج...' : 'Select a program...'}</option>
                            ${this.programs.map(p => `
                                <option value="${p.id}">${currentLang === 'ar' ? p.nameAr : p.nameEn}</option>
                            `).join('')}
                        </select>
                    </div>
                    
                    <div id="description-form" style="display: none;">
                        <form id="program-desc-form">
                            <h3 class="section-title">${currentLang === 'ar' ? 'الرؤية والرسالة' : 'Vision & Mission'}</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'الرؤية (عربي)' : 'Vision (Arabic)'}</label>
                                    <textarea name="visionAr" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'الرؤية (إنجليزي)' : 'Vision (English)'}</label>
                                    <textarea name="visionEn" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'الرسالة (عربي)' : 'Mission (Arabic)'}</label>
                                    <textarea name="missionAr" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'الرسالة (إنجليزي)' : 'Mission (English)'}</label>
                                    <textarea name="missionEn" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            
                            <h3 class="section-title">${currentLang === 'ar' ? 'الأهداف' : 'Objectives'}</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'أهداف البرنامج (عربي)' : 'Program Objectives (Arabic)'}</label>
                                    <textarea name="objectivesAr" class="form-control" rows="5"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'أهداف البرنامج (إنجليزي)' : 'Program Objectives (English)'}</label>
                                    <textarea name="objectivesEn" class="form-control" rows="5"></textarea>
                                </div>
                            </div>
                            
                            <h3 class="section-title">${currentLang === 'ar' ? 'فرص العمل' : 'Employment Opportunities'}</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'فرص العمل (عربي)' : 'Employment (Arabic)'}</label>
                                    <textarea name="employmentAr" class="form-control" rows="4"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'فرص العمل (إنجليزي)' : 'Employment (English)'}</label>
                                    <textarea name="employmentEn" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                            
                            <h3 class="section-title">${currentLang === 'ar' ? 'طرق التدريس والتقييم' : 'Teaching & Assessment Methods'}</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'طرق التدريس (عربي)' : 'Teaching Methods (Arabic)'}</label>
                                    <textarea name="teachingMethodsAr" class="form-control" rows="4"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'طرق التدريس (إنجليزي)' : 'Teaching Methods (English)'}</label>
                                    <textarea name="teachingMethodsEn" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'أساليب التقييم (عربي)' : 'Assessment Methods (Arabic)'}</label>
                                    <textarea name="assessmentMethodsAr" class="form-control" rows="4"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>${currentLang === 'ar' ? 'أساليب التقييم (إنجليزي)' : 'Assessment Methods (English)'}</label>
                                    <textarea name="assessmentMethodsEn" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    ${currentLang === 'ar' ? 'حفظ' : 'Save'}
                                </button>
                                <button type="button" class="btn btn-secondary" id="preview-btn">
                                    ${currentLang === 'ar' ? 'معاينة' : 'Preview'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `;

        this.attachFormStyles();
    },

    attachFormStyles() {
        // Add inline styles for form layout
        const style = document.createElement('style');
        style.textContent = `
            .section-title {
                margin-top: 30px;
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #3E5879;
                color: #3E5879;
                font-size: 18px;
            }
            
            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 20px;
            }
            
            @media (max-width: 768px) {
                .form-row {
                    grid-template-columns: 1fr;
                }
            }
            
            .form-actions {
                display: flex;
                gap: 10px;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #e2e8f0;
            }
            
            body.rtl .form-actions {
                justify-content: flex-start;
            }
            
            body:not(.rtl) .form-actions {
                justify-content: flex-end;
            }
        `;
        document.head.appendChild(style);
    },

    setupEventListeners() {
        const programSelect = document.getElementById('program-select');
        const descForm = document.getElementById('description-form');
        const form = document.getElementById('program-desc-form');
        const previewBtn = document.getElementById('preview-btn');

        // Program selection
        programSelect.addEventListener('change', (e) => {
            const programId = parseInt(e.target.value);
            if (programId) {
                this.selectedProgramId = programId;
                this.loadProgramData(programId);
                descForm.style.display = 'block';
            } else {
                descForm.style.display = 'none';
            }
        });

        // Form submit
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.saveDescription();
        });

        // Preview button
        previewBtn.addEventListener('click', () => {
            this.showPreview();
        });
    },

    loadProgramData(programId) {
        const data = this.currentData[programId] || {};
        const form = document.getElementById('program-desc-form');

        // Populate form fields
        Object.keys(data).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = data[key] || '';
            }
        });
    },

    saveDescription() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const form = document.getElementById('program-desc-form');
        const formData = new FormData(form);

        const data = {
            programId: this.selectedProgramId
        };

        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }

        // Save to currentData
        this.currentData[this.selectedProgramId] = data;

        Toast.success(
            currentLang === 'ar' ? 'تم حفظ توصيف البرنامج بنجاح' : 'Program description saved successfully'
        );
    },

    showPreview() {
        const currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        const data = this.currentData[this.selectedProgramId];
        const program = this.programs.find(p => p.id === this.selectedProgramId);

        if (!data) {
            Toast.warning(currentLang === 'ar' ? 'لا توجد بيانات للمعاينة' : 'No data to preview');
            return;
        }

        const previewHTML = `
            <div class="preview-content">
                <h2 style="text-align: center; color: #3E5879; margin-bottom: 30px;">
                    ${currentLang === 'ar' ? program.nameAr : program.nameEn}
                </h2>
                
                <div class="preview-section">
                    <h3>${currentLang === 'ar' ? 'الرؤية' : 'Vision'}</h3>
                    <p>${currentLang === 'ar' ? data.visionAr : data.visionEn}</p>
                </div>
                
                <div class="preview-section">
                    <h3>${currentLang === 'ar' ? 'الرسالة' : 'Mission'}</h3>
                    <p>${currentLang === 'ar' ? data.missionAr : data.missionEn}</p>
                </div>
                
                <div class="preview-section">
                    <h3>${currentLang === 'ar' ? 'الأهداف' : 'Objectives'}</h3>
                    <p style="white-space: pre-line;">${currentLang === 'ar' ? data.objectivesAr : data.objectivesEn}</p>
                </div>
                
                <div class="preview-section">
                    <h3>${currentLang === 'ar' ? 'فرص العمل' : 'Employment Opportunities'}</h3>
                    <p>${currentLang === 'ar' ? data.employmentAr : data.employmentEn}</p>
                </div>
                
                <div class="preview-section">
                    <h3>${currentLang === 'ar' ? 'طرق التدريس' : 'Teaching Methods'}</h3>
                    <p>${currentLang === 'ar' ? data.teachingMethodsAr : data.teachingMethodsEn}</p>
                </div>
                
                <div class="preview-section">
                    <h3>${currentLang === 'ar' ? 'أساليب التقييم' : 'Assessment Methods'}</h3>
                    <p>${currentLang === 'ar' ? data.assessmentMethodsAr : data.assessmentMethodsEn}</p>
                </div>
            </div>
            
            <style>
                .preview-content {
                    padding: 20px;
                }
                .preview-section {
                    margin-bottom: 25px;
                    padding: 15px;
                    background: #f8fafc;
                    border-radius: 6px;
                }
                .preview-section h3 {
                    color: #3E5879;
                    margin-top: 0;
                    margin-bottom: 10px;
                    font-size: 16px;
                }
                .preview-section p {
                    margin: 0;
                    color: #475569;
                    line-height: 1.6;
                }
            </style>
        `;

        const modal = new Modal({
            titleAr: 'معاينة توصيف البرنامج',
            titleEn: 'Program Description Preview',
            fields: [],
            size: 'large'
        });

        modal.renderFields = () => previewHTML;
        modal.show();

        setTimeout(() => {
            const submitBtn = document.querySelector('.modal-submit');
            if (submitBtn) submitBtn.style.display = 'none';
        }, 50);
    }
};

// Initialize when page is loaded
if (typeof window !== 'undefined') {
    window.ProgramDescription = ProgramDescription;
}
