/**
 * Course Report Page Script
 */

const CourseReport = {
    init: function () {
        this.populateCourses();
        this.attachEventListeners();
    },

    populateCourses: function () {
        const select = document.getElementById('course-select-report');
        if (!select) return;

        const courses = [
            { id: 1, nameAr: 'مقدمة في علوم الحاسب', nameEn: 'Introduction to CS' },
            { id: 2, nameAr: 'برمجة 1', nameEn: 'Programming 1' },
            { id: 3, nameAr: 'هياكل بيانات', nameEn: 'Data Structures' }
        ];

        while (select.options.length > 1) select.remove(1);

        courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course.id;
            option.setAttribute('data-name-ar', course.nameAr);
            option.setAttribute('data-name-en', course.nameEn);
            option.textContent = t(course.nameAr, course.nameEn);
            select.appendChild(option);
        });
    },

    attachEventListeners: function () {
        const select = document.getElementById('course-select-report');
        const saveBtn = document.getElementById('save-report-btn');
        const printBtn = document.getElementById('print-report-btn');

        if (select) {
            select.addEventListener('change', (e) => {
                if (e.target.value) {
                    this.loadReport(e.target.value);
                } else {
                    document.getElementById('report-content').style.display = 'none';
                }
            });
        }

        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                const courseId = document.getElementById('course-select-report').value;
                if (!courseId) {
                    showToast(t('الرجاء اختيار المقرر أولاً', 'Please select a course first'), 'warning');
                    return;
                }
                this.showConfirmSaveModal();
            });
        }

        if (printBtn) {
            printBtn.addEventListener('click', () => {
                const courseId = document.getElementById('course-select-report').value;
                if (!courseId) {
                    showToast(t('الرجاء اختيار المقرر أولاً', 'Please select a course first'), 'warning');
                    return;
                }
                window.print();
            });
        }
    },

    loadReport: function (courseId) {
        const container = document.getElementById('report-content');
        container.style.display = 'block';

        // Simulate loading
        container.innerHTML = `
            <div class="text-center p-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">${t('جاري تحميل بيانات التقرير...', 'Loading report data...')}</p>
            </div>
        `;

        setTimeout(() => {
            this.renderReportForm();
        }, 500);
    },

    renderReportForm: function () {
        const container = document.getElementById('report-content');

        // Mock report sections
        container.innerHTML = `
            <div class="report-section mb-4">
                <h4 class="mb-3 border-bottom pb-2">${t('أولاً: بيانات عامة', 'First: General Information')}</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">${t('عدد الطلاب المسجلين', 'Number of Registered Students')}</label>
                        <input type="number" class="form-control" value="45" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">${t('عدد الطلاب الحاضرين', 'Number of Attending Students')}</label>
                        <input type="number" class="form-control" value="42">
                    </div>
                </div>
            </div>

            <div class="report-section mb-4">
                <h4 class="mb-3 border-bottom pb-2">${t('ثانياً: توزيع التقديرات', 'Second: Grade Distribution')}</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>${t('التقدير', 'Grade')}</th>
                                <th>A+</th>
                                <th>A</th>
                                <th>B+</th>
                                <th>B</th>
                                <th>C+</th>
                                <th>C</th>
                                <th>D+</th>
                                <th>D</th>
                                <th>F</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>${t('العدد', 'Count')}</td>
                                <td><input type="number" class="form-control form-control-sm" value="5"></td>
                                <td><input type="number" class="form-control form-control-sm" value="8"></td>
                                <td><input type="number" class="form-control form-control-sm" value="10"></td>
                                <td><input type="number" class="form-control form-control-sm" value="12"></td>
                                <td><input type="number" class="form-control form-control-sm" value="5"></td>
                                <td><input type="number" class="form-control form-control-sm" value="2"></td>
                                <td><input type="number" class="form-control form-control-sm" value="0"></td>
                                <td><input type="number" class="form-control form-control-sm" value="0"></td>
                                <td><input type="number" class="form-control form-control-sm" value="0"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="report-section mb-4">
                <h4 class="mb-3 border-bottom pb-2">${t('ثالثاً: ملخص النتائج', 'Third: Results Summary')}</h4>
                <div class="mb-3">
                    <label class="form-label">${t('تحليل النتائج', 'Results Analysis')}</label>
                    <textarea class="form-control" rows="4">${t('النتائج مرضية وتعكس مستوى الطلاب.', 'Results are satisfactory and reflect student levels.')}</textarea>
                </div>
            </div>
        `;
    },

    showConfirmSaveModal: function () {
        const modal = new ConfirmModal({
            title: t('حفظ التقرير', 'Save Report'),
            message: t('هل تريد حفظ التقرير؟', 'Do you want to save the report?'),
            onConfirm: () => {
                this.saveReport();
            }
        });
        modal.show();
    },

    saveReport: function () {
        showToast(t('تم حفظ التقرير بنجاح', 'Report saved successfully'), 'success');
    }
};

window.CourseReport = CourseReport;
