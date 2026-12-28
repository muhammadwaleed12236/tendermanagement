@component('cheques._layout', [
    'title' => 'Edit Cheque Entry – Data From Excel (Two Sheets)',
    'subtitle' => 'Two-Sheet Excel Registry — Department Copy (Sheet-1) & Office Record (Sheet-2)',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Report',
])
    @slot('headerRight')
        <a href="{{ route('cheques.create') }}" class="chq-btn chq-btn-green" style="padding:6px 12px;font-size:12px;">+ New Entry</a>
        <a href="{{ route('cheques.template') }}" class="chq-btn chq-btn-light" style="padding:6px 12px;font-size:12px;">
            <i class="fa-solid fa-download text-emerald-700"></i>
            <span>Excel Template</span>
        </a>
    @endslot
    @if(!$batch)
        <div class="chq-section-card" style="padding:40px 24px;text-align:center;">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 6px;">No Saved Cheque Batches Yet</h2>
            <p style="font-size:13px;color:#64748b;margin:0 0 16px;">Create your first cheque batch using two-sheet Excel import or manual grid entry.</p>
            <a href="{{ route('cheques.create') }}" class="chq-btn chq-btn-green">+ New Cheque Entry</a>
        </div>
    @else
        @include('cheques._sheet_editor_body', [
            'isEdit' => true,
            'batch' => $batch,
            'sheet1Items' => $sheet1Items,
            'sheet2Items' => $sheet2Items,
            'agprDeptGroups' => $agprDeptGroups ?? [],
            'initialDeptId' => $batch->department_id,
            'initialCostCenter' => $batch->cost_center ?? '',
            'initialDeptName' => $batch->department_name ?? '',
            'initialReconcile' => $initialReconcile ?? [],
        ])
        @include('cheques._sheet_editor_scripts')
    @endif
@endcomponent
