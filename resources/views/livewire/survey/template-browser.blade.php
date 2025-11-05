<div class="dashboardMain mainSection bg-light ps-0">
    <div class="container-fluid">
        <div class="row g-4">

            <div>
                <a href="{{ route('survey.templates.category') }}" class="btn btn-success" type="button">
                    Add Category
                </a>
            </div>

            {{-- Left Sidebar: Categories --}}
            <div class="col-md-3">
                <div class="cardBox tamplateCategories">
                    <div
                        class="card-header pb-3 mb-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold fs-6">Categories</h5>
                        <a href="{{ route('surveyList') }}"
                            class="fs-8 d-flex align-items-center gap-2 text-black fw-semibold">
                            <i class="fa-solid fa-arrow-left backIconDiv"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush tamplateListing">
                            @foreach ($categories as $cat)
                                <li wire:key="cat-{{ $cat->id }}" wire:click="selectCategory({{ $cat->id }})"
                                    class="list-group-item list-group-item-action {{ $selectedCategory == $cat->id ? 'active' : '' }}"
                                    style="cursor:pointer;">
                                    {{ $cat->name }}
                                </li>

                                {{-- Subcategories --}}
                                @if ($selectedCategory == $cat->id && $subcategories->isNotEmpty())
                                    <ul class="tamplateSubCat list-group list-group-flush mb-2">
                                        @foreach ($subcategories as $sub)
                                            <li wire:key="subcat-{{ $cat->id }}-{{ $sub->id }}"
                                                wire:click.stop="selectSubcategory({{ $sub->id }})"
                                                class="list-group-item list-group-item-action {{ $selectedSubcategory == $sub->id ? 'sub-active' : '' }}"
                                                style="cursor:pointer;">
                                                {{ $sub->name }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Inside your "Center: Templates" section --}}
            <div class="col-md-5">
                @if ($designs->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($designs as $template)
                            <div class="col-md-6" wire:key="design-{{ $template->id }}">
                                <div
                                    class="cardBox p-3 h-100 border-0 {{ $selectedDesign === $template->id ? 'border border-primary' : '' }}">
                                    <h6 class="mb-1 fw-semibold fs-7 pb-2">{{ $template->template_name }}</h6>
                                    <div class="card-body">
                                        <div class="bg-light p-2 border rounded">
                                            <p class="mb-0 small text-muted lineClamp">
                                                {{ Str::limit($template->short_description, 110) }}
                                            </p>
                                        </div>

                                        <div class="d-flex gap-2 mt-3">
                                            {{-- Trigger Modal --}}
                                            <button type="button"
                                                class="btn btn-primary fs-8 py-2 border-0 rounded-2 w-50 justify-content-center"
                                                wire:click="openDescriptionModal({{ $template->id }})"
                                                data-bs-toggle="modal" data-bs-target="#descriptionModal">
                                                Description
                                            </button>

                                            <button type="button" wire:click="selectDesign({{ $template->id }})"
                                                class="btn orangeBtn fs-8 py-2 border-0 rounded-2 w-50 justify-content-center">
                                                Preview
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif ($selectedSubcategory)
                    <p class="text-muted mt-4 text-center">No designs found in this subcategory.</p>
                @else
                    <p class="text-muted mt-4 text-center">Select a subcategory to view available designs.</p>
                @endif
            </div>

            {{-- Right: Preview Panel --}}
            <div class="col-md-4">
                @if ($previewSurveyId)
                    <div class="card shadow-sm border-0">
                        <div
                            class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-semibold">Preview</h6>

                            <button wire:click="useTemplate({{ $previewSurveyId }})"
                                class="btn btn-success fs-8 btn-sm">
                                Use Template
                            </button>
                        </div>

                        {{-- Loading Spinner --}}
                        <div wire:loading wire:target="previewSurveyId, selectDesign" class="text-center py-3">
                            <div class="spinner-border text-secondary" role="status"></div>
                            <div class="small text-muted mt-2">Loading preview…</div>
                        </div>

                        <div class="card-body bg-light p-2">
                            @livewire('survey.survey-preview', ['surveyId' => $previewSurveyId, 'onlyMobile' => true], key('preview-' . $previewSurveyId))
                        </div>
                    </div>
                @elseif ($selectedDesign)
                    <p class="text-muted text-center mt-4">No preview available for this design.</p>
                @else
                    <p class="text-muted text-center mt-4">Select a design to preview it.</p>
                @endif
            </div>

            {{-- Description Modal --}}
            <div wire:ignore.self class="modal fade modalDesigns" id="descriptionModal" tabindex="-1"
                aria-labelledby="descriptionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modalDesign">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header">
                            <h5 class="modal-title fw-semibold" id="descriptionModalLabel">Template Description</h5>
                            <!-- Close (X) Button -->
                            <button type="button" class="btn-close p-0 lh-normal bg-transparent" data-bs-dismiss="modal" aria-label="Close"
                                wire:click="closeDescriptionModal">
                                <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            @if ($activeTemplate)
                                <h6 class="fw-semibold mb-2">{{ $activeTemplate->template_name }}</h6>
                                <div class="bg-light p-2 border rounded">
                                    <p class="text-muted small">{{ $activeTemplate->long_description }}</p>
                                </div>
                            @else
                                <p class="text-muted small">No description available.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>
</div>
