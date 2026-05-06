<div>
    {{-- @livewire('survey.survey-sidebar') --}}
    <div class="dashboardMainTest">
        {{-- @include('layouts.survey-nav-header') --}}
        <div class="profileHeader position-sticky mb-3">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting">{{ ucfirst($surveyName) }} - NPS Summary</span>
            </div>
<<<<<<< HEAD
            <livewire:date-filter :filters="['branch']" />
        </div>
        <div class="table-responsive tableDiv h-100">
            <table class="table align-middle">


                @foreach ($results as $type => $items)
                    {{-- Skip Passive --}}
                    {{-- @if ($type == 'Passive(7-8)')
=======
            <div class="cardBox mb-3">
                <div class="table-responsive tableDiv h-100">

                    {{-- <table class="table table-bordered align-middle">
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
                                Skip Passive
                                @if ($type == 'Passive(7-8)')
>>>>>>> a20f6e51eb1656d06b4a2b1b1fa0aceabd6f58e3
                                    @continue
                                @endif

<<<<<<< HEAD
                    @php
                        $totalCount = collect($items)->sum('response_count');
                        $totalPercentage = collect($items)->sum('response_percentage');
                        $sortedItems = collect($items)->sortByDesc('response_percentage');
                    @endphp
                    <thead>
                        <tr style="background-color: #c7d2fe;">
                            <th class="fw-bold text-start">{{ $type }}</th>
                            <th class="text-center fw-bold">{{ $totalCount }}</th>
                            <th class="text-center fw-bold">{{ round($totalPercentage, 2) }}%</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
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
                                <td class="text-center">{{ $item['response_percentage'] }}%</td>
                                <td class="text-center">
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><button class="dropdown-item"
                                                    wire:click="loadDetails('{{ $item['option_id'] }}')"> View Details
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
=======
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
                    </table> --}}





                    <div class="accordion" id="npsSummaryAccordion">

                        @foreach ($results as $type => $items)

                           {{-- Skip Passive --}}
                                {{-- @if ($type == 'Passive(7-8)')
                                    @continue
                                @endif --}}
                            @php
                                $totalCount = collect($items)->sum('response_count');
                                $totalPercentage = collect($items)->sum('response_percentage');
                                $sortedItems = collect($items)->sortByDesc('response_percentage');

                                $accordionId = \Illuminate\Support\Str::slug($type);

                                // Background color based on type
                                $bgColor = '#c7d2fe';

                                if ($type == 'Promoter(9-10)') {
                                    $bgColor = '#bbf7d0'; // green
                                } elseif ($type == 'Passive(7-8)') {
                                    $bgColor = '#fef9c3'; // yellow
                                } elseif ($type == 'Detractor(0-6)') {
                                    $bgColor = '#fecaca'; // red
                                }
                            @endphp

                            <div class="accordion-item mb-2 border-0 shadow-sm">
                                <h2 class="accordion-header" id="heading-{{ $accordionId }}">
                                    <button class="accordion-button collapsed fw-bold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-{{ $accordionId }}"
                                        aria-expanded="false" aria-controls="collapse-{{ $accordionId }}"
                                        style="background-color: {{ $bgColor }};">

                                        <div class="d-flex justify-content-between w-100 pe-3">
                                            <span>{{ $type }}</span>

                                            <span class="text-dark">
                                                Count: {{ $totalCount }} &nbsp; | &nbsp;
                                                {{ round($totalPercentage, 2) }}%
                                            </span>
                                        </div>

                                    </button>
                                </h2>

                                <div id="collapse-{{ $accordionId }}" class="accordion-collapse collapse"
                                    aria-labelledby="heading-{{ $accordionId }}" data-bs-parent="#npsSummaryAccordion">

                                    <div class="accordion-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle mb-0">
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
                                                                <button class="btn btn-sm btn-outline-primary"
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
>>>>>>> a20f6e51eb1656d06b4a2b1b1fa0aceabd6f58e3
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
