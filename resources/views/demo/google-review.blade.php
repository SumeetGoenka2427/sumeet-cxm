@extends('demo.app')

@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="row px-md-1">
                <div class="col-md-4 mb-3 px-md-2">
                    <div class="cardBox text-center h-100">
                        <lottie-player src="{{ asset('images/rating-five-stars.json') }}" loop autoPlay
                            style="width: 180px;height: 160px;margin:auto"></lottie-player>
                        <h3 class="fw-semibold mb-3 mb-md-0 fs-6">Google Rating</h3>
                        <h4 class="text-warning fs-2">4.3 <small class="text-muted">/ 5</small></h4>
                        <p class="mb-0">Total Reviews: <strong>250</strong></p>
                    </div>
                </div>

                <div class="col-md-8 mb-3 px-md-2">
                    <div class="cardBox h-100">
                        <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Rating Trend (Monthly)</h5>
                        <canvas id="ratingTrendChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <div class="row px-md-1">
                <div class="col-md-6 px-md-2 mb-3">
                    <div class="cardBox">
                        <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Most Relevant Reviews</h5>
                        @foreach (array_slice($relevantReviews, 0, 5) as $review)
                            @php
                                $rating = $review['rating'];
                                $badgeClass = 'bg-danger';
                                if ($rating >= 4) {
                                    $badgeClass = 'bg-success';
                                } elseif ($rating == 3) {
                                    $badgeClass = 'bg-warning text-dark';
                                }
                            @endphp

                            <div class="mb-3 border-bottom pb-3">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $review['profile_photo_url'] }}" alt="Profile" class="rounded-circle me-2"
                                        width="40" height="40">
                                    <div>
                                        <a href="{{ $review['author_url'] }}" target="_blank"
                                            class="text-black fw-semibold">
                                            {{ $review['author_name'] }}
                                        </a>
                                        <span
                                            class="text-muted d-block fs-8">{{ $review['relative_time_description'] }}</span>
                                    </div>
                                </div>
                                <p class="mt-2 mb-2 fs-8">{{ $review['text'] }}</p>
                                <span class="badge {{ $badgeClass }} fw-medium py-2 px-2 rounded-1">Rating:
                                    {{ $rating }}/5</span>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="col-md-6 px-md-2 mb-3">
                    <div class="cardBox">
                        <h5 class="fw-semibold mb-3 fs-6 text-capitalize">Newest Reviews</h5>
                        @foreach (array_slice(collect($newestReviews)->sortByDesc('time')->values()->all(), 0, 5) as $review)
                            @php
                                $rating = $review['rating'];
                                $badgeClass = 'bg-danger';
                                if ($rating >= 4) {
                                    $badgeClass = 'bg-success';
                                } elseif ($rating == 3) {
                                    $badgeClass = 'bg-warning text-dark';
                                }
                            @endphp
                            <div class="mb-3 border-bottom pb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $review['profile_photo_url'] }}" alt="Profile" class="rounded-circle me-2"
                                        width="40" height="40">
                                    <div>
                                        <a href="{{ $review['author_url'] }}" target="_blank"
                                            class="text-black fw-semibold">{{ $review['author_name'] }}</a><br>
                                        <span
                                            class="text-muted d-block fs-8">{{ $review['relative_time_description'] }}</span>
                                    </div>
                                </div>
                                <p class="mt-2 mb-1">{{ $review['text'] }}</p>
                                <span class="badge {{ $badgeClass }} fw-medium py-2 px-2 rounded-1">Rating:
                                    {{ $rating }}/5</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('ratingTrendChart').getContext('2d');
        const ratingTrendChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [{
                    label: 'Average Rating',
                    data: [4.1, 4.2, 4.4, 4.3, 4.3],
                    borderColor: '#ffc107',
                    backgroundColor: 'rgba(255, 193, 7, 0.2)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 5,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
@endsection
