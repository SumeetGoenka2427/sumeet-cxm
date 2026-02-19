<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting"></span>
                </div>
                <livewire:date-filter :filters="['survey', 'year', 'dateRange']" />
            </div>

            <div>

                <div class="cardBox mb-4 bg-primary bg-opacity-10 border-start border-4 border-primary mt-3 shadow-none">
                    <div class="d-flex align-items-start gap-3">
                        <div class="p-2 bg-white rounded-circle text-primary">
                            {{-- AI Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                class="bi bi-robot" viewBox="0 0 16 16">
                                <path
                                    d="M6 12.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5ZM3 8.062C3 6.76 4.235 5.765 5.53 5.886a26.58 26.58 0 0 0 4.94 0C11.765 5.765 13 6.76 13 8.062v1.157a.933.933 0 0 1-.765.935c-.845.147-2.34.346-4.235.346-1.895 0-3.39-.2-4.235-.346A.933.933 0 0 1 3 9.219V8.062Zm4.542-.827a.25.25 0 0 0-.217.068l-.92.9a24.767 24.767 0 0 1-1.871-.183.25.25 0 0 0-.068.495c.55.076 1.232.149 2.02.193a.25.25 0 0 0 .189-.071l.754-.736.847 1.71a.25.25 0 0 0 .404.062l.932-.97a25.286 25.286 0 0 0 1.922-.188.25.25 0 0 0-.068-.495c-.538.074-1.207.145-1.98.189a.25.25 0 0 0-.166.076l-.754.785-.842-1.7a.25.25 0 0 0-.182-.135Z" />
                                <path
                                    d="M8.5 1.866a1 1 0 1 0-1 0V3h-2A4.5 4.5 0 0 0 1 7.5V8a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1v1a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-1a1 1 0 0 0 1-1V9a1 1 0 0 0-1-1v-.5A4.5 4.5 0 0 0 10.5 3h-2v-1.134ZM14 7.5V13a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7.5A3.5 3.5 0 0 1 5.5 4h5A3.5 3.5 0 0 1 14 7.5Z" />
                            </svg>
                        </div>
                        <div>
                            <h5 class="fw-semibold fs-6 text-primary mb-1">{{ $aiInsight['title'] }}</h5>
                            <p class="mb-0 text-dark fs-8">
                                {!! $aiInsight['message'] !!}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">

                    {{-- 2. Channel Response Efficacy --}}
                    <div class="col-lg-8">
                        <div class="cardBox h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Channel Response Efficacy</h5>
                                    <small class="text-muted fs-8">Volume vs. Optimal Time</small>
                                </div>
                                {{-- <button class="btn btn-sm btn-light border" wire:click="exportChannelData">
                                    <i class="bi bi-download me-1"></i> Export
                                </button> --}}
                            </div>

                            <div class="table-responsive tableDiv2">
                                <table class="table align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 20%;">Channel</th>
                                            <th style="width: 25%;">Response Vol</th>
                                            <th style="width: 15%;">NPS</th>
                                            <th style="width: 25%;">Best Time Window</th>
                                            <th style="width: 15%;">Avg Velocity</th> {{-- New Metric --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($channelPerformance as $channel)
                                            <tr>
                                                <td class="text-black">
                                                    <div class="d-flex align-items-center gap-2">
                                                        {{-- Dynamic Icon based on channel name --}}
                                                        <i
                                                            class="bi bi-{{ strtolower($channel['icon']) }} text-{{ $channel['color'] }}"></i>
                                                        <span class="fw-medium">{{ $channel['name'] }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="progress flex-grow-1"
                                                            style="height: 6px; width: 60px;">
                                                            <div class="progress-bar bg-{{ $channel['color'] }}"
                                                                role="progressbar"
                                                                style="width: {{ $channel['volume_percentage'] }}%">
                                                            </div>
                                                        </div>
                                                        <span
                                                            class="small fw-bold">{{ number_format($channel['volume_count']) }}</span>
                                                    </div>
                                                </td>
                                                <td
                                                    class="fw-bold text-{{ $channel['nps'] > 50 ? 'success' : ($channel['nps'] > 0 ? 'dark' : 'danger') }}">
                                                    {{ $channel['nps'] }}
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        <i class="bi bi-clock me-1"></i> {{ $channel['best_time'] }}
                                                    </span>
                                                </td>
                                                <td class="small text-muted">
                                                    {{ $channel['velocity'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- 3. User Friction Signals (Qualitative Insight) --}}
                    <div class="col-lg-4">
                        <div class="cardBox h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Why Users Drop Off</h5>
                                {{-- <small class="text-muted">Behavioral Signals</small> --}}
                            </div>

                            <div class="d-flex flex-column gap-3 droffCard">

                                @foreach ($dropOffInsights as $insight)
                                    <div
                                        class="p-2 rounded border-start border-3 border-{{ $insight['severity_color'] }}">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <span class="small fw-semibold text-dark">
                                                {{ $insight['label'] }}
                                            </span>
                                            <span class="badge bg-{{ $insight['severity_color'] }} text-white fw-medium">
                                                {{ $insight['impact'] }}%
                                            </span>
                                        </div>

                                        <div class="small text-muted">
                                            <i class="bi bi-chat-left-quote me-1"></i>
                                            {{ $insight['description'] }}
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>



                    {{-- 4. Hourly Heatmap Analysis --}}
                    <div class="col-lg-12">
                        <div class="cardBox">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Hourly Response Heatmap (Local User
                                    Time)</h5>
                                @if ($goldenHour)
                                    <span class="badge bg-success bg-opacity-10 text-success text-white fw-medium py-2 px-3">
                                        <i class="bi bi-lightning-charge-fill me-1"></i>Golden Hour:
                                        {{ $goldenHour }}
                                    </span>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-sm text-center m-0" style="font-size: 10px;">
                                    <tbody>

                                        {{-- Hour Row --}}
                                        <tr>
                                            <td class="bg-light fw-semibold p-2 text-black">Hour</td>
                                            @foreach ($hourlyHeatmap as $hour)
                                                <td class="p-2 text-muted">
                                                    {{ $hour['time'] }}
                                                </td>
                                            @endforeach
                                        </tr>

                                        {{-- NPS Heatmap Row --}}
                                        <tr>
                                            <td class="bg-light fw-semibold p-2 text-black">NPS</td>
                                            @foreach ($hourlyHeatmap as $hour)
                                                <td class="p-2
                            {{ $hour['is_peak'] ? 'fw-bold border border-success' : '' }}"
                                                    style="background-color: {{ $hour['bg_color'] }};">
                                                    {{ $hour['nps'] }}
                                                </td>
                                            @endforeach
                                        </tr>

                                        {{-- Response Count Row --}}
                                        <tr>
                                            <td class="bg-light fw-semibold p-2 text-black">Responses</td>
                                            @foreach ($hourlyHeatmap as $hour)
                                                <td class="p-2 text-muted">
                                                    {{ $hour['count'] }}
                                                </td>
                                            @endforeach
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    {{-- 5. NEW: Survey Abandonment Funnel (Operational Issue Detection) --}}
                    <div class="col-lg-6">
                        <div class="cardBox h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Abandonment Analysis</h5>
                                <small class="text-muted fs-8">Where do users drop off?</small>
                            </div>

                            <div class="d-flex flex-column gap-3">
                                @foreach ($abandonmentFunnel as $step)
                                    <div>
                                        <div class="d-flex justify-content-between small mb-2">
                                            <span class="fw-semibold text-muted">{{ $step['step_name'] }}</span>
                                            <span class="text-muted">{{ $step['retention_rate'] }}% Retained</span>
                                        </div>
                                        <div class="progress mb-2" style="height: 10px;">
                                            <div class="progress-bar {{ $step['is_drop_off_point'] ? 'bg-danger' : 'bg-blue' }}"
                                                role="progressbar" style="width: {{ $step['retention_rate'] }}%">
                                            </div>
                                        </div>
                                        @if ($step['is_drop_off_point'])
                                            <div class="mb-2 text-danger small fst-italic">
                                                <i class="bi bi-exclamation-circle me-1"></i>Highest Drop-off
                                                (-{{ $step['drop_rate'] }}%)
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- 6. Response Latency & Intent --}}
                    <div class="col-lg-6">
                        <div class="cardBox h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Response Latency</h5>
                                <small class="text-muted fs-8">Speed vs Intent Quality</small>
                            </div>

                            <div class="table-responsive tableDiv2">
                                <table class="table table-sm align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Response Time</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Avg NPS</th>
                                            <th class="text-end">Intent</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($responseLatency as $row)
                                            <tr>
                                                <td class="text-black">
                                                    <i class="bi bi-clock-history me-1 text-muted"></i>
                                                    {{ $row['bucket'] }}
                                                </td>

                                                <td class="text-center ">
                                                    {{ $row['responses'] }}
                                                </td>

                                                <td
                                                    class="text-center 
                                {{ $row['nps'] >= 55 ? 'text-success' : ($row['nps'] >= 40 ? 'text-warning' : 'text-danger') }}">
                                                    {{ $row['nps'] }}
                                                </td>

                                                <td class="text-end">
                                                    <span>
                                                        {{ $row['intent'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-2 text-muted fst-italic" style="font-size:11px;">
                                * Faster responses strongly correlate with higher satisfaction
                            </div>
                        </div>
                    </div>


                </div> {{-- End Row --}}

            </div>
        </div>
    </div>
</div>
