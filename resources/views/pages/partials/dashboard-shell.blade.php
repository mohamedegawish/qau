<div class="dashboard-layout">
    <div class="top-nav">
        <h1>
            <img src="{{ asset('images/logo.png') }}" alt="Delta University Logo" class="logo">
            <span data-ar="Delta University" data-en="Delta University">Delta University</span>
        </h1>
        <div style="display: flex; align-items: center; gap: 20px;">
            <!-- Language Toggle -->
            <button id="langToggle" class="lang-toggle" data-title-ar="Switch Language" data-title-en="Switch Language"
                title="Switch Language">
                <span class="lang-icon"><i data-lucide="globe" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                <span id="currentLang">EN</span>
            </button>

            <div class="profile-info">
                <div class="user-avatar">JS</div>
                <div class="user-details">
                    <h3>Dr. John Smith</h3>
                    <p>Computer Science</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2 data-ar="SPRING 2025-2026" data-en="SPRING 2025-2026">SPRING 2025-2026</h2>
            </div>

            <nav class="sidebar-nav">
                <!-- 1. Academic Programs -->
                <div class="nav-item-parent" data-section="academic-programs">
                    <div class="nav-item-header" data-label-ar="Academic Programs" data-label-en="Academic Programs">
                        <span class="nav-label">Academic Programs</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="program-definition"
                            data-label-ar="Program Definition" data-label-en="Program Definition">Program Definition</a>
                        <a href="#" class="nav-item-child" data-page="output-type" data-label-ar="Output Type"
                            data-label-en="Output Type">Output Type</a>
                        <a href="#" class="nav-item-child" data-page="learning-outcomes"
                            data-label-ar="Learning Outcomes" data-label-en="Learning Outcomes">Learning Outcomes</a>
                        <a href="#" class="nav-item-child" data-page="program-description"
                            data-label-ar="Program Description" data-label-en="Program Description">Program Description</a>
                        <a href="#" class="nav-item-child" data-page="skills-matrix"
                            data-label-ar="Skills Matrix" data-label-en="Skills Matrix">Skills Matrix</a>
                        <a href="#" class="nav-item-child" data-page="program-report"
                            data-label-ar="Program Report" data-label-en="Program Report">Program Report</a>
                        <a href="#" class="nav-item-child" data-page="export-reports"
                            data-label-ar="Export Reports" data-label-en="Export Reports">Export Reports</a>
                        <a href="#" class="nav-item-child" data-page="program-reports" data-label-ar="Reports"
                            data-label-en="Reports">Reports</a>
                    </div>
                </div>

                <!-- 2. Regulations & Courses -->
                <div class="nav-item-parent" data-section="regulations-courses">
                    <div class="nav-item-header" data-label-ar="Regulations & Courses"
                        data-label-en="Regulations & Courses">
                        <span class="nav-label">Regulations & Courses</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="regulations-definition"
                            data-label-ar="Regulations Definition" data-label-en="Regulations Definition">Regulations Definition</a>
                        <a href="#" class="nav-item-child" data-page="courses-definition"
                            data-label-ar="Courses Definition" data-label-en="Courses Definition">Courses Definition</a>
                    </div>
                </div>

                <!-- 3. Academic Schedules -->
                <div class="nav-item-parent" data-section="schedules">
                    <div class="nav-item-header" data-label-ar="Academic Schedules"
                        data-label-en="Academic Schedules">
                        <span class="nav-label">Academic Schedules</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="current-regulation"
                            data-label-ar="Current Regulation" data-label-en="Current Regulation">Current Regulation</a>
                        <a href="#" class="nav-item-child" data-page="add-semester-courses"
                            data-label-ar="Add Semester Courses" data-label-en="Add Semester Courses">Add Semester Courses</a>
                        <a href="#" class="nav-item-child" data-page="add-lecturers" data-label-ar="Add Lecturers"
                            data-label-en="Add Lecturers">Add Lecturers</a>
                        <a href="#" class="nav-item-child" data-page="schedule-reports" data-label-ar="Reports"
                            data-label-en="Reports">Reports</a>
                    </div>
                </div>

                <!-- 4. Courses -->
                <div class="nav-item-parent" data-section="courses">
                    <div class="nav-item-header" data-label-ar="Courses" data-label-en="Courses">
                        <span class="nav-label">Courses</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="course-responsible"
                            data-label-ar="Course Responsible" data-label-en="Course Responsible">Course Responsible</a>
                        <a href="#" class="nav-item-child" data-page="course-description"
                            data-label-ar="Course Description" data-label-en="Course Description">Course Description</a>
                        <a href="#" class="nav-item-child" data-page="course-report" data-label-ar="Course Report"
                            data-label-en="Course Report">Course Report</a>
                    </div>
                </div>

                <!-- 5. Faculty Activities -->
                <div class="nav-item-parent" data-section="faculty">
                    <div class="nav-item-header" data-label-ar="Faculty Activities"
                        data-label-en="Faculty Activities">
                        <span class="nav-label">Faculty Activities</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="faculty-members"
                            data-label-ar="Faculty Members" data-label-en="Faculty Members">Faculty Members</a>
                        <a href="#" class="nav-item-child" data-page="annual-plan" data-label-ar="Annual Plan"
                            data-label-en="Annual Plan">Annual Plan</a>
                        <a href="#" class="nav-item-child" data-page="annual-report"
                            data-label-ar="Annual Report" data-label-en="Annual Report">Annual Report</a>
                        <a href="#" class="nav-item-child" data-page="export-annual"
                            data-label-ar="Export Annual Report"
                            data-label-en="Export Annual Report">Export Annual Report</a>
                    </div>
                </div>

                <!-- 6. Students -->
                <div class="nav-item-parent" data-section="students">
                    <div class="nav-item-header" data-label-ar="Students" data-label-en="Students">
                        <span class="nav-label">Students</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="student-data" data-label-ar="Student Data"
                            data-label-en="Student Data">Student Data</a>
                    </div>
                </div>

                <!-- 7. Surveys -->
                <div class="nav-item-parent" data-section="surveys">
                    <div class="nav-item-header" data-label-ar="Surveys" data-label-en="Surveys">
                        <span class="nav-label">Surveys</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="surveys-list" data-label-ar="Surveys"
                            data-label-en="Surveys">Surveys</a>
                        <a href="#" class="nav-item-child" data-page="post-survey" data-label-ar="Post Survey"
                            data-label-en="Post Survey">Post Survey</a>
                        <a href="#" class="nav-item-child" data-page="survey-responses"
                            data-label-ar="Survey Responses" data-label-en="Survey Responses">Survey Responses</a>
                        <a href="#" class="nav-item-child" data-page="block-results"
                            data-label-ar="Block Results" data-label-en="Block Results">Block Results</a>
                        <a href="#" class="nav-item-child" data-page="survey-reports" data-label-ar="Reports"
                            data-label-en="Reports">Reports</a>
                    </div>
                </div>

                <!-- 8. Reports & Statistics -->
                <div class="nav-item-parent" data-section="reports-statistics">
                    <div class="nav-item-header" data-label-ar="Reports & Statistics"
                        data-label-en="Reports & Statistics">
                        <span class="nav-label">Reports & Statistics</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="system-reports"
                            data-label-ar="System Reports" data-label-en="System Reports">System Reports</a>
                        <a href="#" class="nav-item-child" data-page="quality-reports"
                            data-label-ar="Quality Reports" data-label-en="Quality Reports">Quality Reports</a>
                    </div>
                </div>

                <!-- 9. System Supervision -->
                <div class="nav-item-parent" data-section="supervision">
                    <div class="nav-item-header" data-label-ar="System Supervision"
                        data-label-en="System Supervision">
                        <span class="nav-label">System Supervision</span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        <a href="#" class="nav-item-child" data-page="user-permissions"
                            data-label-ar="User Permissions" data-label-en="User Permissions">User Permissions</a>
                        <a href="#" class="nav-item-child" data-page="add-admin" data-label-ar="Add Administrator"
                            data-label-en="Add Administrator">Add Administrator</a>
                        <a href="#" class="nav-item-child" data-page="student-data-extraction"
                            data-label-ar="Student Data" data-label-en="Student Data">Student Data</a>
                    </div>
                </div>
            </nav>

            <!-- Logout Button (Fixed at bottom of sidebar) -->
            <a href="#" class="logout-btn" id="logoutBtn">
                <span class="nav-item-icon"><i data-lucide="log-out" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></span>
                <span data-ar="Logout" data-en="Logout">Logout</span>
            </a>
        </aside>

        <main class="main-content">
            <div class="main-header" style="display: none;">
                <h2>Quality System</h2>
            </div>

            <div id="pageContent">
                <!-- Content will be dynamically loaded here -->
            </div>
        </main>
    </div>

    <div class="footer">
        © 2025 Delta University. Designed dynamically for users.
    </div>
</div>
