@extends('base.layout')

@section('title', 'Admin — Reading Plans')

@section('content')

<div class="row mb-3">
    <div class="col">
        <h3 class="font-weight-bold mb-1" style="color: var(--sword-navy);">Admin</h3>
    </div>
</div>

@include('admin.partials.tabs', ['active' => 'reading-plans'])

@foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
    @if(session($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endforeach

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100" style="border-top: 3px solid var(--sword-gold);">
            <div class="card-body">
                <h5 class="mb-3" style="color: var(--sword-navy);">Create a plan</h5>
                <form method="POST" action="{{ route('admin.reading-plans.store') }}" id="plan-form">
                    @csrf
                    <textarea name="plan_text" id="plan_text" rows="14" class="form-control font-monospace @error('plan_text') is-invalid @enderror"
                        style="font-size: 0.82rem;" placeholder="Name: Gospels in 30 Days&#10;Description: Read all four Gospels in a month.&#10;Day 1: Matthew 1-3; Psalm 1&#10;Day 2: Matthew 4-6">{{ old('plan_text') }}</textarea>
                    @error('plan_text')
                        <div class="invalid-feedback" style="white-space: pre-line;">{{ $message }}</div>
                    @enderror
                    <div class="form-text mb-3">
                        One <code>Day N:</code> line per day; separate readings with <code>;</code>.
                        A book alone means the whole book (<code>Jude</code>); ranges use a dash (<code>Luke 1-3</code>).
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="preview-btn">Preview</button>
                        <button type="submit" class="btn btn-sm text-white" style="background: var(--sword-navy);" id="save-btn">Save plan</button>
                    </div>
                </form>
                <div id="preview-result" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100" style="border-top: 3px solid var(--sword-gold);">
            <div class="card-body">
                <h5 class="mb-3" style="color: var(--sword-navy);">Existing plans</h5>
                @forelse($plans as $plan)
                    <div class="d-flex align-items-start gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="color: var(--sword-navy);">{{ $plan->name }}</div>
                            <div class="text-muted" style="font-size: 0.8rem;">
                                {{ $plan->total_days }} days &middot; {{ $plan->total_chapters }} chapters
                                &middot; {{ $plan->active_users_count }} active reader(s)
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.reading-plans.destroy', $plan) }}"
                            onsubmit="return confirm('Delete this reading plan?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" {{ $plan->active_users_count ? 'disabled' : '' }}>Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted mb-0">No reading plans yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    document.getElementById('preview-btn').addEventListener('click', function () {
        var out = document.getElementById('preview-result');
        out.innerHTML = '<span class="text-muted">Parsing…</span>';
        fetch(@json(route('admin.reading-plans.preview')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token())
            },
            body: JSON.stringify({ plan_text: document.getElementById('plan_text').value })
        }).then(r => r.json()).then(function (d) {
            if (d.days === undefined) {
                out.innerHTML = '<div class="alert alert-danger mb-0">' + (d.message || 'Preview failed.') + '</div>';
                return;
            }
            var esc = s => $('<div>').text(s).html();
            var html = '';
            if (d.errors && d.errors.length) {
                html += '<div class="alert alert-danger"><strong>Fix these first:</strong><ul class="mb-0">' +
                    d.errors.map(e => '<li>' + esc(e) + '</li>').join('') + '</ul></div>';
            }
            html += '<div class="alert alert-light border mb-0"><strong>' + esc(d.name || '(no name)') + '</strong><br>' +
                d.days + ' days &middot; ' + d.chapters + ' chapters<br>' +
                '<span class="text-muted">' + esc((d.books || []).join(', ')) + '</span></div>';
            out.innerHTML = html;
        }).catch(function () {
            out.innerHTML = '<div class="alert alert-danger mb-0">Preview failed.</div>';
        });
    });
</script>
@endpush
