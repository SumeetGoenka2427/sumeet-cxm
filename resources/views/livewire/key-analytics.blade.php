<div>
    {{-- @livewire('survey.survey-sidebar') --}}
    <div class="dashboardMainTest">
        {{-- @include('layouts.survey-nav-header') --}}
        <div class="profileHeader position-sticky mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="fs-6 fw-semibold" id="greeting"> NPS Summary</span>
            </div>

            @if (!empty($results))
                <button class="btn btn-sm btn-success" wire:click="downloadNpsSummaryExcel" wire:loading.attr="disabled"
                    wire:target="downloadNpsSummaryExcel" style="padding: 5px 12px">

                    <span wire:loading.remove wire:target="downloadNpsSummaryExcel" class="text-white fs-7 fw-light">
                        Export Excel
                    </span>

                    <span wire:loading wire:target="downloadNpsSummaryExcel">
                        <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                        Exporting...
                    </span>
                </button>
            @endif
        </div>
        <div class="table-responsive tableDiv h-100">

            <div class="accordion npsSummaryAccordion" id="npsSummaryAccordion">

                @foreach ($results as $type => $items)
                    @php
                        $totalCount = collect($items)->sum('response_count');
                        $totalPercentage = collect($items)->sum('response_percentage');
                        $sortedItems = collect($items)->sortByDesc('response_percentage');

                        $accordionId = \Illuminate\Support\Str::slug($type);

                        // Background color based on type
                        $bgColor = '#c7d2fe';
                        $btnColor = 'success';

                        if ($type == 'Promoter(9-10)') {
                            $bgColor = '#bbf7d0'; // green
                            $btnColor = 'success';
                        } elseif ($type == 'Passive(7-8)') {
                            $bgColor = '#fef9c3'; // yellow
                            $btnColor = 'warning';
                        } elseif ($type == 'Detractor(0-6)') {
                            $bgColor = '#fecaca'; // red
                            $btnColor = 'danger'; // green
                        }

                        // OPEN DETRACTOR BY DEFAULT
                        $isOpen = $type == 'Detractor(0-6)';
                    @endphp

                    <div class="accordion-item mb-2 border-0 ">
                        <button class="accordion-button {{ $isOpen ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-{{ $accordionId }}"
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            aria-controls="collapse-{{ $accordionId }}" style="background-color: {{ $bgColor }};">

                            <div class="d-flex justify-content-between w-100 pe-3">
                                <span>{{ $type }}</span>

                                <span class="text-dark">
                                    Count: <b class="fw-semibold">{{ $totalCount }} &nbsp; | &nbsp;
                                        {{ round($totalPercentage, 2) }}%</b>
                                </span>
                            </div>

                        </button>

                        <div id="collapse-{{ $accordionId }}"
                            class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}"
                            aria-labelledby="heading-{{ $accordionId }}" data-bs-parent="#npsSummaryAccordion"
                            wire:ignore.self>
                            <div class="accordion-body px-0">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead style="background-color: #e2e8f0;">
                                            <tr>
                                                <th class="text-start">Reason</th>
                                                <th class="text-center">Count</th>
                                                <th class="text-center">%</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sortedItems as $item)
                                                <tr>
                                                    <td class="text-start">{{ $item['option'] }}</td>
                                                    <td class="text-center">{{ $item['response_count'] }}</td>
                                                    <td class="text-center">{{ $item['response_percentage'] }}%
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-sm btn-outline-{{ $btnColor }}"
                                                            wire:click="loadDetails('{{ $item['option_id'] }}')">
                                                            View Details
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach

                                            @if ($sortedItems->count() == 0)
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-3">
                                                        No data available
                                                    </td>
                                                </tr>
                                            @endif

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @if ($showModal)
        <div class="modal d-block" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ ucfirst($selectedType) }} Details
                        </h5>
                        <button class="btn-close" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="table-responsive tableDiv">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Reason</th>
                                        <th>Count</th>
                                        <th>%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selectedItems as $item)
                                        <tr>
                                            <td>{{ $item['option'] }}</td>
                                            <td>{{ $item['response_count'] }}</td>
                                            <td>{{ $item['response_percentage'] }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
