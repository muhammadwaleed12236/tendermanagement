@if(!empty($resolution['is_original_company_template']) || ($docType ?? '') === 'comparative_statement' || empty($resolution['company_key']))
    @include('bills.partials.company_original_templates')
@else
    @include('bills.partials.company_original_templates')
@endif
