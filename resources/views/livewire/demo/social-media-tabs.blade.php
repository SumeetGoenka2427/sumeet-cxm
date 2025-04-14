<div>
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey','year', 'dateRange']" />
        </div>
        <div class="container-fluid">

            <div class="cardBox mb-3 border-0 p-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Overall Platform Summary</h3>
                </div>
                <div class="table-responsive tableDiv p-1 border-0">
                    <table class="table">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">Platform</th>
                                <th class="border px-4 py-2">Sentiment Score</th>
                                <th class="border px-4 py-2">Positive</th>
                                <th class="border px-4 py-2">Neutral</th>
                                <th class="border px-4 py-2">Negative</th>
                                <th class="border px-4 py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($platformSummaryScores as $platform => $summary)
                                <tr>
                                    <td class="border px-4 py-2 text-primary " style="text-decoration: underline; cursor: pointer;"
                                        wire:click="selectPlatform('{{ $platform }}')">
                                        {{ $platform }}
                                    </td>

                                    <td class="border px-4 py-2 font-semibold">{{ $summary['score'] }}</td>
                                    <td class="border px-4 py-2">{{ $summary['positive'] }}</td>
                                    <td class="border px-4 py-2">{{ $summary['neutral'] }}</td>
                                    <td class="border px-4 py-2">{{ $summary['negative'] }}</td>
                                    <td class="border px-4 py-2">{{ $summary['total'] }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td class="border px-4 py-2 font-semibold">Overall</td>
                                <td class="border px-4 py-2 font-semibold">{{ $overallSummary['score'] }}</td>
                                <td class="border px-4 py-2">{{ $overallSummary['positive'] }}</td>
                                <td class="border px-4 py-2">{{ $overallSummary['neutral'] }}</td>
                                <td class="border px-4 py-2">{{ $overallSummary['negative'] }}</td>
                                <td class="border px-4 py-2">{{ $overallSummary['total'] }}</td>
                            </tr>
                        </tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($selectedPlatform)
            <div class="cardBox mb-3 border-0 p-2">
                    <h4 class="fs-6 fw-bold mb-3">Category-wise Sentiment Score ({{ $selectedPlatform }})</h4>
                    <div class="table-responsive tableDiv p-1 border-0">
                        <table class="table">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2">Category</th>
                                    <th class="border px-4 py-2">Sentiment Score</th>
                                    <th class="border px-4 py-2">Positive</th>
                                    <th class="border px-4 py-2">Neutral</th>
                                    <th class="border px-4 py-2">Negative</th>
                                    <th class="border px-4 py-2">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sentimentScores as $item)
                                    <tr>
                                        <td class="border px-4 py-2">{{ $item['category'] }}</td>
                                        <td class="border px-4 py-2 font-semibold">{{ $item['score'] }}</td>
                                        <td class="border px-4 py-2">{{ $item['positive'] }}</td>
                                        <td class="border px-4 py-2">{{ $item['neutral'] }}</td>
                                        <td class="border px-4 py-2">{{ $item['negative'] }}</td>
                                        <td class="border px-4 py-2">{{ $item['total'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif


        </div>
    </div>
</div>
