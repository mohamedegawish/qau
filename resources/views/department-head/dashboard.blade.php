@extends('layouts.department-head')

@section('dh_content')

<div style="margin-bottom: 8px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Welcome, {{ Auth::user()->name }}</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">
        @if($department)
            Department: <strong>{{ $department->getTranslation('name', 'en') ?: $department->getTranslation('name', 'ar') }}</strong>
            @if($isDualRole)
                <span style="background: linear-gradient(135deg, #6366F1, #8B5CF6); color: white; padding: 2px 10px; border-radius: 9999px; font-size: 11px; margin-left: 8px;">Dual Role: Head + Instructor</span>
            @endif
        @else
            You have not been assigned as department head yet.
        @endif
    </p>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin: 16px 0; border-left: 4px solid #10B981;">{{ session('success') }}</div>
@endif

{{-- Stat Cards --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin: 20px 0;">
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #EEF2FF; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="graduation-cap" style="width:22px;height:22px;color:#4F46E5;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $programs->count() }}</div>
            <div style="font-size: 13px; color: #6B7280;">My Programs</div>
        </div>
    </div>
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #F3E8FF; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="book-open" style="width:22px;height:22px;color:#7C3AED;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $courses->count() }}</div>
            <div style="font-size: 13px; color: #6B7280;">Department Courses</div>
        </div>
    </div>
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #FEF3C7; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="clock" style="width:22px;height:22px;color:#D97706;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: {{ $pendingReviews > 0 ? '#92400E' : '#111827' }};">{{ $pendingReviews }}</div>
            <div style="font-size: 13px; color: #6B7280;">Pending Review</div>
        </div>
    </div>
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #D1FAE5; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="users" style="width:22px;height:22px;color:#059669;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $doctors }}</div>
            <div style="font-size: 13px; color: #6B7280;">Instructors</div>
        </div>
    </div>
    @if($isDualRole)
    <div style="background: linear-gradient(135deg, #EEF2FF, #F3E8FF); border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px; border: 1px solid #C7D2FE;">
        <div style="width: 48px; height: 48px; background: #8B5CF6; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="book" style="width:22px;height:22px;color:white;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #5B21B6;">{{ $courseStats['total_assigned'] }}</div>
            <div style="font-size: 13px; color: #7C3AED;">My Courses (as Instructor)</div>
        </div>
    </div>
    @endif
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

    {{-- My Programs --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-weight: 600; color: #111827; font-size: 15px; display:flex;align-items:center;gap:6px;">
                <i data-lucide="graduation-cap" style="width:16px;height:16px;"></i> My Programs
            </span>
            <a href="{{ route('dh.programs.index') }}" style="font-size: 12px; color: #4F46E5; text-decoration: none;">View All</a>
        </div>
        <div>
            @forelse($programs as $prog)
                <div style="padding: 12px 20px; border-bottom: 1px solid #F9FAFB; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 14px; font-weight: 600; color: #111827;">{{ $prog->getTranslation('name', 'en') ?: $prog->getTranslation('name', 'ar') }}</div>
                        <div style="font-size: 12px; color: #9CA3AF; margin-top: 2px;">{{ $prog->degree }}</div>
                    </div>
                    @php $specStatus = $prog->programSpecification?->status ?? 'none'; @endphp
                    @if($specStatus === 'approved')
                        <span style="background: #D1FAE5; color: #065F46; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Approved</span>
                    @elseif($specStatus === 'under_review')
                        <span style="background: #FEF3C7; color: #92400E; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Under Review</span>
                    @elseif($specStatus === 'draft')
                        <span style="background: #F3F4F6; color: #6B7280; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Draft</span>
                    @else
                        <span style="background: #FEE2E2; color: #991B1B; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">No Spec</span>
                    @endif
                </div>
            @empty
                <div style="padding: 32px; text-align: center; color: #9CA3AF; font-size: 14px;">No programs assigned to you yet.</div>
            @endforelse
        </div>
    </div>

    {{-- Pending Approvals --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-weight: 600; color: #111827; font-size: 15px; display:flex;align-items:center;gap:6px;">
                <i data-lucide="clock" style="width:16px;height:16px;"></i> Pending Your Review
                @if($pendingReviews > 0)
                    <span style="background: #EF4444; color: white; padding: 2px 7px; border-radius: 9999px; font-size: 11px;">{{ $pendingReviews }}</span>
                @endif
            </span>
            <a href="{{ route('dh.approvals.index', ['status' => 'submitted']) }}" style="font-size: 12px; color: #4F46E5; text-decoration: none;">View All</a>
        </div>
        <div>
            @php $pendingCourses = $courses->filter(fn($c) => $c->content?->status === 'submitted')->take(5); @endphp
            @forelse($pendingCourses as $course)
                <div style="padding: 12px 20px; border-bottom: 1px solid #F9FAFB; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 14px; font-weight: 600; color: #111827;">{{ $course->getTranslation('name', 'en') ?: $course->getTranslation('name', 'ar') }}</div>
                        <div style="font-size: 12px; color: #9CA3AF; margin-top: 2px;">{{ $course->code }} &bull; {{ $course->course_type_label }}</div>
                    </div>
                    <a href="{{ route('dh.approvals.show', $course) }}"
                       style="background: #4F46E5; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">Review</a>
                </div>
            @empty
                <div style="padding: 32px; text-align: center; color: #9CA3AF; font-size: 14px;">No items pending review.</div>
            @endforelse
        </div>
    </div>

</div>

@if($isDualRole && $myCourses->isNotEmpty())
<div style="background: linear-gradient(135deg, #FAFAFE, #F5F3FF); border: 1px solid #E0D9F6; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; margin-top: 20px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #E9E5F5; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #6366F1, #8B5CF6);">
        <span style="font-weight: 600; color: white; font-size: 15px; display:flex;align-items:center;gap:6px;">
            <i data-lucide="book" style="width:16px;height:16px;"></i> My Personal Courses (as Instructor)
        </span>
        <a href="{{ route('dh.my-courses.index') }}" style="font-size: 12px; color: #E0E7FF; text-decoration: none; background: rgba(255,255,255,0.15); padding: 4px 12px; border-radius: 6px;">View All</a>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px; padding: 16px;">
        @foreach($myCourses->take(4) as $mc)
            @php $mcSpec = $mc->courseSpecification; @endphp
            <div style="background: white; border-radius: 10px; padding: 16px; border: 1px solid #E9E5F5;">
                <div style="font-size: 14px; font-weight: 600; color: #111827; margin-bottom: 4px;">{{ $mc->getTranslation('name', 'en') ?: $mc->getTranslation('name', 'ar') }}</div>
                <div style="font-size: 12px; color: #9CA3AF; margin-bottom: 10px;">{{ $mc->code }} &bull; {{ $mc->credits }} credits</div>
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                    @if($mcSpec && $mcSpec->status === 'approved')
                        <span style="background: #D1FAE5; color: #065F46; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Approved</span>
                    @elseif($mcSpec && $mcSpec->status === 'under_review')
                        <span style="background: #FEF3C7; color: #92400E; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Under Review</span>
                    @endif
                    <div style="display: flex; gap: 8px; align-items: center; margin-left: auto;">
                        <a href="{{ route('dh.my-courses.specification', $mc) }}" style="font-size: 11px; color: #6366F1; text-decoration: none; background: #EEF2FF; padding: 4px 8px; border-radius: 4px;">Specification</a>
                        <a href="{{ route('dh.my-courses.report', $mc) }}" style="font-size: 11px; color: #10B981; text-decoration: none; background: #ECFDF5; padding: 4px 8px; border-radius: 4px;">Report</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Quick Actions --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-top: 20px;">
    <div style="font-weight: 600; color: #111827; margin-bottom: 16px; font-size: 15px; display:flex;align-items:center;gap:6px;">
        <i data-lucide="zap" style="width:16px;height:16px;"></i> Quick Actions
    </div>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="{{ route('dh.courses.create') }}"
           style="background: #4F46E5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display:flex;align-items:center;gap:6px;">
            <i data-lucide="plus" style="width:14px;height:14px;"></i> Add Course
        </a>
        <a href="{{ route('dh.approvals.index', ['status' => 'submitted']) }}"
           style="background: #F59E0B; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">Review Submitted Content</a>
        @if($programs->isNotEmpty())
            <a href="{{ route('dh.specifications.show', $programs->first()) }}"
               style="background: #10B981; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">Program Specification</a>
        @endif
        <a href="{{ route('dh.doctors.index') }}"
           style="background: #F3F4F6; color: #374151; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">View Instructors</a>
        @if($isDualRole)
            <a href="{{ route('dh.my-courses.index') }}"
               style="background: linear-gradient(135deg, #6366F1, #8B5CF6); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display:flex;align-items:center;gap:6px;">
                <i data-lucide="book" style="width:14px;height:14px;"></i> My Personal Courses
            </a>
        @endif
    </div>
</div>

@endsection
