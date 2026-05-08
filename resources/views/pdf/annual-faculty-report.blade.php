<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'DejaVu Sans', Arial, sans-serif;
        font-size: 11px;
        line-height: 1.6;
        color: #1a1a2e;
        direction: rtl;
    }

    /* ─── Page Layout ─── */
    .page { padding: 20px 28px; }

    /* ─── Header ─── */
    .doc-header {
        text-align: center;
        border-bottom: 3px double #1e3a5f;
        padding-bottom: 14px;
        margin-bottom: 18px;
    }
    .doc-header .univ-name {
        font-size: 17px;
        font-weight: bold;
        color: #1e3a5f;
        margin-bottom: 4px;
    }
    .doc-header .faculty-name {
        font-size: 13px;
        color: #374151;
        margin-bottom: 8px;
    }
    .doc-header .report-title {
        font-size: 15px;
        font-weight: bold;
        background: #1e3a5f;
        color: white;
        padding: 8px 30px;
        display: inline-block;
        border-radius: 4px;
        margin-bottom: 6px;
    }
    .doc-header .report-subtitle {
        font-size: 11px;
        color: #6b7280;
    }
    .doc-header .report-meta {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
        font-size: 11px;
        color: #374151;
    }

    /* ─── Basic Info Table ─── */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        border: 1.5px solid #1e3a5f;
    }
    .info-table td {
        padding: 7px 12px;
        border: 1px solid #9ca3af;
        font-size: 11px;
    }
    .info-table .lbl {
        background: #e8edf5;
        font-weight: bold;
        width: 22%;
        color: #1e3a5f;
        white-space: nowrap;
    }

    /* ─── Section Titles ─── */
    .sec-title {
        background: #1e3a5f;
        color: white;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: bold;
        margin: 16px 0 10px;
        border-radius: 3px;
    }
    .sub-title {
        background: #dbe4f0;
        color: #1e3a5f;
        padding: 5px 12px;
        font-size: 11px;
        font-weight: bold;
        margin: 12px 0 8px;
        border-right: 4px solid #1e3a5f;
    }

    /* ─── Data Tables ─── */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .data-table th {
        background: #f3f4f6;
        padding: 7px 10px;
        border: 1px solid #9ca3af;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        color: #374151;
    }
    .data-table td {
        padding: 6px 10px;
        border: 1px solid #d1d5db;
        font-size: 11px;
        text-align: right;
    }
    .data-table td.num {
        text-align: center;
        color: #6b7280;
        width: 40px;
    }
    .data-table tr:nth-child(even) td { background: #fafafa; }
    .empty-row td {
        text-align: center;
        color: #9ca3af;
        font-style: italic;
        padding: 12px;
    }

    /* ─── Yes/No Grid ─── */
    .yn-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .yn-table td {
        padding: 7px 12px;
        border: 1px solid #d1d5db;
        font-size: 11px;
    }
    .yn-table .q-col { width: 78%; }
    .yn-table .a-col { width: 22%; text-align: center; font-weight: bold; }
    .yn-table tr:nth-child(even) td { background: #fafafa; }
    .yn-yes { color: #15803d; }
    .yn-no  { color: #b91c1c; }

    /* ─── Counters ─── */
    .count-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .count-table td {
        padding: 7px 12px;
        border: 1px solid #d1d5db;
        font-size: 11px;
    }
    .count-table .c-lbl { width: 78%; }
    .count-table .c-val { width: 22%; text-align: center; font-weight: bold; font-size: 14px; color: #1e3a5f; }
    .count-table tr:nth-child(even) td { background: #fafafa; }

    /* ─── Free Text ─── */
    .free-text-box {
        border: 1px solid #d1d5db;
        padding: 12px;
        font-size: 11px;
        line-height: 1.8;
        min-height: 60px;
        background: #fafafa;
        border-radius: 4px;
    }

    /* ─── Signature ─── */
    .sig-row {
        display: flex;
        justify-content: flex-end;
        margin-top: 36px;
        padding-top: 16px;
        border-top: 1px dashed #9ca3af;
    }
    .sig-box {
        text-align: center;
        width: 280px;
    }
    .sig-line {
        border-bottom: 1.5px solid #1a1a2e;
        margin: 28px auto 6px;
        width: 200px;
    }
    .sig-label { font-size: 11px; font-weight: bold; color: #374151; }
    .sig-name  { font-size: 12px; font-weight: bold; color: #1e3a5f; margin-top: 4px; }
    .sig-date  { font-size: 10px; color: #6b7280; margin-top: 2px; }

    /* ─── Footer ─── */
    .doc-footer {
        text-align: center;
        color: #9ca3af;
        font-size: 9px;
        border-top: 1px solid #e5e7eb;
        padding-top: 8px;
        margin-top: 20px;
    }

    .page-break { page-break-after: always; }
</style>
</head>
<body>
<div class="page">

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- HEADER --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="doc-header">
        <div class="univ-name">{{ $university ? $university->getTranslation('name', 'ar') : 'جامعة دلتا' }}</div>
        <div class="faculty-name">{{ $faculty ? $faculty->getTranslation('name', 'ar') : '' }}</div>
        <div class="report-title">التقرير السنوي لعضو هيئة التدريس</div>
        <div class="report-subtitle">Annual Report for Faculty Member</div>
        <div class="report-meta">
            <span>العام الأكاديمي: <strong>{{ $report->academic_year }}</strong></span>
            @if($report->report_number)
            <span>تقرير رقم: <strong>{{ $report->report_number }}</strong></span>
            @endif
            <span>تاريخ الطباعة: {{ now()->format('Y/m/d') }}</span>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- BASIC INFO --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <table class="info-table">
        <tr>
            <td class="lbl">الجامعة</td>
            <td>{{ $university ? $university->getTranslation('name', 'ar') : 'جامعة دلتا' }}</td>
            <td class="lbl">الكلية</td>
            <td>{{ $faculty ? $faculty->getTranslation('name', 'ar') : '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">الإسم</td>
            <td>{{ $user->name }}</td>
            <td class="lbl">القسم العلمي</td>
            <td>{{ $department ? $department->getTranslation('name', 'ar') : '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">التخصص</td>
            <td>{{ $user->specialization ?? '—' }}</td>
            <td class="lbl">العام الأكاديمي</td>
            <td>{{ $report->academic_year }}</td>
        </tr>
    </table>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- SECTION 1: التدريس --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="sec-title">أولاً: المشاركة في التدريس</div>
    <div class="sub-title">أسماء المقررات التي قام بتدريسها (مرحلة البكالوريوس)</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">م</th>
                <th>اسم المقرر</th>
                <th style="width:140px;">الرقم الكودي</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report->undergraduate_courses ?? [] as $i => $c)
            <tr>
                <td class="num">{{ $i + 1 }}</td>
                <td>{{ $c['name'] ?? '' }}</td>
                <td style="text-align:center;">{{ $c['code'] ?? '' }}</td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="3">لا توجد مقررات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="yn-table">
        <tr>
            <td class="q-col">هل قمت بتوصيف هذه المقررات؟</td>
            <td class="a-col {{ $report->described_courses ? 'yn-yes' : 'yn-no' }}">
                {{ $report->described_courses ? 'نعم' : 'لا' }}
            </td>
        </tr>
        <tr>
            <td class="q-col">هل تقدمت بتقرير لهذه المقررات؟</td>
            <td class="a-col {{ $report->submitted_course_reports ? 'yn-yes' : 'yn-no' }}">
                {{ $report->submitted_course_reports ? 'نعم' : 'لا' }}
            </td>
        </tr>
        <tr>
            <td class="q-col">هل قمت بتحويل أحد المقررات إلى مقرر إلكتروني؟</td>
            <td class="a-col {{ $report->converted_to_elearning ? 'yn-yes' : 'yn-no' }}">
                {{ $report->converted_to_elearning ? 'نعم' : 'لا' }}
            </td>
        </tr>
        <tr>
            <td class="q-col">هل قدمت خطتك السنوية لهذا العام؟</td>
            <td class="a-col {{ $report->submitted_annual_plan ? 'yn-yes' : 'yn-no' }}">
                {{ $report->submitted_annual_plan ? 'نعم' : 'لا' }}
            </td>
        </tr>
        <tr>
            <td class="q-col">هل يوجد لديك استمارة سيرة ذاتية (CV) على الويب؟</td>
            <td class="a-col {{ $report->has_cv_online ? 'yn-yes' : 'yn-no' }}">
                {{ $report->has_cv_online ? 'نعم' : 'لا' }}
            </td>
        </tr>
    </table>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- SECTION 2: الدراسات العليا --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="sec-title">ثانياً: الدراسات العليا</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">م</th>
                <th>اسم المقرر</th>
                <th style="width:140px;">الرقم الكودي</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report->postgraduate_courses ?? [] as $i => $c)
            <tr>
                <td class="num">{{ $i + 1 }}</td>
                <td>{{ $c['name'] ?? '' }}</td>
                <td style="text-align:center;">{{ $c['code'] ?? '' }}</td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="3">لا توجد مقررات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- SECTION 3: الإنتاج العلمي --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="sec-title">ثالثاً: الإنتاج العلمي والإسهامات الفكرية</div>

    <table class="count-table">
        <tr>
            <td class="c-lbl">عدد الأبحاث العلمية المنشورة أو المقبولة</td>
            <td class="c-val">{{ $report->published_research_count }}</td>
        </tr>
        <tr>
            <td class="c-lbl">عدد الكتب التي تم تأليفها</td>
            <td class="c-val">{{ $report->authored_books_count }}</td>
        </tr>
        <tr>
            <td class="c-lbl">عدد الكتب التي تم ترجمتها</td>
            <td class="c-val">{{ $report->translated_books_count }}</td>
        </tr>
        <tr>
            <td class="c-lbl">عدد الرسائل العلمية التي شارك في الإشراف عليها</td>
            <td class="c-val">{{ $report->supervised_theses_count }}</td>
        </tr>
        <tr>
            <td class="c-lbl">عدد المشاريع البحثية</td>
            <td class="c-val">{{ $report->research_projects_count }}</td>
        </tr>
        <tr>
            <td class="c-lbl">عدد الندوات وورش العمل</td>
            <td class="c-val">{{ $report->seminars_count }}</td>
        </tr>
        <tr>
            <td class="c-lbl">عدد المؤتمرات</td>
            <td class="c-val">{{ $report->conferences_count }}</td>
        </tr>
    </table>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- SECTION 4: تطوير الجامعة وخدمة المجتمع --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="sec-title">رابعاً: تطوير الجامعة وخدمة المجتمع</div>

    <div class="sub-title">أ- تطوير الجامعة</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">م</th>
                <th>اللجنة أو المشروع</th>
                <th style="width:180px;">الجهة</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report->university_committees ?? [] as $i => $c)
            <tr>
                <td class="num">{{ $i + 1 }}</td>
                <td>{{ $c['name'] ?? '' }}</td>
                <td>{{ $c['entity'] ?? '' }}</td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="3">لا توجد بيانات</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="sub-title">ب- خدمة المجتمع</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40px;">م</th>
                <th>النشاط</th>
                <th style="width:180px;">نوع النشاط</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report->community_activities ?? [] as $i => $a)
            <tr>
                <td class="num">{{ $i + 1 }}</td>
                <td>{{ $a['activity'] ?? '' }}</td>
                <td>{{ $a['type'] ?? '' }}</td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="3">لا توجد بيانات</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- SECTION 5: تنمية الأداء --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="sec-title">خامساً: تنمية الأداء</div>
    <div class="free-text-box">
        {!! nl2br(e($report->performance_development ?? '—')) !!}
    </div>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- SIGNATURE --}}
    {{-- ═══════════════════════════════════════════════ --}}
    <div class="sig-row">
        <div class="sig-box">
            <div class="sig-label">توقيع عضو هيئة التدريس</div>
            <div class="sig-line"></div>
            <div class="sig-name">{{ $report->signatory_name ?? $user->name }}</div>
            <div class="sig-date">
                {{ $report->signatory_date ? $report->signatory_date->format('Y/m/d') : '' }}
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="doc-footer">
        {{ $university ? $university->getTranslation('name', 'ar') : 'جامعة دلتا' }} — التقرير السنوي لعضو هيئة التدريس — العام الأكاديمي {{ $report->academic_year }}
    </div>

</div>
</body>
</html>
