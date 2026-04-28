    <div class="container">
        @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
        <div class="dashboardMain mainSection pb-4">
            @include('layouts.survey-nav-header')
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="cardBox mb-3">
                        @livewire('survey.survey-preview', ['surveyId' => $surveyId])
                    </div>
                    <div class="cardBox mb-3 surveyForm">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-3">Link Details</h5>
                            <button class="btn btn-secondary btn-sm py-2 fs-8 mb-3">
                                <i class="bi bi-arrow-repeat"></i> Generate Link
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Access Link</label>
                            <div class="position-relative mb-1">
                                <input id="surveyAccessLink" class="form-control mb-0" value="{{ url('start-survey/' . $surveyUrlId) }}" readonly>
                                <button type="button" class="copyBtn" onclick="copyAccessLink(this)">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                            <small class="section-desc">
                                This custom slug will be the unique identifier for this survey instance.
                            </small>
                        </div>
                        <div class="linkStatusBox">
                            <div>
                                <h4 class="fw-semibold mb-1 fs-6">Link Status</h4>
                                <p class="mb-0 fs-8">
                                    Disable link access instantly without deleting configuration.
                                </p>
                            </div>
                            <div>
                                <input class="form-check-input d-none" type="checkbox" id="flipCheck0">
                                <label for="flipCheck0" class="toggleSwitch"></label>
                            </div>
                        </div>
                    </div>
                    <div class="cardBox mb-3 surveyForm">
                        <div class="mb-3">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">Validity & Constraints</h5>
                            <small class="text-muted">
                                Set time-based expiration and participation caps to control survey traffic.
                            </small>
                        </div>
                        <div class="row px-md-1">
                            <div class="col-md-6 px-md-2 mb-3">
                                <label class="form-label">Expiration Date</label>
                                <input type="date" class="form-control mb-1" value="2024-12-31">
                                <small class="d-block">
                                    Access will be denied after 11:59 PM on this date.
                                </small>
                            </div>
                            <div class="col-md-6 px-md-2 mb-3">
                                <label class="form-label">Reference Timezone</label>
                                <select class="form-select">
                                    <option>(GMT+00:00) UTC</option>
                                    <option>(GMT+05:30) IST</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <div class="settingTitle">Total Response Limit</div>
                                <div class="sliderValue">
                                    500 submissions
                                </div>
                            </div>
                            <input type="range" class="form-range border-0 p-0 shadow-none mb-0 h-auto" min="1"
                                max="100" value="50">
                            <div class="settingDesc d-flex justify-content-between align-items-center">
                                <span>UNLIMITED</span>
                                <span>5,000 LIMIT</span>
                            </div>
                        </div> --}}
                    </div>
                </div>
                @php
                    $surveyUrl = route('start-survey', [
                        'surveyId' => base64_encode($surveyId),
                    ]);
                @endphp

                <div class="col-lg-4">
                    <!-- QR -->
                    <div class="cardBox mb-3 qrcodeFixed">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">QR Code</h5>
                        <div class="preview-box text-center mt-3 mb-3">
                            {!! QrCode::size(150)->generate($surveyUrl) !!}
                        </div>
                        {{-- <div class="d-flex gap-2">
                            <button class="btn btn-light w-100 fs-7">Download QR</button>
                            <button class="btn btn-light w-100 fs-7">Customize</button>
                        </div> --}}
                    </div>

                    <!-- LINK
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
                    </div>-->
                </div>
            </div>
        </div>
        <script>
            function copyAccessLink(btn) {
                const input = document.getElementById('surveyAccessLink');
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(input.value);
                } else {
                    input.select();
                    document.execCommand('copy');
                }
                btn.innerHTML = '<i class="bi bi-clipboard-check"></i>';
                toastr.success('Link copied to clipboard!');
                setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard"></i>', 2000);
            }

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
