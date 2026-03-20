@extends('admin-panel::layouts.admin')

@section('title', 'Rules & Legal')

@section('content')

<div class="tabs" id="tabs">
    <a href="#" class="tab active" data-tab="rules">Rules</a>
    <a href="#" class="tab" data-tab="legal">Legal</a>
    <a href="#" class="tab" data-tab="privacy">Privacy Policy</a>
    <a href="#" class="tab" data-tab="terms">Terms &amp; Conditions</a>
    <a href="#" class="tab" data-tab="contact">Contact</a>
</div>

@foreach ([
    'rules'   => ['label' => 'Rules',              'value' => $rules_content],
    'legal'   => ['label' => 'Legal',              'value' => $legal_content],
    'privacy' => ['label' => 'Privacy Policy',     'value' => $privacy_policy_content],
    'terms'   => ['label' => 'Terms & Conditions', 'value' => $terms_content],
    'contact' => ['label' => 'Contact',            'value' => $contact_content],
] as $key => $section)
    <div class="tab-content {{ $loop->first ? 'active' : '' }}" id="tab-{{ $key }}">
        <form action="{{ route('admin-panel.rules.update') }}" method="POST">
            @csrf
            {{-- Preserve other fields when saving one tab --}}
            <input type="hidden" name="rules_content"          value="{{ $key === 'rules'   ? '' : $rules_content }}">
            <input type="hidden" name="legal_content"          value="{{ $key === 'legal'   ? '' : $legal_content }}">
            <input type="hidden" name="privacy_policy_content" value="{{ $key === 'privacy' ? '' : $privacy_policy_content }}">
            <input type="hidden" name="terms_content"          value="{{ $key === 'terms'   ? '' : $terms_content }}">
            <input type="hidden" name="contact_content"        value="{{ $key === 'contact' ? '' : $contact_content }}">

            <div class="card">
                <div class="card-header">{{ $section['label'] }}</div>
                <div class="card-body">
                    <div class="form-group">
                        <textarea name="{{ $key }}_content" style="min-height:340px;">{{ $section['value'] }}</textarea>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save {{ $section['label'] }}</button>
        </form>
    </div>
@endforeach

@push('scripts')
<script>
document.querySelectorAll('.tab').forEach(function(tab) {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById('tab-' + tab.dataset.tab).classList.add('active');
    });
});
</script>
@endpush

@endsection
