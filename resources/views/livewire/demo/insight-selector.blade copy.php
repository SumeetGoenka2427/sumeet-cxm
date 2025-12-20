<div>
    <style>
        .tableDiv {
            max-height: 300px;
            overflow-y: auto;
        }

        .table-body {
            max-height: calc(5 * 40px);
            overflow-y: auto;
        }
    </style>
        <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" />
        </div>
            <div class="cardBox mb-3">
                <div class="p-6 max-w-6xl mx-auto">

                    <h2 class="text-2xl font-bold mb-6">Select Questions for Insights</h2>

                    <form wire:submit.prevent="generateInsights">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead
                                    class="bg-gray-50 text-left text-sm font-semibold text-gray-700 sticky top-0 z-10">
                                    <tr>
                                        <th class="px-4 py-3 w-12 bg-gray-50">Select</th>
                                        <th class="px-4 py-3 bg-gray-50">Question</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100 text-sm text-gray-800">
                                    @foreach ($questions as $key => $question)
                                        <tr>
                                            <td class="px-4 py-2 text-center">
                                                <input type="checkbox" wire:model="selectedQuestions"
                                                    value="{{ $question }}" class="h-4 w-4 text-blue-600">
                                            </td>
                                            <td class="px-4 py-2">{{ $question }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                        <div class="mt-4 flex items-center gap-3">
                            <button type="submit" class="btn btn-primary">Generate Insights
                            </button>

                            <button type="button" wire:click="clearSelection" class="btn btn-danger">Clear Selection
                            </button>
                        </div>
                    </form>

                    @php
                        $computed = $showAnswers ? $this->computeAnswers() : [];
                    @endphp

                    @if ($showAnswers && $computed)
                        <h3 class="text-xl font-semibold mt-10 mb-4 mt-4 flex items-center gap-3">Auto-Generated Insights</h3>

                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border px-4 py-2 w-1/3">Question</th>
                                        <th class="border px-4 py-2">Insight</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($computed as $question => $insight)
                                        <tr class="border-t">
                                            <td class="border px-4 py-3 align-top font-medium text-gray-800">
                                                {{ $question }}</td>
                                            <td class="border px-4 py-3 text-sm text-gray-700">
                                                @if (is_array($insight) || $insight instanceof \Illuminate\Support\Collection)
                                                    <ul class="list-disc pl-5 space-y-1">
                                                        @foreach ($insight as $key => $val)
                                                            <li>
                                                                <strong>{{ $key }}:</strong>
                                                                @if (is_array($val) || $val instanceof \Illuminate\Support\Collection)
                                                                    <ul class="list-inside list-square ml-4">
                                                                        @foreach ($val as $k => $v)
                                                                            <li>{{ $k }}: {{ $v }}
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @else
                                                                    {{ $val }}
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    {{ $insight }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>


            </div>
        </div>
    </div>
</div>
