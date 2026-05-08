@php
    use App\Models\CourseSpecification;

    $programsData = isset($departmentPrograms)
        ? $departmentPrograms->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->getTranslation('name', 'en'),
                'objectives' => optional($p->programSpecification)->general_objectives ?? [],
                'ilos_knowledge' => optional($p->programSpecification)->ilos_knowledge ?? [],
                'ilos_intellectual' => optional($p->programSpecification)->ilos_intellectual ?? [],
                'ilos_professional' => optional($p->programSpecification)->ilos_professional ?? [],
                'ilos_general' => optional($p->programSpecification)->ilos_general ?? [],
            ];
        })->values()
        : collect();

    $nIlos = fn ($v) => CourseSpecification::normalizeIloList($v);

    $emptyIloRow = [['code' => '', 'desc' => '']];
    $iloKnowledge = count($spec->ilos_knowledge ?? []) ? $spec->ilos_knowledge : $emptyIloRow;
    $iloIntel = count($spec->ilos_intellectual ?? []) ? $spec->ilos_intellectual : $emptyIloRow;
    $iloProf = count($spec->ilos_professional ?? []) ? $spec->ilos_professional : $emptyIloRow;
    $iloGen = count($spec->ilos_general ?? []) ? $spec->ilos_general : $emptyIloRow;

    $ccDefault = [['topic' => '', 'contact_hours' => '', 'lectures' => '', 'practical' => '']];
    $courseContent = count($spec->course_content ?? []) ? $spec->course_content : $ccDefault;

    $assessmentRows = [];
    foreach ($spec->assessment_methods ?? [] as $r) {
        $assessmentRows[] = [
            'method' => $r['method'] ?? '',
            'ilos' => $nIlos($r['ilos'] ?? []),
        ];
    }
    if ($assessmentRows === []) {
        $assessmentRows = [['method' => '', 'ilos' => []]];
    }

    $schedDefault = [['method' => '', 'week' => '']];
    $assessmentSchedule = count($spec->assessment_schedule ?? []) ? $spec->assessment_schedule : $schedDefault;

    $weightDefault = [['method' => '', 'weight' => '']];
    $assessmentWeight = count($spec->assessment_weighting ?? []) ? $spec->assessment_weighting : $weightDefault;

    $refItems = $spec->reference_items ?? [];
    if (! is_array($refItems) || $refItems === []) {
        $refItems = [['citation' => '', 'ref_type' => 'textbook']];
    }

    $matrixDefault = [[
        'content' => '',
        'week' => '',
        'knowledge' => [],
        'intellectual' => [],
        'professional' => [],
        'general' => [],
    ]];
    $skillsMatrix = [];
    foreach ($spec->skills_matrix ?? [] as $row) {
        if (! is_array($row)) {
            continue;
        }
        $skillsMatrix[] = [
            'content' => $row['content'] ?? '',
            'week' => $row['week'] ?? '',
            'knowledge' => $nIlos($row['knowledge'] ?? []),
            'intellectual' => $nIlos($row['intellectual'] ?? []),
            'professional' => $nIlos($row['professional'] ?? []),
            'general' => $nIlos($row['general'] ?? []),
        ];
    }
    if ($skillsMatrix === []) {
        $skillsMatrix = $matrixDefault;
    }

    $prereqDefault = [['req' => '']];
    $prerequisites = count($spec->prerequisites ?? []) ? $spec->prerequisites : $prereqDefault;

    $tmDefault = [['method' => '']];
    $teachingMethods = count($spec->teaching_methods ?? []) ? $spec->teaching_methods : $tmDefault;
@endphp
<script>
    function courseSpecWizard() {
        return {
            currentTab: 0,
            importModalOpen: false,
            importModalTitle: '',
            importModalItems: [],
            importModalSelected: [],
            importTargetCategory: '',
            programs: @json($programsData),
            ilos_knowledge: @json($iloKnowledge),
            ilos_intellectual: @json($iloIntel),
            ilos_professional: @json($iloProf),
            ilos_general: @json($iloGen),
            course_content: @json($courseContent),
            assessment_methods: @json($assessmentRows),
            assessment_schedule: @json($assessmentSchedule),
            assessment_weighting: @json($assessmentWeight),
            reference_items: @json($refItems),
            prerequisites: @json($prerequisites),
            teaching_methods: @json($teachingMethods),
            skills_matrix: @json($skillsMatrix),
            tabs: [
                { title: '1. Basic Info' },
                { title: '2. Objectives' },
                { title: '3. ILOs' },
                { title: '4. Contents' },
                { title: '5. Teaching' },
                { title: '6. Assessment' },
                { title: '7. References' },
                { title: '8. Matrix' },
            ],

            get allIlos() {
                const blocks = [
                    ...this.ilos_knowledge.map(i => ({ ...i, _cat: 'A' })),
                    ...this.ilos_intellectual.map(i => ({ ...i, _cat: 'B' })),
                    ...this.ilos_professional.map(i => ({ ...i, _cat: 'C' })),
                    ...this.ilos_general.map(i => ({ ...i, _cat: 'D' })),
                ];
                return blocks.filter(i => (i.code || '').trim() !== '');
            },

            openImportModal(category) {
                this.importModalItems = [];
                this.importModalSelected = [];
                this.importTargetCategory = category;
                this.importModalTitle = category === 'objectives'
                    ? 'Import objectives from program specification'
                    : 'Import ILOs from program specification';

                if (!this.programs || this.programs.length === 0) {
                    alert('No program data available for this department.');
                    return;
                }

                this.programs.forEach(prog => {
                    if (category === 'objectives') {
                        const raw = prog.objectives;
                        const objs = Array.isArray(raw) ? raw : (raw ? [raw] : []);
                        objs.forEach((obj, idx) => {
                            this.importModalItems.push({
                                id: prog.id + '-' + idx,
                                text: typeof obj === 'string' ? obj : JSON.stringify(obj),
                                source: prog.name,
                                objData: obj,
                            });
                        });
                    } else if (prog[category] && prog[category].length > 0) {
                        prog[category].forEach((ilo, idx) => {
                            this.importModalItems.push({
                                id: prog.id + '-' + idx,
                                text: (ilo.code ? ilo.code + ' — ' : '') + (ilo.description || ilo.desc || ''),
                                source: prog.name,
                                objData: ilo,
                            });
                        });
                    }
                });

                if (this.importModalItems.length > 0) {
                    this.importModalOpen = true;
                } else {
                    alert('No data available to import for this selection.');
                }
            },

            confirmImport() {
                if (this.importModalSelected.length === 0) {
                    alert('Please select at least one item.');
                    return;
                }

                const selectedItems = this.importModalSelected.map(id => {
                    const found = this.importModalItems.find(i => String(i.id) === String(id));
                    return found ? found.objData : null;
                }).filter(i => i !== null);

                if (this.importTargetCategory === 'objectives') {
                    const text = selectedItems.join('\n');
                    const textarea = document.querySelector('textarea[name="course_objectives"]');
                    if (textarea) {
                        textarea.value = textarea.value ? textarea.value + '\n\n' + text : text;
                    }
                } else {
                    const arr = this[this.importTargetCategory];
                    if (arr.length === 1 && !arr[0].code && !arr[0].desc) {
                        arr.splice(0, 1);
                    }
                    selectedItems.forEach(ilo => {
                        arr.push({
                            code: ilo.code || '',
                            desc: ilo.description || ilo.desc || '',
                        });
                    });
                }

                this.importModalOpen = false;
                setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
            },

            addRow(category) {
                if (['ilos_knowledge', 'ilos_intellectual', 'ilos_professional', 'ilos_general'].includes(category)) {
                    this[category].push({ code: '', desc: '' });
                } else if (category === 'course_content') {
                    this.course_content.push({ topic: '', contact_hours: '', lectures: '', practical: '' });
                } else if (category === 'assessment_methods') {
                    this.assessment_methods.push({ method: '', ilos: [] });
                } else if (category === 'assessment_schedule') {
                    this.assessment_schedule.push({ method: '', week: '' });
                } else if (category === 'assessment_weighting') {
                    this.assessment_weighting.push({ method: '', weight: '' });
                } else if (category === 'reference_items') {
                    this.reference_items.push({ citation: '', ref_type: 'textbook' });
                } else if (category === 'prerequisites') {
                    this.prerequisites.push({ req: '' });
                } else if (category === 'teaching_methods') {
                    this.teaching_methods.push({ method: '' });
                } else if (category === 'skills_matrix') {
                    this.skills_matrix.push({
                        content: '',
                        week: '',
                        knowledge: [],
                        intellectual: [],
                        professional: [],
                        general: [],
                    });
                }
                setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
            },

            toggleIloSelection(arr, code) {
                if (!code) return;
                const i = arr.indexOf(code);
                if (i >= 0) arr.splice(i, 1);
                else arr.push(code);
            },
        };
    }
</script>
