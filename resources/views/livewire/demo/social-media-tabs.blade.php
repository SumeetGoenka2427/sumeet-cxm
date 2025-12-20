<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting"></span>
                </div>
                <livewire:date-filter :filters="['survey', 'year', 'dateRange']" />
            </div>

            <div class="cardBox mb-3 border-0 p-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Overall Platform Summary</h3>
                </div>
                <div class="table-responsive tableDiv">
                    <table class="table">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-center">Platform</th>
                                <th class="text-center">Sentiment Score</th>
                                <th class="text-center">Positive</th>
                                <th class="text-center">Neutral</th>
                                <th class="text-center">Negative</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($platformSummaryScores as $platform => $summary)
                                <tr>
                                    <td class="text-center text-primary "
                                        style="text-decoration: underline; cursor: pointer;"
                                        wire:click="selectPlatform('{{ $platform }}')">
                                        {{ $platform }}
                                    </td>

                                    <td class="text-center font-semibold">{{ $summary['score'] }}</td>
                                    <td class="text-center">{{ $summary['positive'] }}</td>
                                    <td class="text-center">{{ $summary['neutral'] }}</td>
                                    <td class="text-center">{{ $summary['negative'] }}</td>
                                    <td class="text-center">{{ $summary['total'] }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td class="text-center font-semibold">Overall</td>
                                <td class="text-center font-semibold">{{ $overallSummary['score'] }}</td>
                                <td class="text-center">{{ $overallSummary['positive'] }}</td>
                                <td class="text-center">{{ $overallSummary['neutral'] }}</td>
                                <td class="text-center">{{ $overallSummary['negative'] }}</td>
                                <td class="text-center">{{ $overallSummary['total'] }}</td>
                            </tr>
                        </tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($selectedPlatform)
                <div class="cardBox mb-3 border-0 p-2">
                    <h4 class="fs-6 fw-bold mb-3">Category-wise Sentiment Score ({{ $selectedPlatform }})</h4>
                    <div class="table-responsive tableDiv">
                        <table class="table">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Sentiment Score</th>
                                    <th class="text-center">Positive</th>
                                    <th class="text-center">Neutral</th>
                                    <th class="text-center">Negative</th>
                                    <th class="text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sentimentScores as $item)
                                    <tr>
                                        <td class="text-center">{{ $item['category'] }}</td>
                                        <td class="text-center font-semibold">{{ $item['score'] }}</td>
                                        <td class="text-center">{{ $item['positive'] }}</td>
                                        <td class="text-center">{{ $item['neutral'] }}</td>
                                        <td class="text-center">{{ $item['negative'] }}</td>
                                        <td class="text-center">{{ $item['total'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif


                <div class="p-3 rounded shadow-sm  mb-3"
                    style="background-color: #fbe9ea; border-left: 5px solid #004182;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-emoji-smile fs-5 me-2" style="color: #004182;"></i>
                        <h6 class="fw-bold mb-0" style="color: #004182;">Note: Sentiment Analysis</h6>
                    </div>
                    <p class="mb-2" style="font-size: 14px;">
                        Sentiment analysis is a method of determining the emotional tone or attitude expressed
                        in a piece of text, typically categorizing it as <strong>positive</strong>,
                        <strong>negative</strong>, or <strong>neutral</strong>.
                    </p>
                    <ul class="mb-0 ps-3" style="font-size: 14px;">
                        <li><strong>Formula:</strong> (% Positive Feedback − % Negative Feedback) × 5</li>
                        <li><strong>Scale:</strong> Always ranges between <strong>−5 to +5</strong></li>
                    </ul>
                </div>


        </div>

    </div>
</div>
