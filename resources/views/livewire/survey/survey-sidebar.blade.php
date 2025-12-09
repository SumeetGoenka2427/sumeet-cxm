    <div class="sideBar bg-gray-100 rounded-lg shadow-md w-64">
        <div class="d-flex gap-3 align-items-center headerleftDiv">
            <button id="sidebarToggle" class="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="" width="150">
            </figure>
        </div>
        <div id="surveySidebar" class="sideBarMenu">
            <ul class="">
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Survey Creation</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li> <a href="{{ route('surveyList') }}"
                        class="{{ Route::is('surveyList') ? 'active' : '' }}"><span>List</span></a></li>
                <li> <a href="#surveySubmenu" class="collapseBtn"data-bs-toggle="collapse"><span>Create
                            Survey</span></a>
                    <ul id="surveySubmenu" class="accordion-collapse collapse">
                        <li> <a href=""><span>Definition</span></a>
                        <li> <a href=""><span>Questions</span></a>
                        <li> <a href=""><span>Appearance</span></a>
                        <li> <a href=""><span>Settings</span></a>
                        <li> <a href=""><span>Language</span></a>
                        <li> <a href=""><span>Logis</span></a>
                        <li> <a href=""><span>Metadata</span></a>
                    </ul>
                </li>
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Dashboard</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li> <a href="{{ route('summary.dashboard') }}"><span>Home</span></a></li>
                <li> <a href=""><span>Geo Insights</span></a></li>
                <li> <a href="#dasboardSubmenu" class="collapseBtn"data-bs-toggle="collapse"><span>Analysis</span></a>
                    <ul id="dasboardSubmenu" class="accordion-collapse collapse">
                        <li> <a href=""><span>Sentiment & Categories</span></a>
                        <li> <a href=""><span> NPS Search </span></a>
                        <li> <a href=""><span>State Wise NPS</span></a>
                        <li> <a href=""><span>Crosstab Analysis</span></a>
                        <li> <a href=""><span>Google Reviews</span></a>
                        <li> <a href=""><span>Keyword Tree</span></a>

                    </ul>
                </li>
                <li> <a href=""><span>Narratives</span></a></li>
                <li> <a href=""><span>AI Analyzer</span></a></li>
                <li> <a href=""><span>Social VOC</span></a></li>
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Survey Response</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li> <a href=""><span>Response Data</span></a></li>
                <li> <a href=""><span>Alerts</span></a></li>
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Access Management</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li> <a href=""><span>Users</span></a></li>
                <li> <a href=""><span>Add User</span></a></li>                


                {{-- <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Setting</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                @if (Route::is(
                        'create-survey',
                        'survey.theming',
                        'survey.behavior',
                        'survey-add-logic',
                        'survey-language',
                        'survey-metadata'))
                    @include('layouts.survey-nav', ['surveyId' => request()->route('surveyId')])
                @endif --}}
            </ul>



            {{-- @if ($showModal)
            <div class="modal fade show d-block" tabindex="-1" role="dialog"
                style="background: rgba(0,0,0,0.5); z-index: 1050;">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Add Survey Page</h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>
                        <div class="modal-body">
                            @if ($askNextPage)
                                <div class="mb-3 border p-3 rounded position-relative">
                                    <div class="row g-2 align-items-start">
                                        <div class="col-md-4">
                                            <label class="form-label">Page Title</label>
                                            <input type="text" class="form-control" wire:model="title"
                                                placeholder="Enter page title">
                                        </div>

                                        <div class="col-md-5">
                                            <label class="form-label">Page Description</label>
                                            <input type="text" class="form-control" wire:model="description"
                                                placeholder="Enter page title">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="closeModal">Close</button>
                                    <button type="button" class="btn btn-primary" wire:click="savePages">Save</button>
                                </div>
                            @else
                                <div class="text-center p-3">
                                    <p class="mb-2 fw-bold">Do you want to add another page?</p>
                                    <button class="btn btn-danger me-2" wire:click="addAnotherPage('yes')">Create
                                        New</button>
                                    <select class="form-select d-inline-block w-auto" wire:model="selectedPageNumber"
                                        wire:change="addAnotherPage('no')">
                                        <option value="">Select Page</option>
                                        @foreach ($allPages as $page)
                                            <option value="{{ $page->page_number }}">Page {{ $page->page_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-secondary me-2"
                                        wire:click="addAnotherPage('skip')">skip</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif --}}
        </div>

        {{-- <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.draggable-question').forEach(item => {
                item.addEventListener('dragstart', e => {
                    e.dataTransfer.setData('question-type', e.target.dataset.type);
                });
            });
        });
    </script> --}}
    </div>
