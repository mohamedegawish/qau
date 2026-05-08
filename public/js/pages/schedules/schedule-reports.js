/**
 * Schedule Reports Page
 * صفحة تقارير الجداول
 */

const ScheduleReports = {
    currentReportType: 'room',

    init() {
        console.log('🚀 Initializing ScheduleReports...');
        this.setupEventListeners();
        this.renderReport(this.currentReportType);
    },

    setupEventListeners() {
        document.addEventListener('click', (e) => {
            if (e.target.closest('#print-schedule-btn')) {
                this.printSchedule();
            }
        });

        // Report type change
        const reportSelect = document.getElementById('report-type-select');
        if (reportSelect) {
            reportSelect.addEventListener('change', (e) => {
                this.currentReportType = e.target.value;
                this.renderReport(e.target.value);
            });
        }
    },

    printSchedule() {
        window.print();
    },

    renderReport(type) {
        const container = document.getElementById('schedule-report-view');
        if (!container) return;

        const currentLang = getCurrentLang();

        let html = '<div class="report-container">';

        switch (type) {
            case 'room':
                html += this.renderRoomSchedule();
                break;
            case 'lecturer':
                html += this.renderLecturerSchedule();
                break;
            case 'student':
                html += this.renderStudentSchedule();
                break;
        }

        html += '</div>';
        container.innerHTML = html;
    },

    renderRoomSchedule() {
        const currentLang = getCurrentLang();

        return `
            <div class="schedule-table">
                <h4 class="mb-3">${t('جدول القاعات', 'Room Schedule')}</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>${t('الوقت', 'Time')}</th>
                            <th>${t('الأحد', 'Sunday')}</th>
                            <th>${t('الاثنين', 'Monday')}</th>
                            <th>${t('الثلاثاء', 'Tuesday')}</th>
                            <th>${t('الأربعاء', 'Wednesday')}</th>
                            <th>${t('الخميس', 'Thursday')}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>8:00 - 10:00</td>
                            <td>CS101 - ${currentLang === 'ar' ? 'قاعة 101' : 'Room 101'}</td>
                            <td>CS102 - ${currentLang === 'ar' ? 'قاعة 102' : 'Room 102'}</td>
                            <td>-</td>
                            <td>CS201 - ${currentLang === 'ar' ? 'قاعة 201' : 'Room 201'}</td>
                            <td>-</td>
                        </tr>
                        <tr>
                            <td>10:00 - 12:00</td>
                            <td>-</td>
                            <td>CS201 - ${currentLang === 'ar' ? 'قاعة 201' : 'Room 201'}</td>
                            <td>CS102 - ${currentLang === 'ar' ? 'قاعة 102' : 'Room 102'}</td>
                            <td>-</td>
                            <td>CS202 - ${currentLang === 'ar' ? 'قاعة 202' : 'Room 202'}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
    },

    renderLecturerSchedule() {
        const currentLang = getCurrentLang();

        return `
            <div class="schedule-table">
                <h4 class="mb-3">${t('جدول المحاضرين', 'Lecturer Schedule')}</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>${t('المحاضر', 'Lecturer')}</th>
                            <th>${t('المقرر', 'Course')}</th>
                            <th>${t('اليوم', 'Day')}</th>
                            <th>${t('الوقت', 'Time')}</th>
                            <th>${t('القاعة', 'Room')}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>${currentLang === 'ar' ? 'د. أحمد محمد' : 'Dr. Ahmed Mohamed'}</td>
                            <td>CS101</td>
                            <td>${t('الأحد', 'Sunday')}</td>
                            <td>8:00 - 10:00</td>
                            <td>${currentLang === 'ar' ? 'قاعة 101' : 'Room 101'}</td>
                        </tr>
                        <tr>
                            <td>${currentLang === 'ar' ? 'د. فاطمة علي' : 'Dr. Fatima Ali'}</td>
                            <td>CS102</td>
                            <td>${t('الاثنين', 'Monday')}</td>
                            <td>8:00 - 10:00</td>
                            <td>${currentLang === 'ar' ? 'قاعة 102' : 'Room 102'}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
    },

    renderStudentSchedule() {
        const currentLang = getCurrentLang();

        return `
            <div class="schedule-table">
                <h4 class="mb-3">${t('جدول الطلاب', 'Student Schedule')}</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>${t('الوقت', 'Time')}</th>
                            <th>${t('الأحد', 'Sunday')}</th>
                            <th>${t('الاثنين', 'Monday')}</th>
                            <th>${t('الثلاثاء', 'Tuesday')}</th>
                            <th>${t('الأربعاء', 'Wednesday')}</th>
                            <th>${t('الخميس', 'Thursday')}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>8:00 - 10:00</td>
                            <td>CS101</td>
                            <td>CS102</td>
                            <td>-</td>
                            <td>CS201</td>
                            <td>-</td>
                        </tr>
                        <tr>
                            <td>10:00 - 12:00</td>
                            <td>-</td>
                            <td>CS201</td>
                            <td>CS102</td>
                            <td>-</td>
                            <td>CS202</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
    }
};
