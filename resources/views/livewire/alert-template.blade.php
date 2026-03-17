<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        <div class="cardBox d-flex justify-content-between align-items-center surveylistFilter mb-3 border-0">
            <h3 class="fs-6 mb-0">Alert Templates</h3>
            <div class="templatefilters d-flex align-items-center gap-2">
                {{-- <button type="button" class="btn btn-outline-secondary">
                    <i class="fas fa-filter"></i> Filters
                </button>
     --}}
                <button type="button" class="btn orangeBtn" wire:click="openCreate">
                    Create
                </button>

            </div>
        </div>
        {{-- <div class="row g-3">
          
            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon purple-icon">⚡</div>
                        <span class="pill pill-live">Live</span>
                    </div>
                    <div class="statValue">18</div>
                    <div class="statLabel">Active Templates</div>
                </div>
            </div>

            
            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon violet-icon">✈️</div>
                        <span class="pill pill-up">+12%</span>
                    </div>
                    <div class="statValue">2,847</div>
                    <div class="statLabel">Messages Sent Today</div>
                </div>
            </div>


            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon yellow-icon">🕒</div>
                        <span class="pill pill-avg">Avg</span>
                    </div>
                    <div class="statValue">1.2s</div>
                    <div class="statLabel">Response Time</div>
                </div>
            </div>


            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon green-icon">✔</div>
                        <span class="pill pill-success">+8%</span>
                    </div>
                    <div class="statValue">94.3%</div>
                    <div class="statLabel">Delivery Success</div>
                </div>
            </div>


        </div> --}}
        <div class="cardBox mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">
                    Alert Template Lifecycle
                </h5>

                <div class="tableFilter surveyForm d-flex align-items-center gap-2">
                    <input type="text" class="form-control" placeholder="Search templates..."
                        wire:model.live.debounce.300ms="search">
                    <select class="form-select" wire:model.live="channelFilter">
                        <option value="">All Channels</option>
                        <option value="SMS">SMS</option>
                        <option value="WhatsApp">WhatsApp</option>
                        <option value="Email">Email</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive tableDivBox">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-start text-nowrap">Template Name</th>
                            <th class="text-start text-nowrap">Channel</th>
                            <th class="text-start text-nowrap">Priority</th>
                            <th class="text-start text-nowrap">Status</th>
                            <th class="text-start text-nowrap">Usage</th>
                            <th class="text-start text-nowrap">Last Modified</th>
                            <th class="text-start text-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $template)
                            <tr wire:key="template-{{ $template->id }}">
                                <td>
                                    <div class="fs-7 fw-medium text-black">
                                        {{ $template->name }}
                                    </div>
                                    {{-- <div class="fs-8">
                                        {!! $template->content !!}
                                    </div> --}}
                                </td>

                                <td>
                                    @foreach ($template->channels ?? [] as $channel)
                                        <span class="channel">{{ $channel }}</span>
                                    @endforeach
                                </td>

                                <td>
                                    {{ $template->priority }}
                                </td>

                                <td>
                                    <span class="{{ $template->status == 1 ? 'badge-resolved' : 'badge-urgent' }}">
                                        {{ config('constants.status')[$template->status] ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $template->usages?->count() ?? 0 }}
                                </td>

                                <td>
                                    {{ $template->updated_at?->diffForHumans() }}
                                </td>

                                <td>
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>

                                        <ul class="dropdown-menu">

                                            {{-- View --}}
                                            <li>
                                                <button type="button" class="dropdown-item"
                                                    wire:click="openView({{ $template->id }})">
                                                    <i class="fas fa-eye me-1"></i> View
                                                </button>
                                            </li>

                                            {{-- Edit --}}
                                            <li>
                                                <button type="button" class="dropdown-item"
                                                    wire:click="openEdit({{ $template->id }})">
                                                    <i class="far fa-edit me-1"></i> Edit
                                                </button>
                                            </li>

                                            {{-- Delete --}}
                                            <li>
                                                <a href="#" wire:click.prevent="delete({{ $template->id }})"
                                                    class="dropdown-item text-danger">
                                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        No templates found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $templates->links() }}

            </div>
        </div>
    </div>
    <div class="modal fade" id="templateModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fs-5 mb-0">
                            @if ($mode === 'create')
                                Create Template
                            @elseif($mode === 'edit')
                                Edit Template
                            @else
                                View Template
                            @endif
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="surveyForm">
                        <div class="mb-3">
                            <label for="" class="form-label">Template Name</label>
                            <input type="text" id="templateName" class="form-control" placeholder="Template Name"
                                @if ($mode === 'view') disabled @endif>
                            @error('name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3" wire:ignore>
                            <label class="form-label">Template Content</label>

                            <div id="templateContentEditor" class="quill-editor-full" style="height:150px;"></div>

                            <input type="hidden" id="templateContent">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Channel</label>
                            <div class="d-flex gap-2">
                                @foreach (['SMS', 'WhatsApp', 'Email'] as $ch)
                                    <button type="button" class="btn btn-sm btn-outline-secondary channel-btn"
                                        data-channel="{{ $ch }}"
                                        @if ($mode === 'view') disabled @endif>
                                        {{ $ch }}

                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Priority</label>
                            <select id="templatePriority" class="form-select mb-3"
                                @if ($mode === 'view') disabled @endif>
                                <option value="">Select</option>
                                <option value="High">High</option>
                                <option value="Medium">Medium</option>
                                <option value="Low">Low</option>
                            </select>

                            @error('priority')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select id="templateStatus" class="form-select mb-3"
                                @if ($mode === 'view') disabled @endif>
                                <option value="">Select</option>
                                @foreach (config('constants.status') as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        @if ($mode !== 'view')
                            <button type="button" onclick="saveTemplate()" class="btn orangeBtn">
                                {{ $mode === 'edit' ? 'Update' : 'Create' }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function initQuill() {

            const editor = document.querySelector('#templateContentEditor');
            if (!editor) return;

            if (window.quill) return;

            window.quill = new Quill(editor, {
                theme: "snow",
                modules: {
                    toolbar: [
                        [{
                            font: []
                        }, {
                            size: []
                        }],
                        ["bold", "italic", "underline", "strike"],
                        [{
                            color: []
                        }, {
                            background: []
                        }],
                        [{
                            list: "ordered"
                        }, {
                            list: "bullet"
                        }],
                        [{
                            align: []
                        }],
                        ["link"],
                        ["clean"]
                    ]
                }
            });

            window.quill.on('text-change', function() {
                document.getElementById('templateContent').value = window.quill.root.innerHTML;
            });
        }

        function saveTemplate() {

            if (!window.quill) {
                console.error("Quill editor not initialized");
                return;
            }

            let selectedChannels = [];

            document.querySelectorAll('.channel-btn').forEach(btn => {
                if (btn.classList.contains('btn-secondary')) {
                    selectedChannels.push(btn.dataset.channel);
                }
            });

            Livewire.dispatch('save-template-from-js', {
                data: {
                    name: document.getElementById('templateName').value,
                    priority: document.getElementById('templatePriority').value,
                    channels: selectedChannels,
                    content: window.quill.root.innerHTML,
                    status: document.getElementById('templateStatus').value
                }
            });
        }
        window.addEventListener('closeTemplateModal', () => {
            const modalEl = document.getElementById('templateModal');
            const modal = bootstrap.Modal.getInstance(modalEl);

            if (modal) {
                modal.hide();
            }

            document.body.classList.remove('modal-open');
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        });
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('channel-btn')) {
                e.target.classList.toggle('btn-secondary');
                e.target.classList.toggle('btn-outline-secondary');
            }
        });
        document.addEventListener('livewire:init', () => {
            Livewire.on('openTemplateModal', (mode, data = null) => {

                const modalEl = document.getElementById('templateModal');
                const modal = new bootstrap.Modal(modalEl);

                modal.show();

                modalEl.addEventListener('shown.bs.modal', function() {

                    initQuill();

                    if (window.quill) {
                        window.quill.root.innerHTML = data.content ?? '';
                    } else if (quill) {
                        quill.setText('');
                    }

                }, {
                    once: true
                });

            });

            function resetTemplateModal() {

                document.getElementById('templateName').value = '';
                document.getElementById('templatePriority').value = '';
                document.getElementById('templateStatus').value = '';

                if (quill) {
                    quill.setText('');
                }

            }


            Livewire.on('fill-template-modal', (payload) => {

                const data = payload[0];

                document.getElementById('templateName').value = data.name ?? '';
                document.getElementById('templatePriority').value = data.priority ?? '';
                document.getElementById('templateStatus').value = data.status ?? '';

                if (quill) {
                    quill.root.innerHTML = data.content ?? '';
                }

            });

        });
    </script>

</div>
