<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="row px-md-2">
            <div class="col-md-8 px-md-2">
                <div class="cardBox mb-3">
                    <div class="mb-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fs-6 mb-0">Ticket Overview</h5>
                            <a href="{{ route('ticket-index') }}" class="btn btn-secondary py-2">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>


                        </div>

                        <div class="d-flex align-items-center gap-2 ticketBtn">

                            {{-- <input type="file" id="attachFile" class="d-none">

                            <label for="attachFile" class="btn btn-outline-secondary">
                                Attach Files
                            </label> --}}
                            @if (!in_array($vocTracker->action_status, ['OPEN', 'IN_PROGRESS']))
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal"
                                    data-bs-target="#assignModalBox">
                                    Assign
                                </button>
                            @endif

                            @if (in_array($vocTracker->action_status, ['OPEN', 'IN_PROGRESS']))
                                <button type="button" class="btn btn-outline-danger" wire:click="closeTicket">
                                    Close Ticket
                                </button>
                            @endif
                            @if ($vocTracker->action_level == 'WARNING')
                                <a class="btn btn-outline-primary"
                                    href="{{ url('/warning-pdf/' . $vocTracker->employees->emp_id) }}" target="_blank">
                                    View Warning PDF
                                </a>
                            @endif


                        </div>

                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="label-small mb-1">ASSIGNED TO</div>
                            <div class="d-flex align-items-center gap-2 select-box">
                                <div class="agent-avatar">
                                    {{ strtoupper(substr(trim($vocTracker->assigned_to ?? 'U'), 0, 1)) }}
                                </div>
                                <strong>{{ $vocTracker->assigned_to ?? 'Unassigned' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">STATUS</div>
                            <div
                                class="d-flex align-items-center justify-content-center select-box badge-progress gap-2">
                                <strong>{{ $vocTracker->action_status ?? '-' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">SURVEY TYPE</div>
                            <div
                                class="d-flex align-items-center justify-content-center select-box badge-soft-primary gap-2">
                                <strong>NPS</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-2">CATEGORY</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span
                                    class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $vocTracker->category ?? 'Uncategorized' }}</span>
                                {{-- <span class="badge badge-soft-purple px-3 py-2 rounded-pill">Billing</span> --}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">Instance Count</div>
                            <div class="d-flex align-items-center justify-content-center select-box gap-2">
                                <strong>{{ $vocTracker->instance_count ?? '-' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">PRIORITY</div>
                            <div class="badge-urgent d-flex align-items-center justify-content-center select-box gap-2">
                                <strong>{{ $vocTracker->vocAlerts->priority_level ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cardBox mb-3">

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fs-6 mb-0">Conversations</h5>
                        <button type="button" class="btn orangeBtn mt-3" data-bs-toggle="modal"
                            data-bs-target="#replyModalBox" wire:click="prepareReply">
                            <i class="fas fa-paper-plane"></i> Add Note
                        </button>
                    </div>

                    <div class="chat-wrapper position-relative">

                        @php
                            $conversations = $vocTracker->conversations
                                ->where('is_internal', 0)
                                ->sortByDesc('created_at');

                            $displayed = $showAllConversations ? $conversations : $conversations->take(5);
                        @endphp


                        {{-- Loader (ONLY for Read More) --}}



                        @forelse($displayed as $conversation)
                            @php
                                $type = strtolower($conversation->sender_type);
                                $isSystem = $conversation->sender_type === 'SYSTEM';
                            @endphp

                            <div class="chat-item">

                                {{-- Avatar --}}
                                @if ($isSystem)
                                    <div class="avatarImage system">
                                        <i class="fa-solid fa-robot"></i>
                                    </div>
                                @else
                                    <div class="avatarImage {{ $type }}">
                                        {{ strtoupper(substr(trim($conversation->sender_name ?? 'U'), 0, 1)) }}
                                    </div>
                                @endif

                                {{-- Bubble --}}
                                <div class="bubbleBox {{ $type }}">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div>
                                            <strong class="fw-semibold text-black">
                                                {{ $conversation->sender_name ?? 'System' }}
                                            </strong>

                                            <span class="tagDiv {{ $type }} ms-2">
                                                {{ $conversation->sender_type }}
                                            </span>
                                        </div>

                                        <div class="timeDiv">
                                            {{ \Carbon\Carbon::parse($conversation->created_at)->diffForHumans() }}
                                        </div>
                                    </div>

                                    <p class="mb-0 {{ $isSystem ? 'fst-italic' : '' }}">
                                        {{ $conversation->message }}
                                    </p>

                                    @if ($conversation->attachment_path)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $conversation->attachment_path) }}"
                                                target="_blank">
                                                📎 View Attachment
                                            </a>
                                        </div>
                                    @endif
                                </div>

                            </div>

                        @empty
                            <div class="text-center text-muted py-4">
                                No conversations yet.
                            </div>
                        @endforelse

                        <div wire:loading.flex wire:target="showAllChats"
                            class="justify-content-center align-items-center py-4">

                            <div class="spinner-border text-warning" role="status"></div>
                        </div>
                        {{-- Read More Button --}}
                        @if (!$showAllConversations && $conversations->count() > 5)
                            <div class="text-center mt-3">
                                <button class="btn btn-outline-secondary btn-sm" wire:click="showAllChats"
                                    wire:loading.attr="disabled" wire:target="showAllChats">
                                    Read More
                                </button>
                            </div>
                        @endif

                    </div>

                </div>


            </div>
            <div class="col-md-4 px-md-2">
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">Customer Details</h5>

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="fs-7 fw-semibold text-black">
                            {{ $vocTracker->vocAlerts?->customer?->cust_acc_no ? '#' . $vocTracker->vocAlerts->customer->cust_acc_no : '-' }}
                        </div>
                    </div>

                    <div class="infoParent">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="fw-semibold">Contact Number:</span>

                            @php
                                $phone = $vocTracker->vocAlerts?->customer?->phone;
                            @endphp

                            <span class="text-black">
                                {{ $phone ?? '-' }}
                            </span>
                        </div>
                    </div>

                </div>

                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">FeedBack</h5>

                    <div class="d-flex align-items-start gap-2 mb-3">
                        <div class="fs-7 fw-semibold text-black">
                            {{ $vocTracker->vocAlerts?->translated_lang ?? ($vocTracker->vocAlerts?->customer_verbatim ?? '-') }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        @if ($vocTracker->vocAlerts?->sentiment)
                            <span class="badge px-3 py-2 border border-warning text-warning bg-transparent">
                                Sentiment: {{ ucfirst($vocTracker->vocAlerts->sentiment) }}
                            </span>
                        @endif

                        @if ($vocTracker->vocAlerts?->emotions)
                            <span class="badge px-3 py-2 border border-warning text-warning bg-transparent">
                                Emotion: {{ $vocTracker->vocAlerts->emotions }}
                            </span>
                        @endif

                    </div>
                </div>

                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">Agent Details</h5>

                    <div class="d-flex align-items-center justify-content-between mb-3">

                        <div>
                            <div class="fs-6 fw-semibold text-black">
                                {{ $vocTracker->employees->emp_name ?? '-' }}
                            </div>
                            <div class="fs-8">
                                {{ $vocTracker->employees->emp_id ?? '-' }}
                            </div>
                        </div>

                        {{-- <div class="text-end">
                            <div class="fs-8 text-muted">Instance</div>
                            <div class="fs-5 fw-bold">
                                {{ $vocTracker->instance_count ?? 0 }}
                            </div>
                        </div> --}}

                    </div>


                    {{-- <div class="infoParent">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="iconBox">✉️</div>
                            <a href="mailto:{{ $vocTracker->employees->email ?? '-' }}"
                                class="emailTxt">{{ $vocTracker->employees->email ?? '-' }}</a>
                        </div>
                    </div> --}}
                </div>
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">Ticket Metadata</h5>

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">Created</div>
                        <div class="value text-black">
                            {{ $vocTracker->created_at?->format('M d, Y h:i A') ?? '-' }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">Last Updated</div>
                        <div class="value text-black">
                            {{ $vocTracker->updated_at?->diffForHumans() ?? '-' }}
                        </div>
                    </div>

                    {{-- <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">SLA Deadline</div>
                        <div class="value text-black">
                            @if ($vocTracker->sla_deadline)
                                {{ now()->lt($vocTracker->sla_deadline)
                                    ? now()->diffForHumans($vocTracker->sla_deadline, true) . ' remaining'
                                    : 'Expired' }}
                            @else
                                -
                            @endif
                        </div>
                    </div> --}}

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">Resolution Time</div>
                        <div class="value text-black">
                            @if ($vocTracker->resolved_at)
                                {{ $vocTracker->created_at->diffForHumans($vocTracker->resolved_at, true) }}
                            @else
                                Pending
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade viewModalBox replyModalBox" id="replyModalBox" wire:ignore.self>

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">

                    <div class="d-flex justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="mail-icon">✉️</div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="senderName fs-6">
                                        {{ auth()->user()->name }}
                                    </span>
                                </div>
                                <div class="emailDiv ms-0">
                                    To: {{ $vocTracker->assigned_to ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="mb-4 surveyForm">
                        <label class="form-label">MESSAGE</label>

                        <textarea class="form-control fs-7" rows="5" wire:model.defer="replyMessage">
                    </textarea>

                        <button type="button" class="btn orangeBtn mt-3" wire:click="sendReply">
                            <i class="fas fa-paper-plane"></i> Add Note
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade viewModalBox assignModalBox" id="assignModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fs-5 mb-0">Ticket Assign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <!-- Initial Message -->
                    <ul class="assignList list-unstyled">
                        @foreach ($agents as $agent)
                            <li class="mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="assignAgent"
                                        id="agent{{ $agent->emp_id }}" value="{{ $agent->emp_id }}"
                                        wire:model="selectedAgent">

                                    <label class="form-check-label" for="agent{{ $agent->emp_id }}">
                                        {{ $agent->name }}
                                    </label>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <hr>
                    <button type="button" class="btn orangeBtn" wire:click="assignAgent">
                        Assign
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.addEventListener('closeAssignModal', () => {
            const modal = bootstrap.Modal.getInstance(
                document.getElementById('assignModalBox')
            );
            modal.hide();
        });
    </script>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('closeReplyModal', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('replyModalBox'));
                modal.hide();
            });
        });
    </script>


</div>
