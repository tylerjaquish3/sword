<div class="tab-pane fade pt-3" id="pane-reading-plans" role="tabpanel">

    @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if(session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @if($activeUserPlan && $activePlanProgress)
        @php $ap = $activePlanProgress; @endphp
        <div class="card mb-4" style="border-top: 3px solid var(--sword-gold);">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-2">
                    <div>
                        <p class="mb-0" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--sword-gold); font-weight: 700;">Active plan</p>
                        <h5 class="mb-0" style="color: var(--sword-navy);">{{ $activeUserPlan->plan->name }}</h5>
                    </div>
                    <div class="d-flex gap-2">
                        @if($ap['next'])
                            <a href="{{ route('translations.index', ['book' => $ap['next']->book_id, 'chapter' => $ap['next']->chapter_number]) }}" class="btn btn-sm"
                                style="background: var(--sword-navy); color: var(--sword-gold); font-weight: 600;">Continue Reading</a>
                        @endif
                        <form method="POST" action="{{ route('reading-plans.abandon', $activeUserPlan) }}" id="abandonPlanForm">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">Abandon</button>
                        </form>
                    </div>
                </div>
                <div class="progress mb-2" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $ap['percent'] }}%; background: var(--sword-gold);"></div>
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    {{ $ap['done'] }} of {{ $ap['total'] }} chapters ({{ $ap['percent'] }}%)
                    &middot; Started {{ $activeUserPlan->start_date->format('M j, Y') }}
                    &middot; Projected finish {{ $ap['projected_end']->format('M j, Y') }}
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3">
        @forelse($readingPlans as $plan)
            @php $isActive = $activeUserPlan && $activeUserPlan->reading_plan_id === $plan->id; @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card h-100" style="border-top: 3px solid {{ $isActive ? 'var(--sword-gold)' : 'rgba(14,22,40,0.1)' }};">
                    <div class="card-body d-flex flex-column">
                        <h5 class="mb-1" style="color: var(--sword-navy);">{{ $plan->name }}</h5>
                        @if($plan->description)
                            <p class="text-muted mb-2" style="font-size: 0.85rem;">{{ $plan->description }}</p>
                        @endif
                        <div class="mb-2" style="font-size: 0.8rem; color: #374151;">
                            <i class="mdi mdi-calendar-range me-1"></i>{{ $plan->days }} days
                            &middot; {{ $plan->chapters_count }} chapters
                            &middot; ~{{ $plan->days ? round($plan->chapters_count / $plan->days, 1) : 0 }}/day
                        </div>
                        <div class="text-muted mb-3" style="font-size: 0.78rem;">
                            {{ $plan->books->count() > 6 ? $plan->books->take(6)->implode(', ') . ' +' . ($plan->books->count() - 6) . ' more' : $plan->books->implode(', ') }}
                        </div>
                        <div class="mt-auto d-flex flex-wrap align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary view-plan-btn"
                                data-url="{{ route('reading-plans.show', $plan) }}">
                                <i class="mdi mdi-format-list-numbered"></i> View plan
                            </button>
                            @if($isActive)
                                <span class="badge" style="background: rgba(16,185,129,0.12); color: #059669;">Active</span>
                            @else
                                <button type="button" class="btn btn-sm start-plan-btn" {{ $activeUserPlan ? 'disabled' : '' }}
                                    data-action="{{ route('reading-plans.start', $plan) }}"
                                    data-name="{{ $plan->name }}"
                                    data-days="{{ $plan->days }}"
                                    style="background: var(--sword-navy); color: var(--sword-gold); font-weight: 600;"
                                    @if($activeUserPlan) title="Abandon your active plan to start another" @endif>
                                    Start plan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">No reading plans are available yet.</p></div>
        @endforelse
    </div>

    {{-- Plan preview modal --}}
    <div class="modal fade" id="viewPlanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewPlanTitle">Reading plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted" id="viewPlanDescription" style="font-size: 0.85rem;"></p>
                    <div id="viewPlanDays" style="font-size: 0.88rem;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn" id="viewPlanStart" style="background: var(--sword-navy); color: var(--sword-gold); font-weight: 600; display: none;">Start plan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Confirm modal --}}
    <div class="modal fade" id="startPlanModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content" id="startPlanForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Start this reading plan?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="fw-bold mb-2" id="startPlanName"></p>
                    <dl class="row mb-0" style="font-size: 0.9rem;">
                        <dt class="col-5">Start date</dt><dd class="col-7" id="startPlanStart"></dd>
                        <dt class="col-5">Projected finish</dt><dd class="col-7" id="startPlanEnd"></dd>
                    </dl>
                    <p class="text-muted mt-3 mb-0" style="font-size: 0.8rem;">Chapters you mark as read from today on count toward the plan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background: var(--sword-navy); color: var(--sword-gold); font-weight: 600;">Confirm &amp; start</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
    var abandonForm = document.getElementById('abandonPlanForm');
    if (abandonForm) {
        abandonForm.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Abandon this reading plan?',
                text: 'Your progress will not be kept.',
                showCancelButton: true,
                confirmButtonText: 'Abandon',
                cancelButtonText: 'Keep reading',
                confirmButtonColor: '#dc2626'
            }).then(function (result) {
                if (result.isConfirmed) {
                    abandonForm.submit();
                }
            });
        });
    }

    document.querySelectorAll('.view-plan-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var card = btn.closest('.card');
            var startBtn = card.querySelector('.start-plan-btn');
            var days = document.getElementById('viewPlanDays');
            var startInModal = document.getElementById('viewPlanStart');
            var esc = function (t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; };

            document.getElementById('viewPlanTitle').textContent = 'Loading…';
            document.getElementById('viewPlanDescription').textContent = '';
            days.innerHTML = '<div class="text-muted">Loading…</div>';
            startInModal.style.display = (startBtn && !startBtn.disabled) ? '' : 'none';
            startInModal.onclick = function () {
                bootstrap.Modal.getInstance(document.getElementById('viewPlanModal')).hide();
                startBtn.click();
            };
            bootstrap.Modal.getOrCreateInstance(document.getElementById('viewPlanModal')).show();

            fetch(btn.dataset.url, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
                .then(function (plan) {
                    document.getElementById('viewPlanTitle').textContent = plan.name;
                    document.getElementById('viewPlanDescription').textContent = (plan.description || '') + ' (' + plan.days.length + ' days)';
                    days.innerHTML = '<ul class="list-group list-group-flush">' + plan.days.map(function (d) {
                        return '<li class="list-group-item d-flex gap-3 px-0">' +
                            '<span class="fw-bold text-nowrap" style="color: var(--sword-navy); min-width: 3.5rem;">Day ' + d.day + '</span>' +
                            '<span>' + esc(d.readings) + '</span></li>';
                    }).join('') + '</ul>';
                })
                .catch(function () {
                    document.getElementById('viewPlanTitle').textContent = 'Reading plan';
                    days.innerHTML = '<div class="text-danger">Could not load this plan. Please try again.</div>';
                });
        });
    });

    document.querySelectorAll('.start-plan-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var days = parseInt(btn.dataset.days, 10) || 1;
            var start = new Date();
            var end = new Date();
            end.setDate(end.getDate() + days - 1);
            var fmt = d => d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
            document.getElementById('startPlanForm').action = btn.dataset.action;
            document.getElementById('startPlanName').textContent = btn.dataset.name + ' (' + days + ' days)';
            document.getElementById('startPlanStart').textContent = fmt(start);
            document.getElementById('startPlanEnd').textContent = fmt(end);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('startPlanModal')).show();
        });
    });
</script>
@endpush
