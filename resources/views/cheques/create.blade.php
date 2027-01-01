@component('cheques._layout', [
    'title' => 'Cheque Entry – Data From Excel (New Entry)',
    'subtitle' => 'Two-Sheet Excel Registry — Department Copy (Sheet-1) & Office Record (Sheet-2)',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Report',
])

    @include('cheques._sheet_editor_body', [
        'isEdit' => false,
        'batch' => null,
        'sheet1Items' => $sheet1Items ?? [],
        'sheet2Items' => $sheet2Items ?? [],
        'agprDeptGroups' => $agprDeptGroups ?? [],
        'initialDeptId' => $initialDeptId ?? null,
        'initialCostCenter' => $initialCostCenter ?? '',
        'initialDeptName' => $initialDeptName ?? '',
        'initialReconcile' => $initialReconcile ?? [],
    ])
    @include('cheques._sheet_editor_scripts')
    @include('cheques._agpr_import_modal')
@endcomponent
