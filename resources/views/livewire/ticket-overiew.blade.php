<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        @php

            $conversations = $vocTracker->conversationsReview;

            $currentStatus = $vocTracker->status;

            $assignedUsers = $vocTracker->assignedUsers->pluck('name')->toArray();
        @endphp
        @php
            $isAssigned = true;

            if (strtolower(getAuthRole()) !== 'admin') {
                $isAssigned = $vocTracker->assignedUsers->contains('id', auth()->id());
            }
        @endphp
        <div class="row px-md-2">
            <div class="col-md-8 px-md-2">
                <div class="cardBox mb-3">
                    <div class="mb-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fs-6 mb-0">Ticket Overview</h5>
                            <a href="{{ route('ticket-index', ['id' => 'MQ==']) }}" class="btn btn-secondary py-2">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>

                        <div class="d-flex align-items-center gap-2 ticketBtn">

                            @if (!in_array($currentStatus, [1, 2]) && strtolower(getAuthRole()) == 'admin')
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal"
                                    data-bs-target="#assignModalBox">
                                    Assign
                                </button>
                            @endif

                            @if (in_array($currentStatus, [1, 2]))
                                <button type="button" class="btn btn-outline-danger" wire:click="closeTicket"
                                    wire:loading.attr="disabled" wire:target="closeTicket">
                                    <span wire:loading.remove wire:target="closeTicket">
                                        Close Ticket
                                    </span>

                                    <span wire:loading wire:target="closeTicket">
                                        <span class="spinner-border spinner-border-sm me-1"></span>
                                        Closing...
                                    </span>
                                </button>
                            @endif
                            @if ($vocTracker->action_level == 'WARNING')
                                <a class="btn btn-outline-primary"
                                    href="{{ url('/warning/' . $vocTracker->employees->emp_id) }}" target="_blank">
                                    View Warning PDF
                                </a>
                            @endif


                        </div>

                    </div>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="label-small mb-1">ASSIGNED TO</div>
                            <div class="d-flex align-items-center gap-2 select-box">
                                {{-- <div class="agent-avatar">
                                    {{ strtoupper(substr(trim($assignedUser->name ?? 'U'), 0, 1)) }}
                                </div> --}}
                                @if (getAuthRole() == 'Admin')
                                    <strong>
                                        {{ !empty($assignedUsers) ? implode(', ', $assignedUsers) : 'Unassigned' }}
                                    </strong>
                                @else
                                    <strong>You</strong>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="label-small mb-1">STATUS</div>
                            <div
                                class="d-flex align-items-center justify-content-center select-box badge-progress gap-2">
                                <strong>{{ config('constants.ticket_status')[$currentStatus] ?? '-' }}</strong>
                            </div>
                        </div>
                        @if (!is_null($vocTracker->review_id))
                            <div class="col-md-4">
                                <div class="label-small mb-1">Review ID</div>
                                <div
                                    class="d-flex align-items-center justify-content-center select-box badge-soft-primary gap-2">
                                    <strong>{{ $vocTracker->review_id ?? null }}</strong>
                                </div>
                            </div>
                        @endif
                        @if (!is_null($vocTracker->product_asin))
                            <div class="col-md-4">
                                <div class="label-small mb-1">Product Code</div>
                                <div
                                    class="d-flex align-items-center justify-content-center select-box badge-soft-primary gap-2">
                                    <strong>{{ $vocTracker->product_asin ?? null }}</strong>
                                </div>
                            </div>
                        @endif
                        @if (!is_null($vocTracker->variant_asin))
                            <div class="col-md-4">
                                <div class="label-small mb-1">Variant Code</div>
                                <div
                                    class="d-flex align-items-center justify-content-center select-box badge-soft-primary gap-2">
                                    <strong>{{ $vocTracker->variant_asin ?? null }}</strong>
                                </div>
                            </div>
                        @endif

                        {{-- <div class="col-md-4">
                            <div class="label-small mb-2">CATEGORY</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span
                                    class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $vocTracker->category ?? 'Uncategorized' }}</span>
                            </div>
                        </div> --}}
                        <div class="col-md-4">
                            <div class="label-small mb-2">CATEGORY</div>

                            <div class="w-100">
                                <span class="badge badge-soft-primary px-3 py-2 rounded-pill text-wrap"
                                    style="white-space: normal; display: inline-block; max-width: 100%;">
                                    {{ $vocTracker->category ?? 'Uncategorized' }}
                                </span>
                            </div>
                        </div>
                        {{-- <div class="col-md-4">
                            <div class="label-small mb-2">SUB_CATEGORY</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span
                                    class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $vocTracker->sub_category ?? 'Uncategorized' }}</span>
                            </div>
                        </div> --}}
                        <div class="col-md-4">
                            <div class="label-small mb-2">SUB-CATEGORY</div>

                            <div class="w-100">
                                <span class="badge badge-soft-primary px-3 py-2 rounded-pill text-wrap"
                                    style="white-space: normal; display: inline-block; max-width: 100%;">
                                    {{ $vocTracker->sub_category ?? 'Uncategorized' }}
                                </span>
                            </div>
                        </div>

                        {{-- <div class="col-md-4">
                            <div class="label-small mb-1">Instance Count</div>
                            <div class="d-flex align-items-center justify-content-center select-box gap-2">
                                <strong>{{ $vocTracker->instance_count ?? '-' }}</strong>
                            </div>
                        </div> --}}
                        <div class="col-md-4">
                            <div class="label-small mb-1">PRIORITY</div>
                            <div class="badge-urgent d-flex align-items-center justify-content-center select-box gap-2">
                                <strong>{{ ucfirst($vocTracker->priority_level ?? '-') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">Score</div>
                            <div class="badge-urgent d-flex align-items-center justify-content-center select-box gap-2">
                                <strong>{{ $vocTracker->score ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cardBox mb-3">

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fs-6 mb-0">Conversations</h5>
                        <button type="button" class="btn orangeBtn mt-3" data-bs-toggle="modal"
                            data-bs-target="#replyModalBox" wire:click="prepareReply">
                            <i class="fas fa-paper-plane"></i> Reply
                        </button>
                    </div>

                    <div class="chat-wrapper position-relative">

                        @if ($isAssigned)

                            @php
                                $visibleConversations = $conversations
                                    ->where('is_internal', 0)
                                    ->filter(function ($conversation) {
                                        // ✅ admin sees all
                                        if (strtolower(getAuthRole()) === 'admin') {
                                            return true;
                                        }

                                        // ✅ hide system assignment logs of others
                                        if ($conversation->sender_type === 'SYSTEM') {
                                            // show only if message contains current user name
                                            return str_contains(
                                                strtolower($conversation->message),
                                                strtolower(auth()->user()->name),
                                            );
                                        }

                                        // ✅ always show own messages + replies
                                        return true;
                                    })
                                    ->sortByDesc('created_at');

                                $displayed = $showAllConversations
                                    ? $visibleConversations
                                    : $visibleConversations->take(5);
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
                                            @php
                                                $files = json_decode($conversation->attachment_path, true);
                                            @endphp

                                            @if (is_array($files))
                                                <div class="mt-2 d-flex flex-column gap-1">

                                                    @foreach ($files as $file)
                                                        @php
                                                            $extension = strtolower(
                                                                pathinfo($file, PATHINFO_EXTENSION),
                                                            );
                                                        @endphp

                                                        @if (in_array($extension, ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ asset('storage/' . $file) }}"
                                                                class="img-fluid rounded cursor-pointer"
                                                                style="max-width:150px; cursor:pointer;"
                                                                onclick="showPreview('{{ asset('storage/' . $file) }}')">
                                                        @elseif (in_array($extension, ['mp3', 'wav']))
                                                            <audio controls style="max-width:250px;">
                                                                <source src="{{ asset('storage/' . $file) }}">
                                                            </audio>
                                                        @elseif (in_array($extension, ['mp4']))
                                                            <video controls
                                                                style="width:250px; height:150px; object-fit:cover; border-radius:8px;">
                                                                <source src="{{ asset('storage/' . $file) }}">
                                                            </video>
                                                        @else
                                                            <a href="{{ asset('storage/' . $file) }}" target="_blank">
                                                                📎 {{ basename($file) }}
                                                            </a>
                                                        @endif
                                                    @endforeach

                                                </div>
                                            @endif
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
                        @endif
                    </div>

                </div>


            </div>
            <div class="col-md-4 px-md-2">
                @if ($vocTracker->vocAlerts?->customer)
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
                @endif
                @php
                    $intentMap = [
                        'praise' => ['color' => 'success', 'icon' => 'bi-hand-thumbs-up'],
                        'complaint' => ['color' => 'danger', 'icon' => 'bi-exclamation-circle'],
                        'neutral tone' => ['color' => 'secondary', 'icon' => 'bi-dash-circle'],
                        'inquiry' => ['color' => 'info', 'icon' => 'bi-question-circle'],
                    ];

                    $emotionMap = [
                        'happy' => ['color' => 'success', 'icon' => 'bi-emoji-smile'],
                        'frustrated' => ['color' => 'danger', 'icon' => 'bi-emoji-angry'],
                        'neutral' => ['color' => 'secondary', 'icon' => 'bi-emoji-neutral'],
                        'satisfied' => ['color' => 'primary', 'icon' => 'bi-emoji-laughing'],
                    ];

                    $sentimentMap = [
                        'positive' => ['color' => 'success', 'icon' => 'bi-graph-up'],
                        'negative' => ['color' => 'danger', 'icon' => 'bi-graph-down'],
                        'neutral' => ['color' => 'secondary', 'icon' => 'bi-dash'],
                    ];

                    $intentKey = strtolower($vocTracker->intent ?? '');
                    $emotionKey = strtolower($vocTracker->emotions ?? '');
                    $sentimentKey = strtolower($vocTracker->sentiment ?? '');

                    $intentData = $intentMap[$intentKey] ?? ['color' => 'dark', 'icon' => 'bi-circle'];
                    $emotionData = $emotionMap[$emotionKey] ?? ['color' => 'dark', 'icon' => 'bi-circle'];
                    $sentimentData = $sentimentMap[$sentimentKey] ?? ['color' => 'dark', 'icon' => 'bi-circle'];
                @endphp

                <div class="cardBox mb-3">
                    <h5 class="fs-6 fw-semibold text-dark mb-2">Customer Feedback</h5>

                    <div class="p-2 rounded" style="background:#f8f9fa;">
                        <div class="fs-6 text-dark" style="line-height:1.5;">
                            "{{ $vocTracker->translated_lang ?? ($vocTracker->customer_verbatim ?? '-') }}"
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-wrap mt-3">

                        @if ($vocTracker->sentiment)
                            <div class="d-flex align-items-center gap-1 text-{{ $sentimentData['color'] }}">
                                <i class="bi {{ $sentimentData['icon'] }} "
                                    style="text-shadow: 0 0 1px currentColor;"></i>
                                <small class="text-muted">Sentiment</small>
                                <span class="fw-semibold">{{ ucfirst($vocTracker->sentiment) }}</span>
                            </div>
                        @endif

                        @if ($vocTracker->emotions)
                            <div class="d-flex align-items-center gap-1 text-{{ $emotionData['color'] }}">
                                <i class="bi {{ $emotionData['icon'] }}"
                                    style="text-shadow: 0 0 1px currentColor;"></i>
                                <small class="text-muted">Emotion</small>
                                <span class="fw-semibold">{{ $vocTracker->emotions }}</span>
                            </div>
                        @endif

                        @if ($vocTracker->intent)
                            <div class="d-flex align-items-center gap-1 text-{{ $intentData['color'] }}">
                                <i class="bi {{ $intentData['icon'] }}"
                                    style="text-shadow: 0 0 1px currentColor;"></i>
                                <small class="text-muted">Intent</small>
                                <span class="fw-semibold">{{ $vocTracker->intent }}</span>
                            </div>
                        @endif

                    </div>
                </div>


                <div class="cardBox mb-3">
                    <h5 class="fs-6 fw-semibold text-dark mb-2">Observations</h5>

                    <div class="p-2 rounded" style="background:#f8f9fa;">
                        <div class="fs-10 text-dark" style="line-height:1.5;">
                            {{ $vocTracker->observations ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="cardBox mb-3">
                    <h5 class="fs-6 fw-semibold text-dark mb-2">Recommendations</h5>

                    <div class="p-2 rounded" style="background:#f8f9fa;">
                        <div class="fs-10 text-dark" style="line-height:1.5;">
                            {{ $vocTracker->recommendations ?? '-' }}
                        </div>
                    </div>
                </div>
                @if ($vocTracker->employees?->emp_name)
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
                @endif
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

    <div class="modal fade viewModalBox replyModalBox" id="replyModalBox" wire:ignore.self>

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">

                    <div class="d-flex justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="mail-icon">✉️</div>
                            <div>
                                {{-- <div class="d-flex align-items-center gap-2">
                                    <span class="senderName fs-6">
                                        {{ auth()->user()->name }}
                                    </span>
                                </div> --}}
                                {{-- <div class="emailDiv ms-0">
                                    To: {{ !empty($assignedUsers) ? implode(', ', $assignedUsers) : '-' }} </div> --}}
                            </div>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="mb-4 surveyForm">

                        <label class="form-label">MESSAGE</label>

                        <textarea class="form-control fs-7" rows="5" wire:model.defer="replyMessage">
                    </textarea>
                        {{-- Upload Loader --}}
                        <div wire:loading wire:target="attachments" class="mt-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="spinner-border spinner-border-sm text-warning"></div>
                                <small class="text-muted">Uploading...</small>
                            </div>
                        </div>

                        {{-- Preview Section --}}
                        @if ($attachments)
                            <div class="mt-3 d-flex flex-wrap gap-2">

                                @foreach ($attachments as $index => $file)
                                    <div class="position-relative">

                                        {{-- Image Preview --}}
                                        @if (str_contains($file->getMimeType(), 'image'))
                                            <img src="{{ $file->temporaryUrl() }}" class="rounded shadow-sm border"
                                                style="width:80px; height:80px; object-fit:cover;">
                                        @else
                                            <div class="border rounded px-2 py-1 small bg-light"
                                                style="width:80px; height:80px; display:flex; align-items:center; justify-content:center; text-align:center;">
                                                {{ Str::limit($file->getClientOriginalName(), 10) }}
                                            </div>
                                        @endif

                                        {{-- Remove Button --}}
                                        <button type="button" wire:click="removeAttachment({{ $index }})"
                                            class="btn btn-sm btn-danger position-absolute"
                                            style="top:-6px; right:-6px; border-radius:50%; width:20px; height:20px; padding:0; font-size:12px; line-height:18px;">
                                            ×
                                        </button>

                                    </div>
                                @endforeach

                            </div>
                        @endif

                        <div class="d-flex justify-content-end gap-2 mt-3">

                            <input type="file" id="attachFile" class="d-none" wire:model="attachments" multiple>


                            <label for="attachFile" class="btn btn-secondary mb-0">
                                <i class="fas fa-paperclip me-1"></i> Attach
                            </label>

                            <button type="button" class="btn orangeBtn" wire:click="sendReply">
                                <i class="fas fa-paper-plane me-1"></i> Reply
                            </button>

                        </div>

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
                    <button type="button" class="btn orangeBtn" wire:click="assignAgent"
                        wire:loading.attr="disabled" wire:target="assignAgent">
                        <span wire:loading.remove wire:target="assignAgent">
                            Assign
                        </span>

                        <span wire:loading wire:target="assignAgent">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Assigning...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mediaPreviewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body text-center p-0">
                    <img id="previewImage" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
    <script>
        function showPreview(src) {
            document.getElementById('previewImage').src = src;
            var myModal = new bootstrap.Modal(document.getElementById('mediaPreviewModal'));
            myModal.show();
        }
    </script>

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
