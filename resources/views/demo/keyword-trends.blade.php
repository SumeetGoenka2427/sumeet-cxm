@extends('demo.app')

@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="cardBox mb-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h3 class="fw-semibold mb-3 fs-6">Timeline</h3>
                    <ul class="nav nav-tabs tabs-al-cloud mb-3 text-center border-0" id="dataTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#chartTab1">Vertical</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#chartTab2">Horizontal</a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content">
                    @foreach (['chartTab1' => 'verticalTimeline', 'chartTab2' => ''] as $tabId => $class)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $tabId }}">
                            <div class="timelineScrollbar {{ $class }}">
                                <div class="timeline">
                                    @php
                                        $months = [
                                            'January' => ['delivery', 'time', 'service', 'fine', 'everything'],
                                            'February' => ['good', 'key', 'very', 'customer', 'side'],
                                            'March' => ['good', 'service', 'delivery', 'time', 'installation'],
                                            'April' => ['great', 'product', 'quality', 'delivery', 'delayed'],
                                            'May' => ['everything', 'went', 'smoothly', 'happy', 'result'],
                                        ];
                                    @endphp

                                    @foreach ($months as $month => $words)
                                        <div class="timeline-content">
                                            <div class="timeline-period">{{ $month }}</div>
                                            <ul>
                                                @foreach ($words as $word)
                                                    <li>
                                                        <a href="javascript:void(0)" class="show-word-usage"
                                                            data-word="{{ $word }}"
                                                            data-month="{{ date('Y') }}-{{ sprintf('%02d', $loop->parent->index + 1) }}">
                                                            #{{ $word }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="wordTree" tabindex="-1" aria-labelledby="wordTreeLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Word Usage Details - <span id="selectedWordHeader"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Sentence</th>
                                </tr>
                            </thead>
                            <tbody id="wordUsageList">
                                <!-- Injected by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Wait until the DOM and Bootstrap are ready
        document.addEventListener("DOMContentLoaded", function() {
            const usageData = {
                'delivery': ['The delivery was fast and secure.', 'Delivery happened within 24 hours.'],
                'time': ['On time delivery.', 'The project was delivered right on time.'],
                'service': ['Customer service was helpful.', 'Excellent service throughout.'],
                'fine': ['Everything was fine.', 'The product was in fine condition.'],
                'everything': ['Everything went as expected.', 'Everything was perfect.'],
                'good': ['A good experience overall.', 'The quality was good.'],
                'key': ['The key takeaway is efficiency.', 'Customer feedback is key.'],
                'very': ['Very satisfied.', 'Very smooth process.'],
                'customer': ['Customer was happy.', 'Customer support responded promptly.'],
                'side': ['On the customer side, things were smooth.', 'The side effects were minor.'],
                'installation': ['The installation was quick.', 'Installation team was professional.'],
                'great': ['Great product!', 'Service was great.'],
                'product': ['The product exceeded expectations.', 'Product quality was top-notch.'],
                'quality': ['High quality materials.', 'Great build quality.'],
                'delayed': ['Delivery was delayed by two days.', 'Slightly delayed but acceptable.'],
                'went': ['Everything went fine.', 'The plan went smoothly.'],
                'smoothly': ['The process went smoothly.', 'Installation went smoothly.'],
                'happy': ['Happy with the result.', 'Very happy customer.'],
                'result': ['Great final result.', 'The result met our standards.']
            };

            document.querySelectorAll('.show-word-usage').forEach(link => {
                link.addEventListener('click', function() {
                    const word = this.dataset.word;
                    const month = this.dataset.month;
                    const sentences = usageData[word] || [];

                    document.getElementById('selectedWordHeader').textContent =
                        `#${word} (${month})`;

                    const tbody = document.getElementById('wordUsageList');
                    tbody.innerHTML = '';

                    sentences.forEach((sentence, index) => {
                        const row = `<tr><td>${index + 1}</td><td>${sentence}</td></tr>`;
                        tbody.insertAdjacentHTML('beforeend', row);
                    });

                    // Bootstrap Modal Show
                    const modalEl = document.getElementById('wordTree');
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                });
            });
        });
    </script>
@endsection
