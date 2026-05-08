@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.approvals.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Approvals
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">Review Program Specification</h2>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981; display: flex; align-items: center; gap: 8px;">
        <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background: #FEE2E2; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #EF4444;">
        {{ session('error') }}
    </div>
@endif

<div style="display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start;">

    {{-- Specification Details --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 28px;">

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #F3F4F6; flex-wrap: wrap; gap: 12px;">
            <div>
                <h3 style="margin: 0 0 6px; font-size: 18px; color: #111827;">
                    {{ $specification->academicProgram->getTranslation('name', 'en') ?: $specification->academicProgram->getTranslation('name', 'ar') }}
                </h3>
                <div style="font-size: 13px; color: #6B7280; display: flex; align-items: center; gap: 6px;">
                    {{ $specification->academicProgram->department->getTranslation('name', 'en') ?: $specification->academicProgram->department->getTranslation('name', 'ar') }}
                    <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
                    {{ $specification->academicProgram->department->faculty->getTranslation('name', 'en') ?? '' }}
                </div>
            </div>
            @php
                $statusStyles = [
                    'draft'        => 'background:#F3F4F6;color:#6B7280',
                    'under_review' => 'background:#FEF3C7;color:#92400E',
                    'approved'     => 'background:#D1FAE5;color:#065F46',
                    'rejected'     => 'background:#FEE2E2;color:#991B1B',
                ];
                $style = $statusStyles[$specification->status] ?? 'background:#F3F4F6;color:#6B7280';
            @endphp
            <span style="{{ $style }}; padding: 6px 14px; border-radius: 9999px; font-size: 13px; font-weight: 700;">
                {{ $specification->status_label }}
            </span>
        </div>

        @php
            $sections = [
                ['label' => 'Program Title',      'value' => $specification->getTranslation('program_title', 'en') ?: $specification->getTranslation('program_title', 'ar')],
                ['label' => 'Program Type',       'value' => $specification->getTranslation('program_type', 'en') ?: $specification->getTranslation('program_type', 'ar')],
                ['label' => 'Program Coordinator','value' => $specification->getTranslation('coordinator_name', 'en') ?: $specification->getTranslation('coordinator_name', 'ar')],
                ['label' => 'Approval Date',      'value' => $specification->approval_date?->format('Y/m/d')],
            ];
        @endphp

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            @foreach($sections as $section)
                @if($section['value'])
                <div style="background: #F9FAFB; border-radius: 8px; padding: 14px;">
                    <div style="font-size: 12px; color: #6B7280; font-weight: 600; margin-bottom: 4px;">{{ $section['label'] }}</div>
                    <div style="font-size: 14px; color: #111827;">{{ $section['value'] }}</div>
                </div>
                @endif
            @endforeach
        </div>

        @php
            $textSections = [
                'General Objectives'         => $specification->general_objectives,
                'Academic Standards'         => $specification->academic_standards,
                'Reference Points'           => $specification->reference_points,
                'Admission Requirements'     => $specification->admission_requirements,
                'Completion Rules'           => $specification->completion_rules,
                'Program Structure'          => $specification->program_structure,
                'Course Distribution'        => $specification->courses_distribution,
                'Student Assessment Methods' => $specification->student_assessment_methods,
                'Program Evaluation Summary' => $specification->program_evaluation_summary,
            ];
        @endphp

        @foreach($textSections as $label => $content)
            @if(!empty($content))
            <div style="margin-bottom: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: #374151; margin: 0 0 8px; padding-bottom: 6px; border-bottom: 1px solid #F3F4F6;">
                    {{ $label }}
                </h4>
                <div style="font-size: 14px; color: #374151; line-height: 1.7; margin: 0;">
                    @if(is_array($content))
                        @php
                            $isListOfArrays = isset($content[0]) && is_array($content[0]);
                            $isAssociative = !isset($content[0]) && count($content) > 0;
                        @endphp

                        @if($isListOfArrays)
                            <div style="overflow-x: auto;">
                                <table style="width:100%; border-collapse: collapse; margin-top: 8px; border: 1px solid #F3F4F6;">
                                    <thead>
                                        <tr style="background: #F9FAFB;">
                                            @foreach(array_keys($content[0]) as $key)
                                                <th style="padding: 8px; border: 1px solid #F3F4F6; text-align: left; font-size: 12px; color: #6B7280; white-space: nowrap;">{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($content as $row)
                                            <tr>
                                                @foreach($row as $val)
                                                    <td style="padding: 8px; border: 1px solid #F3F4F6; font-size: 13px; color: #374151;">
                                                        {{ is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : $val }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @elseif($isAssociative)
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; background: #F9FAFB; padding: 12px; border-radius: 8px;">
                                @foreach($content as $key => $val)
                                    <div>
                                        <div style="font-size: 11px; color: #6B7280; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $key)) }}</div>
                                        <div style="font-size: 13px; color: #111827;">{{ is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : $val }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <ul style="margin: 0; padding-left: 20px; color: #374151;">
                                @foreach($content as $item)
                                    <li>{{ is_array($item) ? json_encode($item, JSON_UNESCAPED_UNICODE) : $item }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @else
                        <div style="white-space: pre-line;">{{ $content }}</div>
                    @endif
                </div>
            </div>
            @endif
        @endforeach

        {{-- ILOs Section --}}
        @php
            $iloSections = [
                'A- Knowledge and Understanding' => $specification->ilos_knowledge,
                'B- Intellectual Skills'        => $specification->ilos_intellectual,
                'C- Professional Skills'        => $specification->ilos_professional,
                'D- General Skills'             => $specification->ilos_general,
            ];
            $hasIlos = collect($iloSections)->filter()->isNotEmpty();
        @endphp

        @if($hasIlos)
        <div style="margin-top: 32px; padding-top: 24px; border-top: 2px solid #F3F4F6;">
            <h4 style="font-size: 16px; font-weight: 800; color: #111827; margin: 0 0 16px;">Intended Learning Outcomes (ILOs)</h4>
            
            @foreach($iloSections as $label => $items)
                @if(!empty($items))
                <div style="margin-bottom: 24px;">
                    <h5 style="font-size: 13px; font-weight: 700; color: #4B5563; margin: 0 0 10px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 8px; height: 8px; background: #6366F1; border-radius: 50%;"></span>
                        {{ $label }}
                    </h5>
                    <div style="overflow-x: auto;">
                        <table style="width:100%; border-collapse: collapse; border: 1px solid #F3F4F6;">
                            <thead>
                                <tr style="background: #F9FAFB;">
                                    <th style="padding: 8px; border: 1px solid #F3F4F6; text-align: left; font-size: 12px; color: #6B7280; width: 80px;">Code</th>
                                    <th style="padding: 8px; border: 1px solid #F3F4F6; text-align: left; font-size: 12px; color: #6B7280;">Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td style="padding: 8px; border: 1px solid #F3F4F6; font-size: 13px; font-weight: 600; color: #111827; vertical-align: top;">{{ $item['code'] ?? '' }}</td>
                                    <td style="padding: 8px; border: 1px solid #F3F4F6; font-size: 13px; color: #374151;">{{ $item['description'] ?? '' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @endif

        @if($specification->programCourses->count() > 0)
        <div style="margin-top: 24px;">
            <h4 style="font-size: 14px; font-weight: 700; color: #374151; margin: 0 0 12px; padding-bottom: 6px; border-bottom: 1px solid #F3F4F6;">
                Courses ({{ $specification->programCourses->count() }})
            </h4>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px; min-width: 400px;">
                    <thead>
                        <tr style="background: #F9FAFB; text-align: left;">
                            <th style="padding: 10px 12px; color: #6B7280; font-weight: 600;">Course</th>
                            <th style="padding: 10px 12px; color: #6B7280; font-weight: 600;">Hours</th>
                            <th style="padding: 10px 12px; color: #6B7280; font-weight: 600;">Credits</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($specification->programCourses as $pc)
                        <tr style="border-bottom: 1px solid #F3F4F6;">
                            <td style="padding: 10px 12px; color: #111827;">{{ $pc->course?->getTranslation('name', 'en') ?: $pc->course?->getTranslation('name', 'ar') ?? '-' }}</td>
                            <td style="padding: 10px 12px; color: #374151;">{{ $pc->hours ?? '-' }}</td>
                            <td style="padding: 10px 12px; color: #374151;">{{ $pc->credits ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        @if($specification->rejection_reason)
        <div style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px; padding: 16px; margin-top: 24px;">
            <div style="font-size: 13px; font-weight: 700; color: #991B1B; margin-bottom: 8px;">Rejection Reason</div>
            <p style="font-size: 14px; color: #7F1D1D; margin: 0; line-height: 1.6;">{{ $specification->rejection_reason }}</p>
        </div>
        @endif
    </div>

    {{-- Action Panel --}}
    <div style="display: flex; flex-direction: column; gap: 16px;">

        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px;">
            <h4 style="margin: 0 0 16px; font-size: 14px; font-weight: 700; color: #374151;">Review Information</h4>
            <div style="font-size: 13px; color: #6B7280; margin-bottom: 4px;">Responsible Department Head</div>
            <div style="font-size: 14px; color: #111827; font-weight: 600; margin-bottom: 16px;">
                {{ $specification->academicProgram->department->head->name ?? 'Not assigned' }}
            </div>
            <div style="font-size: 13px; color: #6B7280; margin-bottom: 4px;">Submitted for Review</div>
            <div style="font-size: 14px; color: #111827;">
                {{ $specification->submitted_at ? $specification->submitted_at->format('Y/m/d - H:i') : 'Not yet submitted' }}
            </div>
        </div>

        @if($specification->admin_comments)
        <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 10px; padding: 16px;">
            <div style="font-size: 13px; font-weight: 700; color: #1D4ED8; margin-bottom: 8px;">Current Admin Comment</div>
            <p style="font-size: 13px; color: #1E3A5F; margin: 0; line-height: 1.6;">{{ $specification->admin_comments }}</p>
        </div>
        @endif

        @if($specification->status === 'under_review')

        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px;">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 700; color: #065F46; display:flex;align-items:center;gap:6px;">
                <i data-lucide="check-circle" style="width:16px;height:16px;"></i> Approve Specification
            </h4>
            <form action="{{ route('admin.approvals.approve', $specification) }}" method="POST">
                @csrf
                <textarea name="admin_comments" rows="3" placeholder="Approval comment (optional)..."
                          style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; resize: vertical; box-sizing: border-box; margin-bottom: 12px;"></textarea>
                <button type="submit"
                        style="width: 100%; padding: 10px; background: #059669; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer;">
                    Approve Specification
                </button>
            </form>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px;">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 700; color: #991B1B; display:flex;align-items:center;gap:6px;">
                <i data-lucide="x-circle" style="width:16px;height:16px;"></i> Reject Specification
            </h4>
            <form action="{{ route('admin.approvals.reject', $specification) }}" method="POST">
                @csrf
                @error('rejection_reason')
                    <p style="color: #EF4444; font-size: 12px; margin-bottom: 8px;">{{ $message }}</p>
                @enderror
                <textarea name="rejection_reason" rows="3" placeholder="Rejection reason (required)..." required
                          style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('rejection_reason') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 13px; resize: vertical; box-sizing: border-box; margin-bottom: 10px;"></textarea>
                <textarea name="admin_comments" rows="2" placeholder="Additional comment (optional)..."
                          style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; resize: vertical; box-sizing: border-box; margin-bottom: 12px;"></textarea>
                <button type="submit"
                        onclick="return confirm('Are you sure you want to reject this specification?')"
                        style="width: 100%; padding: 10px; background: #DC2626; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer;">
                    Reject Specification
                </button>
            </form>
        </div>

        @else

        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px;">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 700; color: #374151; display:flex;align-items:center;gap:6px;">
                <i data-lucide="message-square" style="width:16px;height:16px;"></i> Add Comment
            </h4>
            <form action="{{ route('admin.approvals.comment', $specification) }}" method="POST">
                @csrf
                <textarea name="admin_comments" rows="4" placeholder="Add your comment or guidance..."
                          style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; resize: vertical; box-sizing: border-box; margin-bottom: 12px;">{{ $specification->admin_comments }}</textarea>
                <button type="submit"
                        style="width: 100%; padding: 10px; background: #4F46E5; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer;">
                    Save Comment
                </button>
            </form>
        </div>
        @endif

    </div>
</div>
@endsection
