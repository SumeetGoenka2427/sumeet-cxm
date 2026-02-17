    <div class="container">
        @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
        <div class="dashboardMain mainSection pb-4">
            @include('layouts.survey-nav-header')
            <div class="row g-3">

                <!-- LEFT SIDE -->
                <div class="col-lg-8">

                    <div class="cardBox mb-3">

                        @livewire('survey.survey-preview', ['surveyId' => $surveyId])
                    </div>

                </div>


                <!-- RIGHT SIDE -->
                <div class="col-lg-4">

                    <!-- QR -->
                    <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">QR Code</h5>

                        <div class="preview-box text-center mt-3 mb-3">

                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=test">

                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-light w-100 fs-7">Download QR</button>
                            <button class="btn btn-light w-100 fs-7">Customize</button>
                        </div>

                    </div>

                    <!-- LINK -->
                    <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Survey Link</h5>
                        <div class="input-group mt-2">
                            <input class="form-control input-light fs-8" value="https://survey.app/cs-2024">
                            <button class="btn-primary text-center justify-content-center">Copy</button>
                        </div>
                        <div class="small-text mt-2">Open link • Regenerate</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
