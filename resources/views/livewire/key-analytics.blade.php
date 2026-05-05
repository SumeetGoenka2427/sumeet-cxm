<div>
    <div class="container">
        {{-- @livewire('survey.survey-sidebar') --}}
        <div class="dashboardMainTest">
            {{-- @include('layouts.survey-nav-header') --}}
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting">{{ ucfirst($surveyName) }} - NPS Summary</span>
                </div>
                <livewire:date-filter :filters="['branch', 'year', 'dateRange']" />
            </div>
            <div class="cardBox mb-3">
                <div class="table-responsive tableDiv h-100">
                    <table class="table table-bordered align-middle">
                        <thead style="background-color: #e2e8f0;">
                            <tr>
                                <th class="text-start">Reason</th>
                                <th class="text-center">Count</th>
                                <th class="text-center">%</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results as $type => $items)
                                {{-- Skip Passive Data --}}
                                {{-- @if ($type == 'Passive(7-8)')
                                    @continue
                                @endif --}}

                                @php
                                    $totalCount = collect($items)->sum('response_count');
                                    $totalPercentage = collect($items)->sum('response_percentage');
                                    $sortedItems = collect($items)->sortByDesc('response_percentage');
                                @endphp
                                <tr style="background-color: #c7d2fe;">
                                    <td class="fw-bold text-start">{{ $type }}</td>
                                    <td class="text-center fw-bold">{{ $totalCount }}</td>
                                    <td class="text-center fw-bold">{{ round($totalPercentage, 2) }}%</td>
                                    <td class="text-center"></td>
                                </tr>
                                @foreach ($sortedItems as $item)
                                    <tr>
                                        <td class="text-start">{{ $item['option'] }}</td>
                                        <td class="text-center">{{ $item['response_count'] }}</td>
                                        <td class="text-center">{{ $item['response_percentage'] }}%</td>
                                        <td class="text-center"> <button class="btn btn-sm btn-outline-primary"
                                                wire:click="loadDetails('{{ $item['option_id'] }}')"> View Details
                                            </button> </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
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
    @endif
</div>
