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
                <div class="user-avatar">{{ mb_substr(Auth::user()->name ?? 'DH', 0, 2, 'UTF-8') }}</div>
                <div class="user-details">
                    <h3>{{ Auth::user()->name ?? 'Department Head' }}</h3>
                    <p>
                        Department Head
                        @if(Auth::user()->hasRole('doctor'))
                            <span style="background: linear-gradient(135deg, #6366F1, #8B5CF6); color: white; padding: 1px 8px; border-radius: 9999px; font-size: 10px; margin-left: 4px;">+ Doctor</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Department Head</h2>
            </div>

            <nav class="sidebar-nav">
                {{-- Dashboard --}}
                <a href="{{ route('dh.dashboard') }}"
                   class="nav-item-child {{ request()->routeIs('dh.dashboard') ? 'active' : '' }}"
                   style="display:flex; align-items:center; gap:8px; padding: 10px 16px;">
                    <i data-lucide="layout-dashboard" style="width:16px;height:16px;flex-shrink:0;"></i>
                    <span>Dashboard</span>
                </a>

                {{-- Program Management section label --}}
                <div class="nav-section-label-custom">PROGRAM MANAGEMENT</div>

                {{-- My Programs --}}
                <a href="{{ route('dh.programs.index') }}"
                   class="nav-item-child {{ request()->routeIs('dh.programs.*') ? 'active' : '' }}"
                   style="display:flex; align-items:center; gap:8px; padding: 10px 16px;">
                    <i data-lucide="graduation-cap" style="width:16px;height:16px;flex-shrink:0;"></i>
                    <span>My Programs</span>
                </a>

                {{-- Program Specification (Form 13) --}}
                <div class="nav-item-parent" data-section="specifications">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="clipboard-list" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Program Specification
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        @php
                            $dhPrograms = \App\Models\AcademicProgram::where('head_id', auth()->id())->get();
                        @endphp
                        @forelse($dhPrograms as $dhProg)
                            <a href="{{ route('dh.specifications.show', $dhProg) }}"
                               class="nav-item-child {{ request()->is('department-head/specifications/'.$dhProg->id.'*') ? 'active' : '' }}">
                                {{ Str::limit($dhProg->getTranslation('name','en') ?: $dhProg->getTranslation('name','ar'), 25) }}
                            </a>
                        @empty
                            <span style="color: #9CA3AF; font-size: 12px; padding: 8px 16px; display: block;">No programs assigned</span>
                        @endforelse
                    </div>
                </div>

                {{-- Program Reports (Form 15) --}}
                <div class="nav-item-parent" data-section="reports">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="bar-chart-2" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Program Reports
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu collapsed">
                        @forelse($dhPrograms as $dhProg)
                            <a href="{{ route('dh.reports.show', $dhProg) }}"
                               class="nav-item-child {{ request()->is('department-head/reports/'.$dhProg->id.'*') ? 'active' : '' }}">
                                {{ Str::limit($dhProg->getTranslation('name','en') ?: $dhProg->getTranslation('name','ar'), 25) }}
                            </a>
                        @empty
                            <span style="color: #9CA3AF; font-size: 12px; padding: 8px 16px; display: block;">No programs assigned</span>
                        @endforelse
                    </div>
                </div>

                {{-- Courses --}}
                <div class="nav-item-parent {{ request()->routeIs('dh.courses.*') ? 'expanded' : '' }}" data-section="courses">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="book-open" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Department Courses
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('dh.courses.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('dh.courses.index') }}"
                           class="nav-item-child {{ request()->routeIs('dh.courses.index') ? 'active' : '' }}">All Courses</a>
                        <a href="{{ route('dh.courses.create') }}"
                           class="nav-item-child {{ request()->routeIs('dh.courses.create') ? 'active' : '' }}">Add Course</a>
                    </div>
                </div>

                {{-- Doctors --}}
                <a href="{{ route('dh.doctors.index') }}"
                   class="nav-item-child {{ request()->routeIs('dh.doctors.*') ? 'active' : '' }}"
                   style="display:flex; align-items:center; gap:8px; padding: 10px 16px;">
                    <i data-lucide="users" style="width:16px;height:16px;flex-shrink:0;"></i>
                    <span>Instructors</span>
                </a>

                {{-- Approvals --}}
                <div class="nav-item-parent {{ request()->routeIs('dh.approvals.*') ? 'expanded' : '' }}" data-section="approvals">
                    <div class="nav-item-header">
                        <span class="nav-label" style="display:flex;align-items:center;gap:8px;">
                            <i data-lucide="clipboard-check" style="width:16px;height:16px;flex-shrink:0;"></i>
                            Approvals
                        </span>
                        <span class="expand-icon"><i data-lucide="chevron-down" style="width:16px;height:16px;"></i></span>
                    </div>
                    <div class="submenu {{ request()->routeIs('dh.approvals.*') ? 'expanded' : 'collapsed' }}">
                        <a href="{{ route('dh.approvals.index') }}"
                           class="nav-item-child {{ request()->routeIs('dh.approvals.index') && !request('status') ? 'active' : '' }}">All Requests</a>
                        <a href="{{ route('dh.approvals.index', ['status' => 'submitted']) }}"
                           class="nav-item-child {{ request('status') === 'submitted' ? 'active' : '' }}">Pending Review</a>
                        <a href="{{ route('dh.annual-plans.index') }}"
                           class="nav-item-child {{ request()->routeIs('dh.annual-plans.*') ? 'active' : '' }}">Annual Faculty Plans</a>
                    </div>
                </div>

                {{-- Doctor Role Section (Dual Role) --}}
                @if(Auth::user()->hasRole('doctor'))
                    <div class="nav-section-label-custom" style="color: #8B5CF6; border-color: #E5E7EB; margin-top: 16px; padding-top: 16px; border-top: 1px solid #E5E7EB;">
                        <i data-lucide="stethoscope" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:4px;"></i>
                        MY COURSES (AS INSTRUCTOR)
                    </div>

                    <a href="{{ route('dh.my-courses.index') }}"
                       class="nav-item-child {{ request()->routeIs('dh.my-courses.*') ? 'active' : '' }}"
                       style="display:flex; align-items:center; gap:8px; padding: 10px 16px; border-left: 3px solid #8B5CF6;">
                        <i data-lucide="book" style="width:16px;height:16px;flex-shrink:0;"></i>
                        <span>My Personal Courses</span>
                    </a>
                    <a href="{{ route('doctor.annual-plans.index') }}"
                       class="nav-item-child {{ request()->routeIs('doctor.annual-plans.*') ? 'active' : '' }}"
                       style="display:flex; align-items:center; gap:8px; padding: 10px 16px; border-left: 3px solid #8B5CF6;">
                        <i data-lucide="file-spreadsheet" style="width:16px;height:16px;flex-shrink:0;"></i>
                        <span>My Personal Annual Plan</span>
                    </a>
                    <a href="{{ route('dh.my-annual-report.index') }}"
                       class="nav-item-child {{ request()->routeIs('dh.my-annual-report.*') ? 'active' : '' }}"
                       style="display:flex; align-items:center; gap:8px; padding: 10px 16px; border-left: 3px solid #8B5CF6;">
                        <i data-lucide="file-text" style="width:16px;height:16px;flex-shrink:0;"></i>
                        <span>Annual Report</span>
                    </a>
                @endif
            </nav>

            <form method="POST" action="{{ route('logout') }}" id="dhLogoutForm" style="display: none;">
                @csrf
            </form>
            <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('dhLogoutForm').submit();">
                <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                <span>Logout</span>
            </a>
        </aside>

        <main class="main-content">
            <div id="pageContent">
                @yield('dh_content')
            </div>
        </main>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Delta University &mdash; Department Head Panel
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
