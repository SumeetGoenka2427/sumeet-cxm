<div class="dashboardMain" style=" padding: 78px 10px 10px 270px;">
    <div class="container-fluid py-4">
        <div class="row">

            {{-- Left Sidebar: Categories --}}
            <div class="col-md-3 border-end">
                <h5 class="mb-3">Categories</h5>
                <ul class="list-group">
                    @foreach (array_keys($categories) as $index => $cat)
                        <li wire:key="category-{{ $index }}"
                            class="list-group-item {{ $selectedCategory === $cat ? 'active' : '' }}"
                            wire:click="selectCategory('{{ $cat }}')" style="cursor:pointer;">
                            {{ $cat }}
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Middle Panel: Subcategories --}}
            <div class="col-md-3 border-end">
                @if ($selectedCategory)
                    <h5 class="mb-3">{{ $selectedCategory }} Subcategories</h5>
                    <ul class="list-group">
                        @foreach ($subcategories as $i => $sub)
                            <li wire:key="subcategory-{{ $selectedCategory }}-{{ $i }}"
                                class="list-group-item {{ $selectedSubcategory === $sub ? 'active' : '' }}"
                                wire:click="selectSubcategory('{{ $sub }}')" style="cursor:pointer;">
                                {{ $sub }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mt-4">Select a category to view subcategories.</p>
                @endif
            </div>

            {{-- Right Panel: Surveys --}}
            <div class="col-md-6">
                @if ($selectedSubcategory && count($surveys))
                    <h5 class="mb-3">{{ $selectedSubcategory }} Surveys</h5>
                    <div class="list-group">
                        @foreach ($surveys as $key => $survey)
                            <div wire:key="survey-{{ $selectedSubcategory }}-{{ $key }}"
                                class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $survey }}</span>
                                <button class="btn btn-sm btn-success">Use Template</button>
                            </div>
                        @endforeach
                    </div>
                @elseif ($selectedCategory)
                    <p class="text-muted mt-4">Select a subcategory to view surveys.</p>
                @else
                    <p class="text-muted mt-4">Choose a category to start browsing.</p>
                @endif
            </div>

        </div>
    </div>

</div>
