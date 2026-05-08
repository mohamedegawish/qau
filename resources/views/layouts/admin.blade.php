@extends('layouts.app')

@section('content')
<div class="dashboard-layout">

    <!-- Top Navigation -->
    <div class="top-nav">
        <div class="top-nav-left">
            <!-- Mobile hamburger -->
            <button class="hamburger-btn" onclick="toggleMobileSidebar()" aria-label="Toggle sidebar">
                <i data-lucide="menu" style="width:22px;height:22px;"></i>
            </button>
            <h1>
                <img src="{{ asset('images/logo.png') }}" alt="Delta University Logo" class="logo">
                <span class="nav-title">Delta University</span>
            </h1>
        </div>
        <div class="top-nav-right">
            <!-- Language Toggle -->
            <button id="langToggle" class="lang-toggle" title="Switch Language">
                <i data-lucide="globe" style="width:16px;height:16px;"></i>
                <span id="currentLang">EN</span>
            </button>

            <div class="profile-info">
                <div class="user-avatar">{{ mb_substr(Auth::user()->name ?? 'AD', 0, 2, 'UTF-8') }}</div>
                <div class="user-details">
                    <h3>{{ Auth::user()->name ?? 'Super Admin' }}</h3>
                    <p>Super Administrator</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Admin Dashboard</h2>
            </div>

            <nav class="sidebar-nav">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item-child {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   style="display:flex; align-items:center; gap:8px; padding: 10px 16px;">
                    <i data-lucide="layout-dashboard" style="width:16px;height:16px;flex-shrink:0;"></i>
                    <span>Dashboard</span>
                </a>

                <!-- University Management -->
                <div class="nav-item-parent {{ request()->routeIs('admin.universities.*') || request()->routeIs('admin.faculties.*') || request()->routeIs('admin.departments.*') ? 'expanded' : '' }}" data-section="university-management">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="building-2" style="width:16px;height:16px;flex-shrink:0;"></i>
                            University Management
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('admin.universities.*') || request()->routeIs('admin.faculties.*') || request()->routeIs('admin.departments.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('admin.universities.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.universities.*') ? 'active' : '' }}">Universities</a>
                        <a href="{{ route('admin.faculties.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.faculties.*') ? 'active' : '' }}">Faculties</a>
                        <a href="{{ route('admin.departments.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">Departments</a>
                    </div>
                </div>

                <!-- Academic Programs -->
                <div class="nav-item-parent {{ request()->routeIs('admin.programs.*') ? 'expanded' : '' }}" data-section="academic-programs">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="graduation-cap" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Academic Programs
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('admin.programs.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('admin.programs.create') }}"
                           class="nav-item-child {{ request()->routeIs('admin.programs.create') ? 'active' : '' }}">Create New Program</a>
                        <a href="{{ route('admin.programs.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.programs.index') ? 'active' : '' }}">Manage Programs</a>
                        <a href="{{ route('admin.programs.overview') }}"
                           class="nav-item-child {{ request()->routeIs('admin.programs.overview') ? 'active' : '' }}">Overview & Statistics</a>
                    </div>
                </div>

                <!-- User Management -->
                <div class="nav-item-parent {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') ? 'expanded' : '' }}" data-section="user-management">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="users" style="width:16px;height:16px;flex-shrink:0;"></i>
                            User Management
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('admin.users.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">All Users</a>
                        <a href="{{ route('admin.roles.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Roles & Permissions</a>
                    </div>
                </div>

                <!-- Approvals -->
                <div class="nav-item-parent {{ request()->routeIs('admin.approvals.*') ? 'expanded' : '' }}" data-section="approvals">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="clipboard-check" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Approvals & Review
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('admin.approvals.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('admin.approvals.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.approvals.*') && !request('status') ? 'active' : '' }}">All Specifications</a>
                        <a href="{{ route('admin.approvals.index', ['status' => 'under_review']) }}"
                           class="nav-item-child {{ request('status') === 'under_review' ? 'active' : '' }}">Under Review</a>
                        <a href="{{ route('admin.approvals.index', ['status' => 'approved']) }}"
                           class="nav-item-child {{ request('status') === 'approved' ? 'active' : '' }}">Approved</a>
                    </div>
                </div>

                <!-- Reports -->
                <div class="nav-item-parent {{ request()->routeIs('admin.reports.*') ? 'expanded' : '' }}" data-section="reports">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="bar-chart-2" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Reports
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('admin.reports.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('admin.reports.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.reports.*') && !request('tab') ? 'active' : '' }}">Reports Center</a>
                        <a href="{{ route('admin.reports.index', ['tab' => 'program_specs']) }}"
                           class="nav-item-child {{ request('tab') === 'program_specs' ? 'active' : '' }}">Program Specifications</a>
                        <a href="{{ route('admin.reports.index', ['tab' => 'program_reports']) }}"
                           class="nav-item-child {{ request('tab') === 'program_reports' ? 'active' : '' }}">Program Reports</a>
                        <a href="{{ route('admin.reports.index', ['tab' => 'course_specs']) }}"
                           class="nav-item-child {{ request('tab') === 'course_specs' ? 'active' : '' }}">Course Specifications</a>
                        <a href="{{ route('admin.reports.index', ['tab' => 'course_reports']) }}"
                           class="nav-item-child {{ request('tab') === 'course_reports' ? 'active' : '' }}">Course Reports</a>
                        <a href="{{ route('admin.reports.annual-plans') }}"
                           class="nav-item-child {{ request()->routeIs('admin.reports.annual-plans') ? 'active' : '' }}">Annual Faculty Plans</a>
                        <a href="{{ route('admin.annual-reports.index') }}"
                           class="nav-item-child {{ request()->routeIs('admin.annual-reports.*') ? 'active' : '' }}">Annual Faculty Reports</a>
                    </div>
                </div>
            </nav>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" id="logoutForm" style="display: none;">
                @csrf
            </form>
            <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                <span>Logout</span>
            </a>
        </aside>

        <main class="main-content">
            <div id="pageContent">
                @yield('dashboard_content')
            </div>
        </main>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Delta University &mdash; Quality Management System
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Router !== 'undefined') {
            const router = new Router();
            router.setupDashboardHandlers();
            
            // Expand parent if child is active (Laravel handled)
            document.querySelectorAll('.nav-item-child.active').forEach(link => {
                const submenu = link.closest('.submenu');
                if (submenu) {
                    submenu.classList.remove('collapsed');
                    submenu.classList.add('expanded');
                    const parent = submenu.closest('.nav-item-parent');
                    if (parent) parent.classList.add('expanded');
                }
            });
        }

        lucide.createIcons();
    });
</script>
@endpush
@endsection
