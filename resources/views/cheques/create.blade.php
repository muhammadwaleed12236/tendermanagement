@component('cheques._layout', [
    'title' => 'Cheque Entry – Data From Excel (New Entry)',
    'subtitle' => 'Two-Sheet Excel Registry — Department Copy (Sheet-1) & Office Record (Sheet-2)',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Report',
])
    @slot('headerRight')
        <a href="{{ route('cheques.create') }}" class="chq-btn chq-btn-green" style="padding:6px 12px;font-size:12px;">+ New Entry</a>
    @endslot

    @include('cheques._sheet_editor_body', [
        'isEdit' => false,
        'batch' => null,
        'sheet1Items' => [],
        'sheet2Items' => [],
    ])
    @include('cheques._sheet_editor_scripts')
@endcomponent
