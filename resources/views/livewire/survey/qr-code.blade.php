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
                @php
                    $surveyUrl = route('start-survey', [
                        'surveyId' => base64_encode($surveyId),
                    ]);
                @endphp

                <div class="col-lg-4">

                    <!-- QR -->
                    <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">QR Code</h5>

                        <div class="preview-box text-center mt-3 mb-3">
                            {!! QrCode::size(150)->generate($surveyUrl) !!}
                        </div>

                        {{-- <div class="d-flex gap-2">
                            <button class="btn btn-light w-100 fs-7">Download QR</button>
                            <button class="btn btn-light w-100 fs-7">Customize</button>
                        </div> --}}
                    </div>

                    <!-- LINK -->
                    <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Survey Link</h5>

                        <div class="input-group mt-2">

                            <input id="surveyLink{{ $surveyId }}" class="form-control input-light fs-8"
                                value="{{ $surveyUrl }}" readonly>

                            <button type="button" class="btn btn-primary"
                                onclick="copySurveyLink({{ $surveyId }})">
                                Copy
                            </button>

                        </div>

                        <div id="copyMsg{{ $surveyId }}" class="text-success small mt-1" style="display:none;">
                            Copied!
                        </div>


                        <div class="small-text mt-2">Open link • Regenerate</div>
                    </div>

                </div>

            </div>
        </div>
        <script>
            function copySurveyLink(id) {

                const input = document.getElementById('surveyLink' + id);
                const msg = document.getElementById('copyMsg' + id);

                // Copy (modern + fallback)
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(input.value);
                } else {
                    input.select();
                    input.setSelectionRange(0, 99999);
                    document.execCommand('copy');
                }

                // Show message
                msg.style.display = 'block';

                // Hide after 2 seconds
                setTimeout(() => {
                    msg.style.display = 'none';
                }, 2000);
            }
        </script>



    </div>
