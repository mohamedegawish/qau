@extends('layouts.app')

@section('content')
<div class="dashboard-layout">

    <!-- Top Navigation -->
    <div class="top-nav">
        <div class="top-nav-left">
            <button class="hamburger-btn" onclick="toggleMobileSidebar()" aria-label="Toggle sidebar">
                <i data-lucide="menu" style="width:22px;height:22px;"></i>
            </button>
            <h1>
                <img src="{{ asset('images/logo.png') }}" alt="Delta University Logo" class="logo">
                <span class="nav-title">Delta University</span>
            </h1>
        </div>
        <div class="top-nav-right">
            <button id="langToggle" class="lang-toggle" title="Switch Language">
                <i data-lucide="globe" style="width:16px;height:16px;"></i>
                <span id="currentLang">EN</span>
            </button>
            <div class="profile-info">
                <div class="user-avatar">{{ mb_substr(Auth::user()->name ?? 'Dr', 0, 2, 'UTF-8') }}</div>
                <div class="user-details">
                    <h3>{{ Auth::user()->name ?? 'Instructor' }}</h3>
                    <p>Course Instructor</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Instructor Panel</h2>
            </div>

            <nav class="sidebar-nav">
                {{-- Dashboard --}}
                <a href="{{ route('doctor.dashboard') }}"
                   class="nav-item-child {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}"
                   style="display:flex; align-items:center; gap:8px; padding: 10px 16px;">
                    <i data-lucide="layout-dashboard" style="width:16px;height:16px;flex-shrink:0;"></i>
                    <span>Dashboard</span>
                </a>

                {{-- Academic Courses Section --}}
                <div class="nav-item-parent {{ request()->routeIs('doctor.courses.*') ? 'expanded' : '' }}" data-section="courses">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="book-open" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Academic Courses
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('doctor.courses.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('doctor.courses.index') }}"
                           class="nav-item-child {{ request()->routeIs('doctor.courses.*') ? 'active' : '' }}">My Courses</a>
                    </div>
                </div>

                {{-- Quality & Reports Section --}}
                <div class="nav-item-parent {{ request()->routeIs('doctor.specifications.*') || request()->routeIs('doctor.reports.*') ? 'expanded' : '' }}" data-section="quality">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="file-text" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Quality & Reports
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('doctor.specifications.*') || request()->routeIs('doctor.reports.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('doctor.specifications.index') }}"
                           class="nav-item-child {{ request()->routeIs('doctor.specifications.*') ? 'active' : '' }}">Course Specifications</a>
                        <a href="{{ route('doctor.reports.index') }}"
                           class="nav-item-child {{ request()->routeIs('doctor.reports.*') ? 'active' : '' }}">Course Reports</a>
                        <a href="{{ route('doctor.annual-plans.index') }}"
                           class="nav-item-child {{ request()->routeIs('doctor.annual-plans.*') ? 'active' : '' }}">My Annual Plan</a>
                        <a href="{{ route('doctor.annual-reports.index') }}"
                           class="nav-item-child {{ request()->routeIs('doctor.annual-reports.*') ? 'active' : '' }}">Annual Report</a>
                    </div>
                </div>
            </nav>

            <form method="POST" action="{{ route('logout') }}" id="doctorLogoutForm" style="display: none;">
                @csrf
            </form>
            <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('doctorLogoutForm').submit();">
                <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                <span>Logout</span>
            </a>
        </aside>

        <main class="main-content">
            <div id="pageContent">
                @yield('doctor_content')
            </div>
        </main>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Delta University &mdash; Instructor Portal
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Router !== 'undefined') {
            const router = new Router();
            router.setupDashboardHandlers();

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
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush
@endsection
