@component('cheques._layout', ['title' => 'Cheque Entry – Data From Excel (New Entry)'])
    @include('cheques._sheet_editor_body', [
        'isEdit' => false,
        'batch' => null,
        'sheet1Items' => [],
        'sheet2Items' => [],
    ])
    @include('cheques._sheet_editor_scripts')
@endcomponent
