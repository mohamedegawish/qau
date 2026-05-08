@extends('layouts.department-head')

@section('page_title', 'Course Specification: ' . $course->getTranslation('name','en'))

@push('head')
@include('doctor.specifications._styles')
@endpush

@section('dh_content')
<div class="f13-wrapper" x-data="courseSpecWizard()">
    <header class="f13-header">
        <div class="f13-header-main">
            <h1 class="f13-header-title">Course Specification <span style="font-weight:500;color:var(--cx-text-secondary);font-size:0.92em;">(Form 12)</span></h1>
            <div class="f13-header-meta">
                <span><i data-lucide="book-open" class="f13-icon"></i> {{ $course->code }} — {{ $course->getTranslation('name','en') }}</span>
                <span><i data-lucide="building" class="f13-icon"></i> {{ $course->department->getTranslation('name','en') }}</span>
            </div>
        </div>
        
        <div class="f13-header-actions">
            <div class="f13-status {{ $spec->status }}">
                {{ $spec->status_label ?? ucfirst(str_replace('_', ' ', $spec->status)) }}
            </div>
            @if(in_array($spec->status, ['draft', 'rejected']))
                <button type="button" @click="$refs.mainForm.submit()" class="f13-btn-secondary">
                    <i data-lucide="save" class="f13-icon"></i> Save draft
                </button>
                <form action="{{ route('dh.my-courses.specification.submit', $course) }}" method="POST">
                    @csrf
                    <button type="submit" class="f13-btn-success" onclick="return confirm('Submit this specification for review? You cannot edit it while it is under review.')">
                        <i data-lucide="send" class="f13-icon"></i> Submit for review
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.reports.pdf.course-spec', $spec) }}" target="_blank" class="f13-btn-primary">
                <i data-lucide="printer" class="f13-icon"></i> Export PDF
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="f13-alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="f13-alert error">{{ session('error') }}</div>
    @endif
    @if($spec->rejection_reason)
        <div class="f13-alert error">
            <strong>Rejection reason:</strong><br>
            {{ $spec->rejection_reason }}
        </div>
    @endif

    <nav class="f13-tabs" aria-label="Specification sections">
        <template x-for="(tab, index) in tabs" :key="index">
            <button type="button" class="f13-tab-btn" 
                    :class="{'active': currentTab === index}"
                    @click="currentTab = index"
                    :aria-current="currentTab === index ? 'true' : 'false'">
                <span x-text="tab.title"></span>
            </button>
        </template>
    </nav>

    <form x-ref="mainForm" action="{{ route('dh.my-courses.specification.update', $course) }}" method="POST" class="f13-form">
        @csrf
        <div class="f13-tab-content">
            @include('doctor.specifications._tabs')
        </div>
    </form>

    <div x-show="importModalOpen" x-cloak class="f13-modal-overlay" @keydown.escape.window="importModalOpen = false">
        <div class="f13-modal" role="dialog" aria-modal="true" @click.outside="importModalOpen = false">
            <div class="f13-modal-head" x-text="importModalTitle"></div>
            <div class="f13-modal-body">
                <template x-for="item in importModalItems" :key="item.id">
                    <label class="f13-modal-item">
                        <input type="checkbox" :value="item.id" x-model="importModalSelected">
                        <div>
                            <div class="f13-modal-item-text" x-text="item.text"></div>
                            <div class="f13-modal-item-source" x-text="item.source"></div>
                        </div>
                    </label>
                </template>
            </div>
            <div class="f13-modal-foot">
                <button type="button" class="f13-btn-secondary" @click="importModalOpen = false">Cancel</button>
                <button type="button" class="f13-btn-primary" @click="confirmImport()">Add selected</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@include('doctor.specifications._wizard-script')
@endpush
@endsection
