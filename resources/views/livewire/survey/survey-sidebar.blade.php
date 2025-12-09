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
                @if ($surveyId != null)
                    @php
                        $surveyMenuActive = request()->routeIs(
                            'create-survey',
                            'survey.theming',
                            'survey.behavior',
                            'survey-language',
                            'survey-add-logic',
                            'survey-metadata',
                        );
                    @endphp
                    <li> <a href="#surveySubmenu" class="collapseBtn"data-bs-toggle="collapse"
                            aria-expanded="{{ $surveyMenuActive ? 'true' : 'false' }}"><span>Create
                                Survey</span></a>

                        <ul id="surveySubmenu"
                            class="accordion-collapse collapse {{ $surveyMenuActive ? 'show' : '' }}">
                            <li> <a href="javascript:void(0);"><span>Definition</span></a>
                            </li>
                            <li class="{{ request()->routeIs('create-survey') ? 'current' : '' }}"> <a
                                    href="{{ route('create-survey', ['surveyId' => base64_encode($surveyId)]) }}"><span>Questions</span></a>
                            </li>
                            <li class="{{ request()->routeIs('survey.theming') ? 'current' : '' }}"> <a
                                    href="{{ route('survey.theming', ['surveyId' => base64_encode($surveyId)]) }}"><span>Appearance</span></a>
                            </li>
                            <li class="{{ request()->routeIs('survey.behavior') ? 'current' : '' }}"> <a
                                    href="{{ route('survey.behavior', ['surveyId' => base64_encode($surveyId)]) }}"><span>Settings</span></a>
                            </li>
                            <li class="{{ request()->routeIs('survey-language') ? 'current' : '' }}"> <a
                                    href="{{ route('survey-language', ['surveyId' => base64_encode($surveyId)]) }}"><span>Language</span></a>
                            </li>
                            <li class="{{ request()->routeIs('survey-add-logic') ? 'current' : '' }}"> <a
                                    href="{{ route('survey-add-logic', ['surveyId' => base64_encode($surveyId)]) }}"><span>Logics</span></a>
                            </li>
                            <li class="{{ request()->routeIs('survey-metadata') ? 'current' : '' }}"> <a
                                    href="{{ route('survey-metadata', ['surveyId' => base64_encode($surveyId)]) }}"><span>Metadata</span></a>
                            </li>
                        </ul>
                    </li>
                @endif
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Dashboard</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li> <a href="{{ route('summary.dashboard') }}"><span>Home</span></a></li>
                <li> <a href="{{ route('demo.dashboard') }}"><span>Geo Insights</span></a></li>
                @php
                    $analysisActive = request()->routeIs(
                        'sentiment.chart',
                        'demo.nps.search',
                        'regionNps',
                        'demo.crosstab',
                        'googleReviews',
                        'wordTree',
                    );
                @endphp

                <li> <a href="#dasboardSubmenu" class="collapseBtn"data-bs-toggle="collapse"
                        aria-expanded="{{ $analysisActive ? 'true' : 'false' }}"><span>Analysis</span></a>
                    <ul id="dasboardSubmenu" class="accordion-collapse collapse {{ $analysisActive ? 'show' : '' }}">
                        <li class="{{ request()->routeIs('sentiment.chart') ? 'current' : '' }}">
                            <a href="{{ route('sentiment.chart') }}"><span>Category & Sentiment</span></a>
                        </li>
                        <li class="{{ request()->routeIs('demo.nps.search') ? 'current' : '' }}">
                            <a href="{{ route('demo.nps.search') }}"><span>NPS Search</span></a>
                        </li>
                        <li class="{{ request()->routeIs('regionNps') ? 'current' : '' }}">
                            <a href="{{ route('regionNps') }}"><span>State Wise NPS</span></a>
                        </li>
                        <li class="{{ request()->routeIs('demo.crosstab') ? 'current' : '' }}">
                            <a href="{{ route('demo.crosstab') }}"><span>Crosstab</span></a>
                        </li>
                        <li class="{{ request()->routeIs('googleReviews') ? 'current' : '' }}">
                            <a href="{{ route('googleReviews') }}"><span>Google Reviews</span></a>
                        </li>
                        <li class="{{ request()->routeIs('wordTree') ? 'current' : '' }}">
                            <a href="{{ route('wordTree') }}"><span>Keyword Trends</span></a>
                        </li>

                    </ul>
                </li>
                @php
                    $narrativesActive = request()->routeIs(
                        'story.loyalty',
                        'story.tree',
                        'story.house',
                        'story.360',
                        'story.quadrant',
                    );
                @endphp

                <li> <a href="#narrativesSubmenu" class="collapseBtn"data-bs-toggle="collapse"
                        aria-expanded="{{ $narrativesActive ? 'true' : 'false' }}"><span>Narratives</span></a>
                    <ul id="narrativesSubmenu"
                        class="accordion-collapse collapse {{ $narrativesActive ? 'show' : '' }}">
                        <li class="{{ request()->routeIs('story.loyalty') ? 'current' : '' }}">
                            <a href="{{ route('story.loyalty') }}"><span>Customer Loyalty</span></a>
                        </li>
                        <li class="{{ request()->routeIs('story.tree') ? 'current' : '' }}">
                            <a href="{{ route('story.tree') }}"><span>Journey 1</span></a>
                        </li>
                        <li class="{{ request()->routeIs('story.house') ? 'current' : '' }}">
                            <a href="{{ route('story.house') }}"><span>Journey 2</span></a>
                        </li>
                        <li class="{{ request()->routeIs('story.360') ? 'current' : '' }}">
                            <a href="{{ route('story.360') }}"><span>360 View</span></a>
                        </li>
                        <li class="{{ request()->routeIs('story.quadrant') ? 'current' : '' }}">
                            <a href="{{ route('story.quadrant') }}"><span>Quadrant Analysis</span></a>
                        </li>

                    </ul>
                </li>


                <li class="{{ request()->routeIs('ai.index') ? 'current' : '' }}"> <a
                        href="{{ route('ai.index') }}"><span>AI Analyzer</span></a></li>
                <li class="{{ request()->routeIs('demo.social.media.tabs') ? 'current' : '' }}"> <a
                        href="{{ route('demo.social.media.tabs') }}"><span>Social VOC</span></a></li>
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Survey Response</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li> <a href="javascript:void(0);"><span>Response Data</span></a></li>
                <li> <a href="javascript:void(0);"><span>Alerts</span></a></li>
                <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Access Management</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                <li class="{{ request()->routeIs('user') ? 'current' : '' }}"> <a
                        href="{{ route('user') }}"><span>Users</span></a></li>
                <li> <a href="javascript:void(0);"><span>Add User</span></a></li>


                {{-- <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                    <span class="fs-8 fw-medium">Setting</span>
                    <span class="w-100">
                        <hr class="my-0" />
                    </span>
                </li>
                @if (Route::is('create-survey', 'survey.theming', 'survey.behavior', 'survey-add-logic', 'survey-language', 'survey-metadata'))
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
