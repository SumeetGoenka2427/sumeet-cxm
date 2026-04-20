<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="mb-3">
            <h2 class="fs-5 mb-0">Sentiment Analysis</h2>
            <p>Detailed thematic analysis and keyword extraction across channels and touchpoints.</p>
        </div>


        <div class="row px-lg-1">
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <p>AVG SENTIMENT SCORE</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">7.8/10</b>
                        </div>
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <p>POSITIVE RATIO</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">64%</b>
                        </div>
                        <div class="cardIcon icon-green">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <p>AvNEUTRAL RATIO</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">22%</b>
                        </div>
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-emoji-neutral"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <p>NEGATIVE RATIO</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">14%</b>
                        </div>
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-emoji-frown"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
