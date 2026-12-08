@component('cheques._layout', ['title' => 'Edit Cheque Entry – Data From Excel (Two Sheets)'])
    @if(!$batch)
        <div class="chq-card p-10 text-center space-y-3">
            <h2 class="text-lg font-extrabold text-slate-900">No Saved Cheque Batches Yet</h2>
            <p class="text-sm text-slate-500">Create your first cheque batch using two-sheet Excel import or manual grid entry.</p>
            <a href="{{ route('cheques.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold">+ New Cheque Entry</a>
        </div>
    @else
        @include('cheques._sheet_editor_body', [
            'isEdit' => true,
            'batch' => $batch,
            'sheet1Items' => $sheet1Items,
            'sheet2Items' => $sheet2Items,
        ])
        @include('cheques._sheet_editor_scripts')
    @endif
@endcomponent
