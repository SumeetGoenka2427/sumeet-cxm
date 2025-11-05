<div class="dashboardMain mainSection bg-light ps-0">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="">
                <a href="{{ route('survey.templates.category') }}" class="btn btn-success" type="button"> Add
                    Category</a>
            </div>
            {{-- Left Sidebar --}}
            <div class="col-md-3">
                <div class="cardBox tamplateCategories">
                    <div
                        class="card-header pb-3 mb-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold fs-6">Categories</h5>
                        <a href="{{ route('surveyList') }}"
                            class="fs-8 d-flex align-items-center gap-2 text-black fw-semibold"><i
                                class="fa-solid fa-arrow-left backIconDiv"></i> </a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush tamplateListing">
                            @foreach (array_keys($categories) as $catIndex => $cat)
                                <li wire:key="cat-{{ $catIndex }}"
                                    wire:click="selectCategory('{{ $cat }}')"
                                    class="list-group-item list-group-item-action {{ $selectedCategory == $cat ? 'active' : '' }}"
                                    style="cursor:pointer;">
                                    {{ $cat }}
                                </li>

                                @if ($selectedCategory === $cat)
                                    <ul class="tamplateSubCat list-group list-group-flush mb-2">
                                        @foreach (array_keys($categories[$cat]) as $subIndex => $sub)
                                            <li wire:key="subcat-{{ $catIndex }}-{{ $subIndex }}"
                                                wire:click.stop="selectSubcategory('{{ $sub }}')"
                                                class="list-group-item list-group-item-action {{ $selectedSubcategory === $sub ? 'sub-active' : '' }}"
                                                style="cursor:pointer;">
                                                {{ $sub }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>

                    </div>
                </div>
            </div>

            {{-- Center: Template Designs --}}
            <div class="col-md-5">
                @if ($designs)
                    <div class="row g-3">
                        @foreach ($designs as $index => $design)
                            <div class="col-md-6"
                                wire:key="design-{{ $selectedCategory }}-{{ $selectedSubcategory }}-{{ $design['id'] }}">
                                <div wire:click="selectDesign({{ $design['id'] }})"
                                    class="card h-100 shadow-sm border-0 {{ $selectedDesign === $design['id'] ? 'border border-primary' : '' }}"
                                    style="cursor:pointer;">
                                    {{-- <img src="{{ $design['thumbnail'] }}" class="card-img-top"
                                        alt="{{ $design['name'] }}"> --}}
                                    <small class="fw-semibold p-2 pb-0 fs-7 text-black">{{ $design['name'] }}</small>
                                    <div class="card-body text-center p-2 ">
                                        <div class="bg-body-secondary p-2">
                                            <p class="mb-0 fs-7">o designs found in this subcategory o designs found in this subcategory
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 p-2">
                                        <button type="button"
                                            class="btn btn-primary fs-8 py-2 border-0 rounded-2 w-50 justify-content-center">Description</button>
                                        <button type="button"
                                            class="btn orangeBtn fs-8 py-2 w-50 rounded-2">Preview</button>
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

                        {{-- Optional: show a spinner while reloading --}}
                        <div wire:loading wire:target="previewSurveyId, selectDesign" class="text-center py-3">
                            <div class="spinner-border text-secondary" role="status"></div>
                            <div class="small text-muted mt-2">Loading preview…</div>
                        </div>

                        <div class="card-body bg-light p-2">
                            {{-- ✅ Use @livewire() with a unique key to force full remount on ID change --}}
                            @livewire('survey.survey-preview', ['surveyId' => $previewSurveyId, 'onlyMobile' => true], key('preview-' . $previewSurveyId))
                        </div>
                    </div>
                @elseif ($selectedDesign)
                    <p class="text-muted text-center mt-4">No preview available for this design.</p>
                @else
                    <p class="text-muted text-center mt-4">Select a design to preview it.</p>
                @endif
            </div>
        </div>
    </div>
</div>
