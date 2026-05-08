@extends('layouts.department-head')

@section('dh_content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
            <span style="background: #EEF2FF; color: #4338CA; padding: 4px 12px; border-radius: 6px; font-size: 14px; font-weight: 700; font-family: monospace;">{{ $course->code }}</span>
            <h2 style="margin: 0; font-size: 20px; color: #111827;">{{ $course->getTranslation('name', 'en') }}</h2>
        </div>
        <p style="margin: 0; color: #6B7280; font-size: 13px;">Reviewing course content submitted by faculty</p>
    </div>
    <a href="{{ route('dh.approvals.index') }}" style="background: #F3F4F6; color: #374151; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;"><i data-lucide="arrow-left" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Back</a>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">{{ session('success') }}</div>
@endif

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">

    {{-- Content Details --}}
    <div>
        {{-- Objectives --}}
        @if($spec->course_objectives)
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; overflow: hidden;">
            <div style="padding: 14px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 14px;"><i data-lucide="target" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Course Objectives</div>
            <div style="padding: 16px 20px; font-size: 14px; color: #374151; line-height: 1.7; white-space: pre-line;">{{ $spec->course_objectives }}</div>
        </div>
        @endif

        {{-- ILOs --}}
        @php
            $ilos_cats = [
                ['name' => 'ilos_knowledge', 'title' => 'Knowledge and Understanding'],
                ['name' => 'ilos_intellectual', 'title' => 'Intellectual Skills'],
                ['name' => 'ilos_professional', 'title' => 'Professional Skills'],
                ['name' => 'ilos_general', 'title' => 'General Skills'],
            ];
        @endphp

        @foreach($ilos_cats as $cat)
            @if($spec->{$cat['name']} && count($spec->{$cat['name']}) > 0)
            <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; overflow: hidden;">
                <div style="padding: 14px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 14px;"><i data-lucide="bar-chart-2" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Learning Outcomes: {{ $cat['title'] }}</div>
                <div style="padding: 16px 20px;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                        @foreach($spec->{$cat['name']} as $ilo)
                        <tr style="border-bottom: 1px solid #F3F4F6;">
                            <td style="padding: 8px; width: 80px; font-weight: 700; color: #4338CA;">{{ $ilo['code'] ?? '' }}</td>
                            <td style="padding: 8px; color: #374151;">{{ $ilo['desc'] ?? '' }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            @endif
        @endforeach

        {{-- Course Content --}}
        @if($spec->course_content && count($spec->course_content) > 0)
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; overflow: hidden;">
            <div style="padding: 14px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 14px;">📅 Scientific Content (Weekly Plan)</div>
            <div style="padding: 16px 20px; overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                    <thead>
                        <tr style="background: #F9FAFB; text-align: left;">
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB;">Week</th>
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB;">Topic</th>
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB; text-align:center;">Theory</th>
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB; text-align:center;">Practical</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($spec->course_content as $item)
                        <tr style="border-bottom: 1px solid #F3F4F6;">
                            <td style="padding: 10px 12px; color: #6B7280; white-space: nowrap;">{{ $item['week'] ?? $loop->iteration }}</td>
                            <td style="padding: 10px 12px; color: #374151;">{{ $item['topic'] ?? '' }}</td>
                            <td style="padding: 10px 12px; color: #374151; text-align:center;">{{ $item['lec_hours'] ?? '0' }}</td>
                            <td style="padding: 10px 12px; color: #374151; text-align:center;">{{ $item['prac_hours'] ?? '0' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Assessment Methods --}}
        @if($spec->assessment_methods && count($spec->assessment_methods) > 0)
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; overflow: hidden;">
            <div style="padding: 14px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 14px;"><i data-lucide="edit" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Assessment Methods</div>
            <div style="padding: 16px 20px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                    <thead>
                        <tr style="background: #F9FAFB; text-align: left;">
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB;">Method</th>
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB; text-align:center;">Week</th>
                            <th style="padding: 10px 12px; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB; text-align:center;">Weight (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($spec->assessment_methods as $method)
                        <tr style="border-bottom: 1px solid #F3F4F6;">
                            <td style="padding: 10px 12px; color: #374151;">{{ $method['method'] ?? '' }}</td>
                            <td style="padding: 10px 12px; color: #6B7280; text-align:center;">{{ $method['week'] ?? '' }}</td>
                            <td style="padding: 10px 12px; color: #111827; font-weight: 700; text-align:center;">{{ $method['weight'] ?? '' }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- References --}}
        @if($spec->references)
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 16px; overflow: hidden;">
            <div style="padding: 14px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 14px;"><i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> References and Books</div>
            <div style="padding: 16px 20px; font-size: 14px; color: #374151; white-space: pre-line; line-height: 1.7;">{{ $spec->references }}</div>
        </div>
        @endif

        @if(!$spec->course_objectives && count($spec->ilos_knowledge ?? []) == 0)
        <div style="background: #F9FAFB; border-radius: 12px; padding: 40px; text-align: center; color: #9CA3AF;">
            <div style="font-size: 32px; margin-bottom: 12px;">📭</div>
            The faculty has not filled the course specification yet.
        </div>
        @endif
    </div>

    {{-- Action Panel --}}
    <div>
        {{-- Status Info --}}
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 16px;">
            <div style="font-weight: 600; color: #111827; margin-bottom: 14px; font-size: 14px;">Specification Information</div>
            @php $cs = $spec->status; @endphp
            @php $csBadge = ['draft'=>['#F3F4F6','#6B7280'],'under_review'=>['#DBEAFE','#1E40AF'],'approved'=>['#D1FAE5','#065F46'],'rejected'=>['#FEE2E2','#991B1B']][$cs] ?? ['#F3F4F6','#6B7280']; @endphp
            <div style="margin-bottom: 10px;">
                <div style="font-size: 12px; color: #6B7280; margin-bottom: 4px;">Current Status</div>
                <span style="background: {{ $csBadge[0] }}; color: {{ $csBadge[1] }}; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                    {{ ucfirst(str_replace('_', ' ', $cs)) }}
                </span>
            </div>
            @if($spec->submitted_at)
            <div>
                <div style="font-size: 12px; color: #6B7280; margin-bottom: 4px;">Submission Date</div>
                <div style="font-size: 14px; color: #374151;">{{ $spec->submitted_at->format('Y/m/d H:i') }}</div>
            </div>
            @endif
        </div>

        {{-- Previous Comment --}}
        @if($spec->rejection_reason || $spec->admin_comments)
        <div style="background: #FEF3C7; border: 1px solid #FCD34D; border-radius: 12px; padding: 16px; margin-bottom: 16px;">
            <div style="font-size: 13px; font-weight: 600; color: #92400E; margin-bottom: 8px;">💬 Previous Comment</div>
            <div style="font-size: 13px; color: #92400E; line-height: 1.6;">{{ $spec->rejection_reason ?? $spec->admin_comments }}</div>
        </div>
        @endif

        {{-- Review Action --}}
        @if($spec->status === 'under_review')
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px;">
            <div style="font-weight: 600; color: #111827; margin-bottom: 16px; font-size: 14px;"><i data-lucide="search" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Take a Decision</div>

            <form action="{{ route('dh.approvals.review', $course) }}" method="POST" id="reviewForm">
                @csrf

                <div id="commentField" style="display: none; margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Notes / Rejection Reason <span style="color: #EF4444;">*</span>
                    </label>
                    <textarea name="rejection_comment" rows="4" id="commentTextarea"
                               placeholder="Write your notes or rejection reason..."
                               style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; resize: vertical; outline: none; box-sizing: border-box;"></textarea>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <button type="button" onclick="submitReview('approve')"
                            style="background: #10B981; color: white; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%;">
                        ✔ Approve Content
                    </button>
                    <button type="button" onclick="showComment('request_revision')"
                            style="background: #F59E0B; color: white; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%;">
                        ! Request Revision
                    </button>
                    <button type="button" onclick="showComment('reject')"
                            style="background: #EF4444; color: white; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%;">
                        ✖ Reject Content
                    </button>
                </div>

                <input type="hidden" name="action" id="actionInput">

                <div id="confirmBtn" style="display: none; margin-top: 12px;">
                    <button type="submit"
                            style="background: #4F46E5; color: white; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%;">
                        Confirm Action
                    </button>
                </div>
            </form>
        </div>
        @else
        <div style="background: #F9FAFB; border-radius: 12px; padding: 20px; text-align: center; color: #6B7280; font-size: 14px;">
            A decision has already been made for this course.
        </div>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<script>
function showComment(action) {
    document.getElementById('actionInput').value = action;
    document.getElementById('commentField').style.display = 'block';
    document.getElementById('confirmBtn').style.display = 'block';
    document.getElementById('commentTextarea').focus();
}

function submitReview(action) {
    document.getElementById('actionInput').value = action;
    document.getElementById('commentField').style.display = 'none';
    document.getElementById('commentTextarea').removeAttribute('required');
    document.getElementById('reviewForm').submit();
}
</script>
@endpush
